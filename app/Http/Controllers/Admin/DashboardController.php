<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Inquiry;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $stats = [
            'total_inquiries' => Inquiry::count(),
            'pending_inquiries' => Inquiry::where('status', 'pending')->count(),
            'total_messages' => ContactMessage::count(),
            'unread_messages' => ContactMessage::where('status', 'unread')->count(),
        ];

        $recentInquiries = Inquiry::latest()->take(5)->get();
        $recentMessages = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries', 'recentMessages'));
    }

    public function inquiries(Request $request)
    {
        $query = Inquiry::query();

        // Search text (child name, parent name, email, phone)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('child_name', 'like', "%{$search}%")
                  ->orWhere('parent_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Program filter
        if ($request->filled('program')) {
            $query->where('program_interested', $request->program);
        }

        // Academic Year filter
        if ($request->filled('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Admission Status filter
        if ($request->filled('admission')) {
            if ($request->admission === 'selected') {
                $query->where('is_selected', true);
            } elseif ($request->admission === 'rejected') {
                $query->where('is_rejected', true);
            } elseif ($request->admission === 'pending') {
                $query->where('is_selected', false)->where('is_rejected', false);
            }
        }

        $inquiries = $query->latest()->paginate(15)->withQueryString();

        return view('admin.inquiries.index', compact('inquiries'));
    }

    /**
     * Update status of an inquiry.
     */
    public function updateInquiryStatus(Request $request, Inquiry $inquiry)
    {
        $request->validate([
            'status' => 'required|string|in:pending,reviewed,contacted',
        ]);

        $inquiry->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Inquiry status updated successfully.');
    }

    /**
     * Toggle selection status of an inquiry.
     */
    public function toggleInquirySelection(Inquiry $inquiry)
    {
        $inquiry->update([
            'is_selected' => !$inquiry->is_selected,
            'is_rejected' => false,
        ]);

        $statusMessage = $inquiry->is_selected ? 'selected for admission' : 'removed from selection';
        return redirect()->back()->with('success', 'Student ' . $statusMessage . ' successfully.');
    }

    /**
     * Toggle rejection status of an inquiry.
     */
    public function toggleInquiryRejection(Inquiry $inquiry)
    {
        $inquiry->update([
            'is_rejected' => !$inquiry->is_rejected,
            'is_selected' => false,
        ]);

        $statusMessage = $inquiry->is_rejected ? 'marked as rejected' : 'removed from rejection';
        return redirect()->back()->with('success', 'Student ' . $statusMessage . ' successfully.');
    }

    /**
     * Download PDF list of inquiries as per search filters.
     */
    public function downloadPDF(Request $request)
    {
        $query = Inquiry::query();

        // Search text (child name, parent name, email, phone)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('child_name', 'like', "%{$search}%")
                  ->orWhere('parent_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Program filter
        if ($request->filled('program')) {
            $query->where('program_interested', $request->program);
        }

        // Academic Year filter
        if ($request->filled('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Admission Status filter
        if ($request->filled('admission')) {
            if ($request->admission === 'selected') {
                $query->where('is_selected', true);
            } elseif ($request->admission === 'rejected') {
                $query->where('is_rejected', true);
            } elseif ($request->admission === 'pending') {
                $query->where('is_selected', false)->where('is_rejected', false);
            }
        }

        $students = $query->orderBy('child_name')->get();
        $siteSettings = SiteSetting::first();

        $pdf = Pdf::loadView('admin.inquiries.pdf', compact('students', 'siteSettings'));
        return $pdf->stream('inquiries_list.pdf');
    }

    /**
     * Delete an inquiry.
     */
    public function deleteInquiry(Inquiry $inquiry)
    {
        $inquiry->delete();
        return redirect()->back()->with('success', 'Inquiry deleted successfully.');
    }

    /**
     * Display list of contact messages.
     */
    public function messages()
    {
        $messages = ContactMessage::latest()->paginate(15);
        return view('admin.messages.index', compact('messages'));
    }

    /**
     * Update status of a contact message.
     */
    public function updateMessageStatus(Request $request, ContactMessage $message)
    {
        $request->validate([
            'status' => 'required|string|in:unread,read',
        ]);

        $message->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Message marked as ' . $request->status . '.');
    }

    /**
     * Delete a contact message.
     */
    public function deleteMessage(ContactMessage $message)
    {
        $message->delete();
        return redirect()->back()->with('success', 'Message deleted successfully.');
    }

    /**
     * Show site settings form.
     */
    public function settings()
    {
        $settings = SiteSetting::first() ?? new SiteSetting();
        return view('admin.settings', compact('settings'));
    }

    /**
     * Update site settings.
     */
    public function updateSettings(Request $request)
    {
        $settings = SiteSetting::first() ?? new SiteSetting();

        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'contact_email' => 'required|email|max:255',
            'contact_phone' => 'required|string|max:20',
            'address' => 'required|string',
            'facebook_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'google_map_url' => 'nullable|string|max:2000',
            'office_hours' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($settings->logo_path) {
                Storage::disk('public')->delete($settings->logo_path);
            }
            $validated['logo_path'] = $request->file('logo')->store('images', 'public');
        }

        $settings->update($validated);

        return redirect()->back()->with('success', 'Site settings updated successfully.');
    }
}
