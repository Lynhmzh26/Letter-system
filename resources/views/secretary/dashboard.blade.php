@extends('layouts.app')
@section('page-title', 'Dashboard')

@section('content')
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-label">My Submissions</div>
        <div class="stat-val">{{ $stats['total'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Pending</div>
        <div class="stat-val c-warn">{{ $stats['pending'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Approved</div>
        <div class="stat-val c-succ">{{ $stats['approved'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Declined</div>
        <div class="stat-val c-danger">{{ $stats['declined'] }}</div>
    </div>
</div>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
    <div style="font-size:14px;font-weight:600;">My Letters</div>
    <a href="{{ route('secretary.letters.create') }}" class="btn btn-primary btn-sm">+ New Request</a>
</div>

<div class="tbl-wrap">
    <table>
        <thead>
            <tr>
                <th style="width:125px">Reference</th>
                <th>Title</th>
                <th style="width:120px">Type</th>
                <th style="width:90px">Priority</th>
                <th style="width:110px">Status</th>
                <th style="width:100px">Submitted</th>
                <th style="width:120px">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recent as $letter)
            <tr class="hover-row" onclick="location.href='{{ route('secretary.letters.show', $letter) }}'">
                <td style="font-size:12px;color:#888780;font-family:monospace">{{ $letter->reference_number }}</td>
                <td>{{ $letter->title }}</td>
                <td style="font-size:12px;color:#5A5955">{{ $letter->letter_type_label }}</td>
                <td><span class="badge b-{{ $letter->priority == 1 ? 'high' : ($letter->priority == 3 ? 'low' : 'normal') }}">{{ $letter->priority_label }}</span></td>
                <td><span class="badge b-{{ $letter->status }}">{{ $letter->status_label }}</span></td>
                <td style="font-size:12px;color:#888780">{{ $letter->submitted_at->format('d M Y') }}</td>
                <td onclick="event.stopPropagation()" style="display:flex;gap:6px;align-items:center;">
                    <a href="{{ route('secretary.letters.show', $letter) }}" class="btn btn-xs">Track</a>
                    @if($letter->status === 'pending')
                    <form method="POST" action="{{ route('secretary.letters.destroy', $letter) }}"
                          onsubmit="return confirm('Delete {{ addslashes($letter->reference_number) }}? The PDF will also be deleted. This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-xs btn-danger">Delete</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="empty-state">
                    No submissions yet. <a href="{{ route('secretary.letters.create') }}" style="color:#1D4ED8">Submit your first letter →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
