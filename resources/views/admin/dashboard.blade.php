@extends('layouts.app')
@section('page-title', 'Dashboard')

@section('content')
{{-- Stat cards --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-label">Total Letters</div>
        <div class="stat-val">{{ $stats['total'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Pending</div>
        <div class="stat-val c-warn">{{ $stats['pending'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Under Review</div>
        <div class="stat-val c-info">{{ $stats['under_review'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Approved</div>
        <div class="stat-val c-succ">{{ $stats['approved'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Declined</div>
        <div class="stat-val c-danger">{{ $stats['declined'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Secretaries</div>
        <div class="stat-val c-muted">{{ $totalSecretaries }}</div>
    </div>
</div>

{{-- Recent submissions --}}
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
    <div style="font-size:14px;font-weight:600;">Recent Submissions</div>
    <a href="{{ route('admin.letters.index') }}" class="btn btn-sm">View all</a>
</div>

<div class="tbl-wrap">
    <table>
        <thead>
            <tr>
                <th style="width:120px">Reference</th>
                <th>Title</th>
                <th style="width:140px">Submitted by</th>
                <th style="width:90px">Priority</th>
                <th style="width:110px">Status</th>
                <th style="width:70px">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentLetters as $letter)
            <tr class="hover-row" onclick="location.href='{{ route('admin.letters.show', $letter) }}'">
                <td style="font-size:12px;color:#888780;font-family:monospace">{{ $letter->reference_number }}</td>
                <td>{{ $letter->title }}</td>
                <td>{{ $letter->submittedBy->name }}</td>
                <td><span class="badge b-{{ $letter->priority == 1 ? 'high' : ($letter->priority == 3 ? 'low' : 'normal') }}">{{ $letter->priority_label }}</span></td>
                <td><span class="badge b-{{ $letter->status }}">{{ $letter->status_label }}</span></td>
                <td><a href="{{ route('admin.letters.show', $letter) }}" class="btn btn-xs">View</a></td>
            </tr>
            @empty
            <tr><td colspan="6" class="empty-state">No submissions yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
