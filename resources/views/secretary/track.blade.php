@extends('layouts.app')
@section('page-title', 'Track Letter')

@section('content')
<div style="max-width:700px;">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;flex-wrap:wrap;">
        <a href="{{ route('secretary.dashboard') }}" class="btn btn-sm">← Back</a>
        <span style="font-size:13px;color:#888780;font-family:monospace">{{ $letter->reference_number }}</span>
        <span class="badge b-{{ $letter->status }}">{{ $letter->status_label }}</span>
        {{-- Only pending letters can be deleted by the secretary --}}
        @if($letter->status === 'pending')
        <form method="POST" action="{{ route('secretary.letters.destroy', $letter) }}" style="margin-left:auto;"
              onsubmit="return confirm('Delete {{ addslashes($letter->reference_number) }}?\n\nThe PDF file will also be deleted. This cannot be undone.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger">🗑 Delete Letter</button>
        </form>
        @endif
    </div>

    {{-- Letter info --}}
    <div class="card">
        <div class="card-title">{{ $letter->title }}</div>
        <div class="detail-grid">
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
            <span class="detail-val">{{ $letter->reviewedBy->name }}</span>
            @endif

            @if($letter->description)
            <span class="detail-key" style="padding-top:4px">Description</span>
            <span class="detail-val" style="font-weight:400;line-height:1.5">{{ $letter->description }}</span>
            @endif
        </div>
    </div>

    {{-- Current status callout --}}
    @php
        $callouts = [
            'pending'      => ['bg'=>'#FEF3C7','border'=>'#FDE68A','color'=>'#92400E','msg'=>'Your letter has been received and is in the queue. The admin will review it soon.'],
            'under_review' => ['bg'=>'#DBEAFE','border'=>'#BFDBFE','color'=>'#1E40AF','msg'=>'Great news! The admin is currently reviewing your letter.'],
            'approved'     => ['bg'=>'#D1FAE5','border'=>'#A7F3D0','color'=>'#065F46','msg'=>'Your letter has been approved! Check the admin notes below for details.'],
            'declined'     => ['bg'=>'#FEE2E2','border'=>'#FECACA','color'=>'#991B1B','msg'=>'Your letter was not approved this time. Please read the admin notes for the reason.'],
            'completed'    => ['bg'=>'#F3F4F6','border'=>'#E5E7EB','color'=>'#374151','msg'=>'This request has been fully completed and closed.'],
        ];
        $c = $callouts[$letter->status] ?? $callouts['pending'];
    @endphp
    <div style="background:{{ $c['bg'] }};border:1px solid {{ $c['border'] }};border-radius:10px;padding:14px 16px;margin-bottom:16px;font-size:13px;color:{{ $c['color'] }};">
        <strong>{{ $letter->status_label }}:</strong> {{ $c['msg'] }}
    </div>

    {{-- PDF --}}
    <div class="card">
        <div class="card-title">Submitted Letter</div>
        <div class="pdf-preview">
            <div class="pdf-thumb">PDF</div>
            <div style="flex:1">
                <div style="font-size:13px;font-weight:500">{{ $letter->pdf_original_name }}</div>
                <div style="font-size:12px;color:#888780;margin-top:2px">Submitted {{ $letter->submitted_at->format('d M Y') }}</div>
            </div>
            <a href="{{ route('secretary.letters.download', $letter) }}" class="btn btn-sm">Download</a>
        </div>
    </div>

    {{-- Timeline --}}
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
                    <div class="tl-time">{{ $update->created_at->format('d M Y, g:i A') }}</div>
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
                    <div class="tl-note">Your letter was successfully received by the system.</div>
                    <div class="tl-time">{{ $letter->submitted_at->format('d M Y, g:i A') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
