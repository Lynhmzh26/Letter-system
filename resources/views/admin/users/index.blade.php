@extends('layouts.app')
@section('page-title', 'Manage Users')

@section('content')
<div class="tbl-wrap">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th style="width:200px">Email</th>
                <th style="width:120px">Department</th>
                <th style="width:90px">Role</th>
                <th style="width:80px">Status</th>
                <th style="width:130px">Joined</th>
                <th style="width:90px">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>
                    <div style="font-weight:500">{{ $user->name }}</div>
                    <div style="font-size:12px;color:#888780">{{ $user->phone }}</div>
                </td>
                <td style="font-size:13px;color:#5A5955">{{ $user->email }}</td>
                <td style="font-size:13px;color:#5A5955">{{ $user->department ?? '—' }}</td>
                <td><span class="badge b-{{ $user->role }}">{{ ucfirst($user->role) }}</span></td>
                <td>
                    <span class="badge {{ $user->is_active ? 'b-active' : 'b-inactive' }}">
                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td style="font-size:12px;color:#888780">{{ $user->created_at->format('d M Y') }}</td>
                <td>
                    @if($user->id !== auth()->id())
                    <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                        @csrf
                        <button type="submit" class="btn btn-xs {{ $user->is_active ? 'btn-danger' : 'btn-success' }}">
                            {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                        </button>
                    </form>
                    @else
                    <span style="font-size:12px;color:#AEADA8">You</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $users->links() }}
@endsection
