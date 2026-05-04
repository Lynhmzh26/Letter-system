<?php

namespace App\Http\Controllers;

use App\Models\LetterSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SecretaryController extends Controller
{
    // ── Dashboard ──────────────────────────────────────────────────────────

    public function dashboard()
    {
        $letters = LetterSubmission::where('submitted_by', Auth::id())
            ->latest()
            ->get();

        $stats = [
            'total'    => $letters->count(),
            'pending'  => $letters->where('status', 'pending')->count(),
            'approved' => $letters->where('status', 'approved')->count(),
            'declined' => $letters->where('status', 'declined')->count(),
        ];

        $recent = $letters->take(10);

        return view('secretary.dashboard', compact('stats', 'recent'));
    }

    // ── Show submit form ───────────────────────────────────────────────────

    public function create()
    {
        $letterTypes = LetterSubmission::LETTER_TYPES;
        return view('secretary.submit', compact('letterTypes'));
    }

    // ── Store new submission ───────────────────────────────────────────────

    public function store(Request $request)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'letter_type'    => 'required|string',
            'priority'       => 'required|in:1,2,3',
            'description'    => 'nullable|string|max:2000',
            'requested_date' => 'nullable|date',
            'pdf_file'       => 'required|file|mimes:pdf|max:10240', // 10MB max
        ]);

        // Store PDF in storage/app/letters/{user_id}/
        $file        = $request->file('pdf_file');
        $fileName    = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $storagePath = $file->storeAs('letters/' . Auth::id(), $fileName);

        LetterSubmission::create([
            'submitted_by'      => Auth::id(),
            'title'             => $request->title,
            'letter_type'       => $request->letter_type,
            'priority'          => $request->priority,
            'description'       => $request->description,
            'requested_date'    => $request->requested_date,
            'pdf_path'          => $storagePath,
            'pdf_original_name' => $file->getClientOriginalName(),
        ]);

        return redirect()->route('secretary.dashboard')
            ->with('success', 'Your letter has been submitted successfully. You will be notified once the admin reviews it.');
    }

    // ── Track letter ───────────────────────────────────────────────────────

    public function show(LetterSubmission $letter)
    {
        // If this letter belongs to someone else, show a friendly message
        if ($letter->submitted_by !== Auth::id()) {
            return redirect()->route('secretary.dashboard')
                ->with('error', 'You can only view your own letters. Make sure you are logged in with the correct secretary account.');
        }

        $letter->load(['progressUpdates.updatedBy', 'reviewedBy']);
        return view('secretary.track', compact('letter'));
    }

    // ── Delete Letter (secretary can only delete their own pending letters) ─────

    public function destroy(LetterSubmission $letter)
    {
        if ($letter->submitted_by !== Auth::id()) {
            return redirect()->route('secretary.dashboard')
                ->with('error', 'You can only delete your own letters.');
        }

        // Only allow deletion of pending letters
        if ($letter->status !== 'pending') {
            return redirect()->route('secretary.dashboard')
                ->with('error', 'You can only delete letters that are still pending. Once a letter is under review or decided, contact the admin.');
        }

        // Delete the PDF file from storage
        $disk = $letter->storage_disk ?? config('filesystems.default');
        if (Storage::disk($disk)->exists($letter->pdf_path)) {
            Storage::disk($disk)->delete($letter->pdf_path);
        }

        $ref = $letter->reference_number;
        $letter->forceDelete();

        return redirect()->route('secretary.dashboard')
            ->with('success', 'Letter ' . $ref . ' has been deleted successfully.');
    }

    // ── Notifications ──────────────────────────────────────────────────────

    public function notifications()
    {
        $user = Auth::user();

        // Mark all unread as read when page is opened
        $user->unreadNotifications->markAsRead();

        $notifications = $user->notifications()->latest()->paginate(20);

        return view('secretary.notifications', compact('notifications'));
    }

    // ── Mark single notification read + redirect to letter ────────────────

    public function markNotificationRead(string $id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        $letterId = $notification->data['letter_id'] ?? null;
        if ($letterId) {
            return redirect()->route('secretary.letters.show', $letterId);
        }

        return redirect()->route('secretary.notifications');
    }

    // ── Download own PDF ───────────────────────────────────────────────────

    public function downloadPdf(LetterSubmission $letter)
    {
        if ($letter->submitted_by !== Auth::id()) {
            abort(403);
        }

        $path = storage_path('app/' . $letter->pdf_path);
        if (!file_exists($path)) {
            abort(404, 'File not found.');
        }

        return response()->download($path, $letter->pdf_original_name);
    }
}
