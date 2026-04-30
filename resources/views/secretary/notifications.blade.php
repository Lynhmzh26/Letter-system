@extends('layouts.app')
@section('page-title', 'Notifications')

@section('content')
<div style="max-width:700px;">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <div>
            <div style="font-size:16px;font-weight:600;">Notifications</div>
            <div style="font-size:13px;color:#888780;margin-top:2px;">
                Updates on your letter submissions
            </div>
        </div>
    </div>

    @if($notifications->isEmpty())
        {{-- Empty state --}}
        <div class="card" style="text-align:center;padding:56px 20px;">
            <div style="font-size:40px;margin-bottom:12px;">🔔</div>
            <div style="font-size:15px;font-weight:500;margin-bottom:6px;">No notifications yet</div>
            <div style="font-size:13px;color:#888780;">
                You will receive notifications here when an admin updates the status of your letters.
            </div>
            <div style="margin-top:20px;">
                <a href="{{ route('secretary.dashboard') }}" class="btn btn-primary btn-sm">Go to Dashboard</a>
            </div>
        </div>
    @else
        <div class="card" style="padding:0;overflow:hidden;">
            @foreach($notifications as $notif)
                @php
                    $data      = $notif->data;
                    $status    = $data['new_status'] ?? 'pending';
                    $isUnread  = is_null($notif->read_at);
                    $statusMap = [
                        'pending'      => ['label' => 'Pending',      'color' => '#92400E', 'bg' => '#FEF3C7'],
                        'under_review' => ['label' => 'Under Review', 'color' => '#1E40AF', 'bg' => '#DBEAFE'],
                        'approved'     => ['label' => 'Approved',     'color' => '#065F46', 'bg' => '#D1FAE5'],
                        'declined'     => ['label' => 'Declined',     'color' => '#991B1B', 'bg' => '#FEE2E2'],
                        'completed'    => ['label' => 'Completed',    'color' => '#374151', 'bg' => '#F3F4F6'],
                    ];
                    $sc = $statusMap[$status] ?? $statusMap['pending'];

                    $iconMap = [
                        'approved'     => '✅',
                        'declined'     => '❌',
                        'under_review' => '🔍',
                        'completed'    => '📁',
                        'pending'      => '🕐',
                    ];
                    $icon = $iconMap[$status] ?? '🔔';
                @endphp

                <a href="{{ route('secretary.notifications.read', $notif->id) }}"
                   style="display:flex;gap:14px;padding:16px 20px;border-bottom:1px solid #F0F0EE;text-decoration:none;color:inherit;transition:background .15s;
                          {{ $isUnread ? 'background:#F8FAFF;' : 'background:#fff;' }}">

                    {{-- Unread indicator dot --}}
                    <div style="display:flex;flex-direction:column;align-items:center;gap:4px;padding-top:4px;flex-shrink:0;">
                        <div style="width:8px;height:8px;border-radius:50%;background:{{ $isUnread ? '#2563EB' : '#E5E7EB' }};flex-shrink:0;"></div>
                    </div>

                    {{-- Icon --}}
                    <div style="width:38px;height:38px;border-radius:50%;background:{{ $sc['bg'] }};display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;">
                        {{ $icon }}
                    </div>

                    {{-- Content --}}
                    <div style="flex:1;min-width:0;">
                        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:10px;margin-bottom:4px;">
                            <div style="font-size:13px;font-weight:{{ $isUnread ? '600' : '500' }};color:#1A1A17;line-height:1.4;">
                                Your letter
                                <span style="font-family:monospace;font-size:12px;color:#888780;">{{ $data['reference_number'] ?? '' }}</span>
                                has been updated to
                                <span style="display:inline-block;padding:1px 8px;border-radius:20px;font-size:11px;font-weight:600;background:{{ $sc['bg'] }};color:{{ $sc['color'] }};">
                                    {{ $sc['label'] }}
                                </span>
                            </div>
                            <div style="font-size:11px;color:#AEADA8;white-space:nowrap;flex-shrink:0;padding-top:2px;">
                                {{ $notif->created_at->diffForHumans() }}
                            </div>
                        </div>

                        {{-- Letter title --}}
                        @if(!empty($data['title']))
                        <div style="font-size:12px;color:#5A5955;margin-bottom:4px;">
                            {{ $data['title'] }}
                        </div>
                        @endif

                        {{-- Admin note --}}
                        @if(!empty($data['note']))
                        <div style="font-size:12px;color:#374151;background:#F8F9FA;border-left:3px solid #D1D5DB;padding:6px 10px;border-radius:0 4px 4px 0;margin-top:4px;">
                            <span style="color:#888780;font-weight:500;">Admin note: </span>{{ $data['note'] }}
                        </div>
                        @endif

                        {{-- CTA --}}
                        <div style="font-size:12px;color:#2563EB;margin-top:6px;font-weight:500;">
                            View letter →
                        </div>
                    </div>
                </a>
            @endforeach

            {{-- Last row: no bottom border --}}
            <style>.card a:last-child { border-bottom: none !important; }</style>
        </div>

        {{-- Pagination --}}
        <div style="margin-top:12px;display:flex;justify-content:flex-end;">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
