@extends('layouts.event')

@section('content')
    <div class="space-y-6">
        <!-- Header & Aksi Utama -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Data Tamu / Pelanggan</h1>
                <p class="mt-1 text-sm text-slate-600">Kelola data pelanggan, kirim bukti transaksi, dan lihat QR code check-in.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <form
                    action="{{ route('admin.guests.send-bulk-email') }}"
                    method="POST"
                    class="flex flex-wrap items-center gap-2"
                    onsubmit="return confirm('Kirim bukti transaksi & QR code ke tamu yang dituju?');"
                >
                    @csrf
                    <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-slate-200/90 bg-white/95 px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-2xs transition hover:border-indigo-200 hover:bg-indigo-50/40">
                        <input
                            type="checkbox"
                            name="only_unsent"
                            value="1"
                            class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                        >
                        <span>Hanya yang belum terkirim</span>
                    </label>
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl border border-emerald-200/90 bg-gradient-to-r from-white to-emerald-50/60 px-4 py-2 text-sm font-semibold text-emerald-800 shadow-2xs transition hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-sm"
                    >
                        <i data-lucide="send" class="h-4 w-4 text-emerald-600"></i>
                        <span>Kirim ke Semua Tamu</span>
                    </button>
                </form>

                <a
                    href="{{ route('admin.guests.create') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-indigo-500/20 transition hover:-translate-y-0.5 hover:from-indigo-500 hover:to-violet-500"
                >
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    <span>Tambah Tamu</span>
                </a>
            </div>
        </div>

        <!-- Bar Pencarian -->
        <div class="rounded-2xl border border-indigo-200/70 bg-gradient-to-br from-white via-white to-indigo-50/40 p-4 shadow-xs">
            <form method="GET" action="{{ route('admin.guests.index') }}" class="flex flex-col gap-3 sm:flex-row">
                <div class="relative flex-1">
                    <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-indigo-400"></i>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nama atau email..."
                        class="w-full rounded-xl border border-slate-200/90 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/15"
                    >
                </div>
                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:from-indigo-500 hover:to-violet-500"
                >
                    <span>Cari</span>
                </button>
                @if($search)
                    <a
                        href="{{ route('admin.guests.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                    >
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Tabel Data Tamu -->
        <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200/80">
                    <thead class="bg-gradient-to-r from-slate-50 via-indigo-50/30 to-slate-50">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-bold tracking-wider text-slate-600 uppercase">Nama</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold tracking-wider text-slate-600 uppercase">Email</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold tracking-wider text-slate-600 uppercase">Kategori</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold tracking-wider text-slate-600 uppercase">Status Email</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold tracking-wider text-slate-600 uppercase">Check-In</th>
                            <th class="px-5 py-3.5 text-right text-xs font-bold tracking-wider text-slate-600 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($guests as $guest)
                            <tr class="transition hover:bg-indigo-50/25">
                                <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-slate-900">
                                    {{ $guest->name }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                    {{ $guest->email }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm">
                                    @if(strtolower($guest->category) === 'vip')
                                        <span class="inline-flex items-center rounded-full border border-amber-200 bg-amber-100/90 px-3 py-1 text-xs font-semibold text-amber-800">
                                            {{ $guest->category }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full border border-indigo-200/80 bg-indigo-50/90 px-3 py-1 text-xs font-semibold text-indigo-700">
                                            {{ $guest->category }}
                                        </span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm">
                                    @if($guest->email_sent_at)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-100/90 px-3 py-1 text-xs font-semibold text-emerald-800 shadow-2xs">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Terkirim
                                        </span>
                                        <div class="mt-1 text-xs text-slate-500 tabular-nums">
                                            {{ $guest->email_sent_at->format('d M Y H:i') }}
                                        </div>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                                            Belum
                                        </span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm">
                                    @if($guest->checked_in_at)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-100/90 px-3 py-1 text-xs font-semibold text-emerald-800">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Hadir
                                        </span>
                                        <div class="mt-1 text-xs text-slate-500 tabular-nums">
                                            {{ $guest->checked_in_at->format('d M Y H:i') }}
                                        </div>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                                            Belum Hadir
                                        </span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right text-sm">
                                    <div class="flex justify-end gap-1.5">
                                        <button
                                            type="button"
                                            onclick="openQrModal({{ $guest->id }})"
                                            class="inline-flex items-center rounded-xl border border-indigo-200/80 bg-indigo-50/60 p-2 text-indigo-700 transition hover:border-indigo-300 hover:bg-indigo-100"
                                            title="Lihat QR"
                                        >
                                            <i data-lucide="qr-code" class="h-4 w-4"></i>
                                        </button>
                                        <form action="{{ route('admin.guests.send-email', $guest) }}" method="POST">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="inline-flex items-center rounded-xl border border-sky-200/80 bg-sky-50/60 p-2 text-sky-700 transition hover:border-sky-300 hover:bg-sky-100"
                                                title="Kirim Bukti Bayar & QR Code"
                                            >
                                                <i data-lucide="mail" class="h-4 w-4"></i>
                                            </button>
                                        </form>
                                        <a
                                            href="{{ route('admin.guests.edit', $guest) }}"
                                            class="inline-flex items-center rounded-xl border border-slate-200 bg-white p-2 text-slate-600 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-900"
                                            title="Edit"
                                        >
                                            <i data-lucide="pencil" class="h-4 w-4"></i>
                                        </a>
                                        <form action="{{ route('admin.guests.destroy', $guest) }}" method="POST" onsubmit="return confirm('Hapus tamu ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="inline-flex items-center rounded-xl border border-rose-200/80 bg-rose-50/60 p-2 text-rose-600 transition hover:border-rose-300 hover:bg-rose-100"
                                                title="Hapus"
                                            >
                                                <i data-lucide="trash-2" class="h-4 w-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-sm text-slate-500">
                                    Belum ada data tamu.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($guests->hasPages())
                <div class="border-t border-slate-200/80 bg-slate-50/50 px-5 py-3.5">
                    {{ $guests->links() }}
                </div>
            @endif
        </div>
    </div>

    @foreach($guests as $guest)
        <div
            id="qr-modal-{{ $guest->id }}"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/55 p-4 backdrop-blur-xs"
            onclick="closeQrModal(event, {{ $guest->id }})"
        >
            <div
                class="w-full max-w-sm rounded-2xl border border-indigo-200/80 bg-white p-6 shadow-xl"
                onclick="event.stopPropagation()"
            >
                <div class="mb-4 flex items-start justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">QR Code Tamu</h3>
                        <p class="text-sm font-medium text-slate-600">{{ $guest->name }}</p>
                    </div>
                    <button
                        type="button"
                        onclick="forceCloseQrModal({{ $guest->id }})"
                        class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                    >
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>

                <div class="flex flex-col items-center">
                    <div class="rounded-2xl border border-slate-200/90 bg-gradient-to-br from-white to-slate-50 p-3.5 shadow-2xs">
                        {!! \App\Support\QrCode::svg($guest->qr_token, 220, 1) !!}
                    </div>
                    <p class="mt-3 break-all text-center font-mono text-xs text-slate-500">{{ $guest->qr_token }}</p>
                    <p class="mt-1.5 text-center text-sm font-medium text-slate-700">{{ $guest->email }} · {{ $guest->category }}</p>
                    <span class="mt-3 inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        LUNAS / TERVERIFIKASI
                    </span>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('scripts')
<script>
    function openQrModal(id) {
        const modal = document.getElementById('qr-modal-' + id);
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        lucide.createIcons();
    }
    function forceCloseQrModal(id) {
        const modal = document.getElementById('qr-modal-' + id);
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    function closeQrModal(event, id) {
        if (event.target.id === 'qr-modal-' + id) {
            forceCloseQrModal(id);
        }
    }
</script>
@endpush
