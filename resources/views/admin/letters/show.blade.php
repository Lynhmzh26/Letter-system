@extends('layouts.app')
@section('page-title', 'Letter Detail')

@section('content')
{{-- Back + header --}}
<div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;flex-wrap:wrap;">
    <a href="{{ route('admin.letters.index') }}" class="btn btn-sm">← Back</a>
    <span style="font-size:13px;color:#888780;font-family:monospace">{{ $letter->reference_number }}</span>
    <span class="badge b-{{ $letter->priority == 1 ? 'high' : ($letter->priority == 3 ? 'low' : 'normal') }}">
        {{ $letter->priority_label }} priority
    </span>
    <span class="badge b-{{ $letter->status }}">{{ $letter->status_label }}</span>
    {{-- Delete button pushed to the right --}}
    <form method="POST" action="{{ route('admin.letters.destroy', $letter) }}" style="margin-left:auto;"
          onsubmit="return confirm('Permanently delete {{ addslashes($letter->reference_number) }}?\n\nThis will delete the letter, all progress history, and the PDF file. This cannot be undone.')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger">🗑 Delete Letter</button>
    </form>
</div>

<div style="display:grid;grid-template-columns:1fr 360px;gap:20px;align-items:start;">
{{-- Left col --}}
<div>
    {{-- Letter info --}}
    <div class="card">
        <div class="card-title">{{ $letter->title }}</div>
        <div class="detail-grid">
            <span class="detail-key">Submitted by</span>
            <span class="detail-val">{{ $letter->submittedBy->name }} <span style="color:#888780;font-weight:400">({{ $letter->submittedBy->department }})</span></span>

            <span class="detail-key">Letter type</span>
            <span class="detail-val">{{ $letter->letter_type_label }}</span>

            <span class="detail-key">Priority</span>
            <span class="detail-val">{{ $letter->priority_label }}</span>

            <span class="detail-key">Requested date</span>
            <span class="detail-val">{{ $letter->requested_date ? $letter->requested_date->format('d M Y') : '—' }}</span>

            <span class="detail-key">Submitted at</span>
            <span class="detail-val">{{ $letter->submitted_at->format('d M Y, g:i A') }}</span>

            @if($letter->reviewedBy)
            <span class="detail-key">Reviewed by</span>
            <span class="detail-val">{{ $letter->reviewedBy->name }} — {{ $letter->reviewed_at->format('d M Y') }}</span>
            @endif

            @if($letter->description)
            <span class="detail-key" style="padding-top:4px">Description</span>
            <span class="detail-val" style="font-weight:400;line-height:1.5">{{ $letter->description }}</span>
            @endif
        </div>
    </div>

    {{-- PDF attachment --}}
    <div class="card">
        <div class="card-title">Attached Letter</div>
        <div class="pdf-preview">
            <div class="pdf-thumb">PDF</div>
            <div style="flex:1">
                <div style="font-size:13px;font-weight:500">{{ $letter->pdf_original_name }}</div>
                <div style="font-size:12px;color:#888780;margin-top:2px">Uploaded {{ $letter->submitted_at->format('d M Y') }}</div>
            </div>
            <a href="{{ route('admin.letters.download', $letter) }}" class="btn btn-sm">Download PDF</a>
        </div>
    </div>

    {{-- Progress timeline --}}
    <div class="card">
        <div class="card-title">Progress Timeline</div>
        <div class="timeline">
            {{-- Latest updates first (newest at top) --}}
            @foreach($letter->progressUpdates as $update)
            <div class="tl-item">
                <div class="tl-track">
                    <div class="tl-dot dot-{{ $update->status_changed_to }}"></div>
                    <div class="tl-line"></div>
                </div>
                <div class="tl-body">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:2px;">
                        <div class="tl-heading">{{ $update->status_label }}</div>
                        @if($loop->first)
                            <span class="badge b-{{ $update->status_changed_to }}" style="font-size:10px;padding:1px 6px;">Latest</span>
                        @endif
                    </div>
                    @if($update->note)
                    <div class="tl-note">{{ $update->note }}</div>
                    @endif
                    <div class="tl-time">
                        {{ $update->created_at->format('d M Y, g:i A') }}
                        — by {{ $update->updatedBy->name }}
                    </div>
                </div>
            </div>
            @endforeach

            {{-- Submitted entry always at the bottom --}}
            <div class="tl-item">
                <div class="tl-track">
                    <div class="tl-dot dot-pending"></div>
                </div>
                <div class="tl-body">
                    <div class="tl-heading">Submitted</div>
                    <div class="tl-note">Letter received by the system.</div>
                    <div class="tl-time">{{ $letter->submitted_at->format('d M Y, g:i A') }} — by {{ $letter->submittedBy->name }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Right col: Update progress --}}
<div>
    <div class="card progress-box">
        <div class="card-title">Update Progress</div>

        <form method="POST" action="{{ route('admin.letters.progress', $letter) }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Change status to</label>
                <select name="status" class="form-control" required>
                    @foreach(\App\Models\LetterSubmission::STATUSES as $key => $s)
                        <option value="{{ $key }}" {{ $letter->status === $key ? 'selected' : '' }}>
                            {{ $s['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Note for secretary <span style="color:#AEADA8;font-weight:400">(optional)</span></label>
                <textarea name="note" class="form-control"
                    placeholder="Add context, feedback, or instructions for the secretary..."></textarea>
            </div>

            <div class="form-group" style="display:flex;align-items:center;gap:8px">
                <input type="checkbox" name="notify" value="1" id="notify" checked>
                <label for="notify" style="font-size:13px;color:#5A5955;cursor:pointer">Notify secretary by email</label>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%">
                Save Update &amp; Notify
            </button>
        </form>
    </div>

    {{-- Quick decide --}}
    @if(in_array($letter->status, ['pending', 'under_review']))
    <div class="card">
        <div class="card-title">Quick Decision</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
            <form method="POST" action="{{ route('admin.letters.decide', $letter) }}">
                @csrf
                <input type="hidden" name="decision" value="approved">
                <button type="submit" class="btn btn-success" style="width:100%">Approve</button>
            </form>
            <form method="POST" action="{{ route('admin.letters.decide', $letter) }}">
                @csrf
                <input type="hidden" name="decision" value="declined">
                <button type="submit" class="btn btn-danger" style="width:100%">Decline</button>
            </form>
        </div>
        <div style="font-size:11px;color:#AEADA8;margin-top:8px;text-align:center">
            Quick decisions automatically notify the secretary.
        </div>
    </div>
    @endif
</div>
</div>
@endsection
