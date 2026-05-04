@extends('layouts.app')
@section('page-title', 'View Permissions')

@section('content')
{{-- Filter bar --}}
<form method="GET" class="filter-bar" action="{{ route('admin.letters.index') }}">
    <input class="form-control" type="text" name="search" value="{{ request('search') }}"
           placeholder="Search reference, title or name...">

    <select class="form-control" name="status" style="width:150px">
        <option value="">All statuses</option>
        @foreach(\App\Models\LetterSubmission::STATUSES as $key => $s)
            <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>{{ $s['label'] }}</option>
        @endforeach
    </select>

    <select class="form-control" name="letter_type" style="width:160px">
        <option value="">All types</option>
        @foreach(\App\Models\LetterSubmission::LETTER_TYPES as $key => $label)
            <option value="{{ $key }}" {{ request('letter_type') == $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>

    <select class="form-control" name="priority" style="width:130px">
        <option value="">All priorities</option>
        <option value="1" {{ request('priority') == 1 ? 'selected' : '' }}>High</option>
        <option value="2" {{ request('priority') == 2 ? 'selected' : '' }}>Normal</option>
        <option value="3" {{ request('priority') == 3 ? 'selected' : '' }}>Low</option>
    </select>

    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    <a href="{{ route('admin.letters.index') }}" class="btn btn-sm">Reset</a>
</form>

<div class="tbl-wrap">
    <table>
        <thead>
            <tr>
                <th style="width:125px">Reference</th>
                <th>Title</th>
                <th style="width:135px">Submitted by</th>
                <th style="width:120px">Type</th>
                <th style="width:90px">Priority</th>
                <th style="width:115px">Status</th>
                <th style="width:90px">Submitted</th>
                <th style="width:120px">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($letters as $letter)
            <tr class="hover-row" onclick="location.href='{{ route('admin.letters.show', $letter) }}'">
                <td style="font-size:12px;color:#888780;font-family:monospace">{{ $letter->reference_number }}</td>
                <td>{{ $letter->title }}</td>
                <td>{{ $letter->submittedBy->name }}</td>
                <td style="font-size:12px;color:#5A5955">{{ $letter->letter_type_label }}</td>
                <td><span class="badge b-{{ $letter->priority == 1 ? 'high' : ($letter->priority == 3 ? 'low' : 'normal') }}">{{ $letter->priority_label }}</span></td>
                <td><span class="badge b-{{ $letter->status }}">{{ $letter->status_label }}</span></td>
                <td style="font-size:12px;color:#888780">{{ $letter->submitted_at->format('d M Y') }}</td>
                <td onclick="event.stopPropagation()" style="display:flex;gap:6px;align-items:center;">
                    <a href="{{ route('admin.letters.show', $letter) }}" class="btn btn-xs">View</a>
                    <form method="POST" action="{{ route('admin.letters.destroy', $letter) }}"
                          onsubmit="return confirm('Permanently delete {{ addslashes($letter->reference_number) }}? This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-xs btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="empty-state">No letters found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
<div style="display:flex;justify-content:flex-end;">
    {{ $letters->links() }}
</div>
@endsection
