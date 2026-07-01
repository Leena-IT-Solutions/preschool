<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PageContentController extends Controller
{
    /**
     * Show form to edit a page's content.
     */
    public function edit(string $pageKey)
    {
        $validPages = ['home', 'about', 'learning-approach', 'facilities', 'admission', 'notices', 'contact'];
        
        if (!in_array($pageKey, $validPages)) {
            abort(404);
        }

        $sections = PageContent::where('page_key', $pageKey)
            ->get()
            ->keyBy('section_key');

        $homePrograms = null;
        if ($pageKey === 'admission') {
            $homePrograms = PageContent::where('page_key', 'home')
                ->where('section_key', 'programs')
                ->first();
        }

        return view('admin.pages.edit', compact('pageKey', 'sections', 'homePrograms'));
    }

    /**
     * Update page content.
     */
    public function update(Request $request, string $pageKey)
    {
        $validPages = ['home', 'about', 'learning-approach', 'facilities', 'admission', 'notices', 'contact'];
        
        if (!in_array($pageKey, $validPages)) {
            abort(404);
        }

        // Validate 1MB limit for Director's Message and Educators images if on about page
        if ($pageKey === 'about') {
            $request->validate([
                'images.director.image_path' => 'nullable|image|max:1024',
                'images.team.items.*.image_path' => 'nullable|image|max:1024',
            ], [
                'images.director.image_path.max' => 'The director image must not be greater than 1MB.',
                'images.director.image_path.image' => 'The director image must be an image file.',
                'images.team.items.*.image_path.max' => 'Each educator image must not be greater than 1MB.',
                'images.team.items.*.image_path.image' => 'Each educator image must be an image file.',
            ]);
        }

        // Validate 1MB limit for Facilities images if on facilities page
        if ($pageKey === 'facilities') {
            $request->validate([
                'images.items.list.*.image_path' => 'nullable|image|max:1024',
            ], [
                'images.items.list.*.image_path.max' => 'Each facility image must not be greater than 1MB.',
                'images.items.list.*.image_path.image' => 'Each facility image must be an image file.',
            ]);
        }

        // Validate 5MB limit for Notices resource files
        if ($pageKey === 'notices') {
            $request->validate([
                'images.resources.links.*.file_path' => 'nullable|file|max:5120',
            ], [
                'images.resources.links.*.file_path.max' => 'Each resource file must not be greater than 5MB.',
                'images.resources.links.*.file_path.file' => 'Each resource must be a valid file.',
            ]);
        }

        $sectionsData = $request->input('sections', []);
        $filesData = $request->file('images', []);

        foreach ($sectionsData as $sectionKey => $fields) {
            $pageContent = PageContent::where('page_key', $pageKey)
                ->where('section_key', $sectionKey)
                ->first();

            if ($pageContent) {
                $currentContent = $pageContent->content;

                // Update text fields
                foreach ($fields as $key => $value) {
                    if (is_array($value)) {
                        // Handle nested structures like lists or items
                        $currentContent[$key] = $value;
                    } else {
                        $currentContent[$key] = $value;
                    }
                }

                // Handle file uploads for this section (flat or nested)
                if (isset($filesData[$sectionKey])) {
                    $currentContent = $this->handleUploadedFiles($filesData[$sectionKey], $currentContent);
                }

                $pageContent->update(['content' => $currentContent]);
            }
        }

        return redirect()->back()->with('success', ucfirst(str_replace('-', ' ', $pageKey)) . ' page content updated successfully.');
    }

    /**
     * Recursively handle uploaded files within a nested structure.
     */
    private function handleUploadedFiles($files, $content)
    {
        foreach ($files as $key => $file) {
            if (is_array($file)) {
                $content[$key] = $this->handleUploadedFiles($file, $content[$key] ?? []);
            } elseif ($file instanceof \Illuminate\Http\UploadedFile && $file->isValid()) {
                // Delete old file if it exists
                if (!empty($content[$key]) && is_string($content[$key])) {
                    Storage::disk('public')->delete($content[$key]);
                }
                // Store new file (images in images/, others in documents/)
                $folder = str_starts_with($file->getMimeType(), 'image/') ? 'images' : 'documents';
                $content[$key] = $file->store($folder, 'public');
            }
        }
        return $content;
    }

    /**
     * Update page content inline (AJAX).
     */
    public function inlineUpdate(Request $request, string $pageKey)
    {
        $validPages = ['home', 'about', 'learning-approach', 'facilities', 'admission', 'notices', 'contact'];
        
        if (!in_array($pageKey, $validPages)) {
            return response()->json(['error' => 'Invalid page key'], 404);
        }

        $validated = $request->validate([
            'section_key' => 'required|string',
            'field' => 'required|string',
            'value' => 'nullable|string',
            'file' => 'nullable|file|max:5120', // Limit to 5MB
        ]);

        $pageContent = PageContent::where('page_key', $pageKey)
            ->where('section_key', $validated['section_key'])
            ->first();

        if (!$pageContent) {
            return response()->json(['error' => 'Section not found'], 404);
        }

        $content = $pageContent->content;
        
        // Handle dynamic inline file/image upload
        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $uploadedFile = $request->file('file');
            // Delete old file if it exists
            $oldPath = data_get($content, $validated['field']);
            if (!empty($oldPath) && is_string($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
            // Store new file (images in images/, others in documents/)
            $folder = str_starts_with($uploadedFile->getMimeType(), 'image/') ? 'images' : 'documents';
            $filePath = $uploadedFile->store($folder, 'public');
            
            data_set($content, $validated['field'], $filePath);
            $pageContent->update(['content' => $content]);

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully',
                'url' => asset('storage/' . $filePath)
            ]);
        }

        // Use data_set to dynamically update flat or nested arrays (e.g. items.0.title)
        data_set($content, $validated['field'], $validated['value']);

        $pageContent->update(['content' => $content]);

        return response()->json([
            'success' => true,
            'message' => 'Content updated successfully'
        ]);
    }
}
