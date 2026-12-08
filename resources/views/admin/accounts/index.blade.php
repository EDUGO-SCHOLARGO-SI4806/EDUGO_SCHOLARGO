@extends('layouts.super-admin')

@section('title', 'Manajemen Akun')

@section('content')
    <div class="mb-6 flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Akun</h1>
            <p class="mt-1 text-sm text-gray-500">Daftar seluruh akun di ScholarGO.</p>
        </div>

        @if ($pendingCount > 0)
            <a href="{{ route('admin.accounts.index', ['role' => 'penyelenggara', 'status' => 'pending']) }}"
               class="rounded-xl bg-yellow-50 px-4 py-2 text-sm font-medium text-yellow-800 ring-1 ring-yellow-200 hover:bg-yellow-100">
                {{ $pendingCount }} penyelenggara menunggu verifikasi
            </a>
        @endif
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-800 ring-1 ring-green-200">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200">{{ session('error') }}</div>
    @endif
    @error('ids')
        <div class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200">{{ $message }}</div>
    @enderror

    {{-- PBI-05: cari dan filter --}}
    <form method="GET" action="{{ route('admin.accounts.index') }}"
          class="mb-6 grid gap-3 rounded-2xl border border-gray-200 bg-white p-4 md:grid-cols-[1fr_180px_200px_auto]">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama atau email..."
               class="rounded-xl border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">

        <select name="role" class="rounded-xl border border-gray-300 px-3 py-2 text-sm">
            <option value="">Semua peran</option>
            @foreach (\App\Models\User::ROLE_LABELS as $value => $label)
                <option value="{{ $value }}" @selected(($filters['role'] ?? null) === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <select name="status" class="rounded-xl border border-gray-300 px-3 py-2 text-sm">
            <option value="">Semua status verifikasi</option>
            @foreach (\App\Models\User::STATUS_LABELS as $value => $label)
                <option value="{{ $value }}" @selected(($filters['status'] ?? null) === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <div class="flex gap-2">
            <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">Terapkan</button>
            @if ($hasFilter)
                <a href="{{ route('admin.accounts.index') }}" class="rounded-xl border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Reset</a>
            @endif
        </div>
    </form>

    @php($pendingOnPage = $accounts->filter(fn ($a) => $a->organizerProfile?->isPending())->count())

    {{-- BARU: setujui banyak akun sekaligus --}}
    @if ($pendingOnPage > 0)
        <form id="bulk-form" method="POST" action="{{ route('admin.accounts.bulk-approve') }}"
              onsubmit="return confirm('Setujui semua akun yang dipilih?')"
              class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3">
            @csrf
            <p class="text-sm text-emerald-800">Centang akun berstatus Menunggu, lalu setujui sekaligus. Dokumen yang belum lengkap otomatis dilewati.</p>
            <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">Setujui yang dipilih</button>
        </form>
    @endif

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                <tr>
                    <th class="px-4 py-3">
                        @if ($pendingOnPage > 0)
                            <input type="checkbox" id="select-all" title="Pilih semua yang menunggu" class="h-4 w-4 rounded border-gray-300">
                        @endif
                    </th>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Peran</th>
                    <th class="px-4 py-3">Status Verifikasi</th>
                    <th class="px-4 py-3">Terdaftar</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($accounts as $account)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            @if ($account->organizerProfile?->isPending())
                                <input type="checkbox" name="ids[]" value="{{ $account->id }}" form="bulk-form"
                                       class="row-check h-4 w-4 rounded border-gray-300">
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-500">{{ $accounts->firstItem() + $loop->index }}</td>
                        <td class="px-4 py-3 font-medium">{{ $account->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $account->email }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $account->roleBadgeClass() }}">{{ $account->roleLabel() }}</span>
                        </td>
                        <td class="px-4 py-3">
                            @if ($account->statusBadgeClass())
                                <span class="whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium {{ $account->statusBadgeClass() }}">{{ $account->verificationLabel() }}</span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $account->created_at?->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.accounts.show', $account) }}"
                               class="rounded-xl bg-emerald-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-emerald-700">
                                {{ $account->organizerProfile?->isPending() ? 'Tinjau' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center text-gray-500">
                            {{ $hasFilter ? 'Tidak ada akun yang cocok dengan pencarian atau filter.' : 'Belum ada akun.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $accounts->links() }}</div>

    <script>
        document.getElementById('select-all')?.addEventListener('change', function () {
            document.querySelectorAll('.row-check').forEach(function (c) { c.checked = this.checked; }, this);
        });
    </script>
@endsection