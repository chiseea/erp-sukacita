
@extends('layouts.app')

@section('page-heading', 'Notification Center')

@section('content')
<div class="page-content">

    {{-- Header halaman --}}
    <div style="display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:20px;">

        <div>
            <h3>Semua Notifikasi</h3>
            <p style="color:#64748B;font-size:13px;margin-top:5px;">
                Informasi dan pemberitahuan aktivitas ERP.
            </p>
        </div>

        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">

            {{-- Tombol kembali ke Dashboard --}}
            <a href="{{ route('dashboard') }}"
               style="display:inline-flex;align-items:center;gap:7px;padding:9px 14px;background:#EFF6FF;color:#173B65;border:1px solid #DBEAFE;border-radius:7px;text-decoration:none;font-size:12px;font-weight:600;">
                ← Kembali ke Dashboard
            </a>

            {{-- Tombol tandai semua dibaca --}}
            @if(auth()->user()->unreadNotifications->count() > 0)
                <form action="{{ route('notifications.readAll') }}" method="POST">
                    @csrf

                    <button type="submit"
                        style="padding:9px 14px;background:#173B65;color:white;border:0;border-radius:7px;cursor:pointer;">
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif

        </div>
    </div>

    {{-- Daftar notifikasi --}}
    @forelse($notifications as $notification)

        <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
            @csrf

            <button type="submit"
                style="display:flex;width:100%;text-align:left;align-items:flex-start;gap:12px;padding:16px;margin-bottom:10px;border:1px solid #E2E8F0;border-radius:10px;background:{{ $notification->read_at ? '#FFFFFF' : '#EFF6FF' }};cursor:pointer;">

                {{-- Ikon notifikasi --}}
                <div style="width:34px;height:34px;display:flex;align-items:center;justify-content:center;background:#DBEAFE;color:#2563EB;border-radius:8px;font-weight:bold;flex-shrink:0;">
                    !
                </div>

                {{-- Informasi notifikasi --}}
                <div style="flex:1;">

                    <strong style="font-size:13px;color:#172033;">
                        {{ $notification->data['title'] ?? 'Notifikasi' }}
                    </strong>

                    <p style="font-size:12px;color:#64748B;margin-top:5px;">
                        {{ $notification->data['message'] ?? '' }}
                    </p>

                    <small style="display:block;margin-top:7px;color:#94A3B8;">
                        {{ $notification->created_at->diffForHumans() }}
                    </small>

                </div>

                {{-- Penanda belum dibaca --}}
                @if(!$notification->read_at)
                    <span style="width:8px;height:8px;background:#2563EB;border-radius:50%;flex-shrink:0;"></span>
                @endif

            </button>
        </form>

    @empty

        {{-- Tampilan jika belum ada notifikasi --}}
        <div style="padding:40px;text-align:center;background:white;border-radius:10px;">

            <h3 style="color:#64748B;">
                Belum ada notifikasi
            </h3>

            <p style="color:#94A3B8;font-size:13px;margin-top:8px;">
                Notifikasi akan muncul ketika terdapat aktivitas yang perlu diperhatikan.
            </p>

        </div>

    @endforelse

    {{-- Pagination --}}
    <div style="margin-top:20px;">
        {{ $notifications->links() }}
    </div>

</div>
@endsection
