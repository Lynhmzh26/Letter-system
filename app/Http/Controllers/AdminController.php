<?php

namespace App\Http\Controllers;

use App\Models\LetterSubmission;
use App\Models\ProgressUpdate;
use App\Models\User;
use App\Notifications\LetterStatusUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // ── Dashboard ──────────────────────────────────────────────────────────

    public function dashboard()
    {
        $stats = [
            'total'       => LetterSubmission::count(),
            'pending'     => LetterSubmission::where('status', 'pending')->count(),
            'under_review'=> LetterSubmission::where('status', 'under_review')->count(),
            'approved'    => LetterSubmission::where('status', 'approved')->count(),
            'declined'    => LetterSubmission::where('status', 'declined')->count(),
            'completed'   => LetterSubmission::where('status', 'completed')->count(),
        ];

        $recentLetters = LetterSubmission::with('submittedBy')
            ->latest()
            ->take(5)
            ->get();

        $totalSecretaries = User::secretaries()->count();

        return view('admin.dashboard', compact('stats', 'recentLetters', 'totalSecretaries'));
    }

    // ── List All Letters ───────────────────────────────────────────────────

    public function letterIndex(Request $request)
    {
        $query = LetterSubmission::with('submittedBy');

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('letter_type')) {
            $query->where('letter_type', $request->letter_type);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('reference_number', 'like', "%{$search}%")
                  ->orWhereHas('submittedBy', fn($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        $letters = $query->latest()->paginate(15)->withQueryString();

        return view('admin.letters.index', compact('letters'));
    }

    // ── View Single Letter ─────────────────────────────────────────────────

    public function letterShow(LetterSubmission $letter)
    {
        $letter->load(['submittedBy', 'reviewedBy', 'progressUpdates.updatedBy']);
        return view('admin.letters.show', compact('letter'));
    }

    // ── Accept / Decline shortcut ──────────────────────────────────────────

    public function letterDecide(Request $request, LetterSubmission $letter)
    {
        $request->validate([
            'decision' => 'required|in:approved,declined',
            'note'     => 'nullable|string|max:1000',
        ]);

        $newStatus = $request->decision;

        $this->applyStatusUpdate($letter, $newStatus, $request->note ?? '');

        $action = $newStatus === 'approved' ? 'approved' : 'declined';
        return back()->with('success', "Letter has been {$action} successfully.");
    }

    // ── Update Progress ────────────────────────────────────────────────────

    public function letterUpdateProgress(Request $request, LetterSubmission $letter)
    {
        $request->validate([
            'status' => 'required|in:pending,under_review,approved,declined,completed',
            'note'   => 'nullable|string|max:2000',
            'notify' => 'nullable|boolean',
        ]);

        $this->applyStatusUpdate(
            $letter,
            $request->status,
            $request->note ?? '',
            $request->boolean('notify', true)
        );

        return back()->with('success', 'Progress updated and secretary has been notified.');
    }

    // ── Download PDF ───────────────────────────────────────────────────────

    public function downloadPdf(LetterSubmission $letter)
    {
        $path = storage_path('app/' . $letter->pdf_path);

        if (!file_exists($path)) {
            abort(404, 'PDF file not found.');
        }

        return response()->download($path, $letter->pdf_original_name);
    }

    // ── Private helper ─────────────────────────────────────────────────────

    private function applyStatusUpdate(
        LetterSubmission $letter,
        string $newStatus,
        string $note = '',
        bool $notify = true
    ): void {
        $oldStatus = $letter->status;

        $letter->update([
            'status'      => $newStatus,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        ProgressUpdate::create([
            'letter_submission_id' => $letter->id,
            'updated_by'           => Auth::id(),
            'status_changed_to'    => $newStatus,
            'note'                 => $note,
            'notify_secretary'     => $notify,
        ]);

        // Send notification to the secretary who submitted
        if ($notify) {
            $letter->submittedBy->notify(new LetterStatusUpdated($letter, $newStatus, $note));
        }
    }

    // ── Delete Letter (admin can delete any letter) ───────────────────────────

    public function letterDestroy(LetterSubmission $letter)
    {
        // Delete the PDF file from storage
        $disk = $letter->storage_disk ?? config('filesystems.default');
        if (Storage::disk($disk)->exists($letter->pdf_path)) {
            Storage::disk($disk)->delete($letter->pdf_path);
        }

        // Force delete removes it permanently (bypasses soft delete)
        $letter->forceDelete();

        return redirect()->route('admin.letters.index')
            ->with('success', 'Letter ' . $letter->reference_number . ' has been permanently deleted.');
    }

    // ── Manage Users ───────────────────────────────────────────────────────

    public function userIndex()
    {
        $users = User::latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function userToggleActive(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }
        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "User has been {$status}.");
    }
}
