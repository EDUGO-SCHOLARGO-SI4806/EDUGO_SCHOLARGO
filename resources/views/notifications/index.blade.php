@extends('layouts.app')
@section('title', 'Notifikasi - ScholarGO')

@section('content')
<div class="sg-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Notifikasi</span>
        @if(auth()->user()->unreadNotifications()->exists())
            <form method="POST" action="{{ route('notifications.readAll') }}" class="m-0">
                @csrf
                <button class="btn btn-sm btn-sg-outline">Tandai semua dibaca</button>
            </form>
        @endif
    </div>
    <div class="card-body">
        @forelse($notifications as $n)
            <form method="POST" action="{{ route('notifications.read', $n->id) }}" class="m-0">
                @csrf
                <button type="submit" class="doc-item w-100 border-0 text-start" style="{{ $n->read_at ? '' : 'background:#e8f5f2;' }}">
                    <div class="doc-info">
                        <div class="doc-name">
                            {{ $n->data['message'] ?? '-' }}
                            @unless($n->read_at)<span class="sg-badge sg-badge-info ms-1">Baru</span>@endunless
                        </div>
                        <div class="doc-meta">Status: {{ $n->data['status_label'] ?? '-' }} • {{ $n->created_at->diffForHumans() }}</div>
                    </div>
                </button>
            </form>
        @empty
            <p class="text-center text-muted py-4 mb-0">Belum ada notifikasi.</p>
        @endforelse

        <div class="mt-3">{{ $notifications->links() }}</div>
    </div>
</div>
@endsection
