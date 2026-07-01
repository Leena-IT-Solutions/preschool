<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Inquiry;
use App\Models\PageContent;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Helper to get page contents by page key.
     */
    private function getPageContent(string $pageKey)
    {
        return PageContent::where('page_key', $pageKey)
            ->get()
            ->keyBy('section_key')
            ->map(function ($item) {
                return $item->content;
            });
    }

    public function home()
    {
        $content = $this->getPageContent('home');
        return view('public.home', compact('content'));
    }

    public function about()
    {
        $content = $this->getPageContent('about');
        return view('public.about', compact('content'));
    }

    public function learningApproach()
    {
        $content = $this->getPageContent('learning-approach');
        return view('public.learning-approach', compact('content'));
    }

    public function facilities()
    {
        $content = $this->getPageContent('facilities');
        return view('public.facilities', compact('content'));
    }

    public function admission()
    {
        $content = $this->getPageContent('admission');
        $homeContent = $this->getPageContent('home');
        return view('public.admission', compact('content', 'homeContent'));
    }

    public function notices()
    {
        $content = $this->getPageContent('notices');
        return view('public.notices', compact('content'));
    }

    public function contact()
    {
        $content = $this->getPageContent('contact');
        return view('public.contact', compact('content'));
    }

    /**
     * Handle Admission Inquiry Submission
     */
    public function submitInquiry(Request $request)
    {
        $validated = $request->validate([
            'child_name' => 'required|string|max:255',
            'child_dob' => 'required|date',
            'parent_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'program_interested' => 'required|string|max:100',
            'academic_year' => 'required|string|max:20',
            'message' => 'nullable|string',
        ]);

        Inquiry::create($validated);

        return redirect()->back()->with('success', 'Thank you! Your admission inquiry has been submitted successfully. We will get in touch with you shortly.');
    }

    /**
     * Handle Contact Message Submission
     */
    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        ContactMessage::create($validated);

        return redirect()->back()->with('success', 'Thank you! Your message has been sent successfully. We will respond to you soon.');
    }
}
