@extends('layouts.event')

@section('content')
    <div class="relative space-y-7">
        <!-- Header & Quick Actions -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard</h1>
                <p class="mt-1 text-sm text-slate-600">Ringkasan pelanggan, bukti transaksi, dan check-in event.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a
                    href="{{ route('admin.guests.index') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-indigo-200/90 bg-white/90 px-4 py-2 text-sm font-medium text-slate-800 shadow-xs backdrop-blur transition hover:-translate-y-0.5 hover:border-indigo-300 hover:bg-indigo-50/50"
                >
                    <i data-lucide="user-plus" class="h-4 w-4 text-indigo-600"></i>
                    <span>Kelola Tamu</span>
                </a>
                <a
                    href="{{ route('admin.officers.index') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-indigo-500/20 transition hover:-translate-y-0.5 hover:from-indigo-500 hover:to-violet-500"
                >
                    <i data-lucide="shield" class="h-4 w-4"></i>
                    <span>Kelola Petugas</span>
                </a>
            </div>
        </div>

        <!-- 3 Kartu Statistik Utama -->
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <!-- Kartu 1: Total Pelanggan/Tamu -->
            <div class="group relative overflow-hidden rounded-2xl border border-indigo-200/70 bg-gradient-to-br from-white via-white to-indigo-50/50 p-6 shadow-xs transition duration-200 hover:-translate-y-1 hover:border-indigo-300 hover:shadow-md">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold tracking-wider text-slate-500 uppercase">Total Pelanggan/Tamu</p>
                        <div class="mt-2.5 flex items-center gap-2.5">
                            <span class="text-3xl font-extrabold tracking-tight text-slate-900 tabular-nums">{{ $totalGuests }}</span>
                            <span class="rounded-full bg-indigo-100/80 px-2.5 py-0.5 text-xs font-semibold text-indigo-700">
                                Terdaftar
                            </span>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">Seluruh data tamu terdaftar di event</p>
                    </div>
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 text-white shadow-sm shadow-indigo-500/25 transition group-hover:scale-105">
                        <i data-lucide="users" class="h-5 w-5"></i>
                    </div>
                </div>
            </div>

            <!-- Kartu 2: Email Bukti Transaksi Terkirim -->
            <div class="group relative overflow-hidden rounded-2xl border border-emerald-200/70 bg-gradient-to-br from-white via-white to-emerald-50/50 p-6 shadow-xs transition duration-200 hover:-translate-y-1 hover:border-emerald-300 hover:shadow-md">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold tracking-wider text-slate-500 uppercase">Email Bukti Transaksi Terkirim</p>
                        <p class="mt-2.5 text-3xl font-extrabold tracking-tight text-slate-900 tabular-nums">{{ $emailSent }}</p>
                        <p class="mt-1 text-xs font-semibold text-emerald-700 tabular-nums">{{ $emailSentPercentage }}% dari total tamu</p>
                    </div>
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-500 text-white shadow-sm shadow-emerald-500/25 transition group-hover:scale-105">
                        <i data-lucide="mail-check" class="h-5 w-5"></i>
                    </div>
                </div>
                <div class="mt-4 h-2.5 w-full overflow-hidden rounded-full bg-emerald-100/80">
                    <div
                        class="h-2.5 rounded-full bg-gradient-to-r from-emerald-500 to-teal-400 transition-all duration-300"
                        style="width: {{ $emailSentPercentage }}%"
                    ></div>
                </div>
            </div>

            <!-- Kartu 3: Sudah Check-In -->
            <div class="group relative overflow-hidden rounded-2xl border border-sky-200/70 bg-gradient-to-br from-white via-white to-sky-50/50 p-6 shadow-xs transition duration-200 hover:-translate-y-1 hover:border-sky-300 hover:shadow-md sm:col-span-2 lg:col-span-1">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold tracking-wider text-slate-500 uppercase">Sudah Check-In</p>
                        <p class="mt-2.5 text-3xl font-extrabold tracking-tight text-slate-900 tabular-nums">{{ $checkedIn }}</p>
                        <p class="mt-1 text-xs font-semibold text-sky-700 tabular-nums">{{ $checkedInPercentage }}% dari total tamu</p>
                    </div>
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-500 to-indigo-600 text-white shadow-sm shadow-sky-500/25 transition group-hover:scale-105">
                        <i data-lucide="scan-line" class="h-5 w-5"></i>
                    </div>
                </div>
                <div class="mt-4 h-2.5 w-full overflow-hidden rounded-full bg-sky-100/80">
                    <div
                        class="h-2.5 rounded-full bg-gradient-to-r from-sky-500 to-indigo-500 transition-all duration-300"
                        style="width: {{ $checkedInPercentage }}%"
                    ></div>
                </div>
            </div>
        </div>

        <!-- 2 Kartu Menu Utama -->
        <div class="grid gap-5 sm:grid-cols-2">
            <a
                href="{{ route('admin.guests.index') }}"
                class="group flex items-center justify-between gap-4 rounded-2xl border border-slate-200/90 bg-white p-6 shadow-xs transition duration-200 hover:-translate-y-0.5 hover:border-indigo-300 hover:shadow-md"
            >
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-fuchsia-500 to-indigo-600 text-white shadow-xs transition group-hover:scale-105">
                        <i data-lucide="user-plus" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <p class="text-base font-bold text-slate-900 transition group-hover:text-indigo-600">Kelola Tamu</p>
                        <p class="mt-0.5 text-sm text-slate-600">Tambah, edit, kirim bukti transaksi &amp; QR code, dan kelola data pelanggan.</p>
                    </div>
                </div>
                <i data-lucide="chevron-right" class="h-5 w-5 shrink-0 text-slate-400 transition group-hover:translate-x-1 group-hover:text-indigo-600"></i>
            </a>

            <a
                href="{{ route('admin.officers.index') }}"
                class="group flex items-center justify-between gap-4 rounded-2xl border border-slate-200/90 bg-white p-6 shadow-xs transition duration-200 hover:-translate-y-0.5 hover:border-indigo-300 hover:shadow-md"
            >
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-500 to-indigo-600 text-white shadow-xs transition group-hover:scale-105">
                        <i data-lucide="shield" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <p class="text-base font-bold text-slate-900 transition group-hover:text-indigo-600">Kelola Petugas</p>
                        <p class="mt-0.5 text-sm text-slate-600">Tambah atau hapus akun petugas check-in.</p>
                    </div>
                </div>
                <i data-lucide="chevron-right" class="h-5 w-5 shrink-0 text-slate-400 transition group-hover:translate-x-1 group-hover:text-indigo-600"></i>
            </a>
        </div>

        <!-- Ringkasan Aktivitas Terbaru -->
        <div class="grid gap-5 lg:grid-cols-2">
            <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-sm font-bold text-slate-900">Aktivitas Check-In Terbaru</h2>
                    <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700 tabular-nums">
                        {{ $checkedIn }} hadir
                    </span>
                </div>
                <p class="mt-2 text-xs text-slate-500">
                    @if ($checkedIn > 0)
                        Sudah ada {{ $checkedIn }} tamu yang melakukan check-in pada event ini.
                    @else
                        Belum ada aktivitas check-in hari ini.
                    @endif
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-sm font-bold text-slate-900">Status Pengiriman Bukti Transaksi</h2>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 tabular-nums">
                        {{ $emailSent }}/{{ $totalGuests }} terkirim
                    </span>
                </div>
                <p class="mt-2 text-xs text-slate-500">
                    Sebanyak {{ $emailSentPercentage }}% tamu sudah menerima email bukti transaksi &amp; QR code.
                </p>
            </div>
        </div>
    </div>
@endsection
