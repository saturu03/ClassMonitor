@extends('layouts.event')

@section('content')
    <div class="space-y-6">
        <!-- Header & Tombol Tambah Petugas -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Akun Petugas</h1>
                <p class="mt-1 text-sm text-slate-600">Kelola akun petugas yang dapat melakukan scan check-in.</p>
            </div>

            <a
                href="{{ route('admin.officers.create') }}"
                class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-500/20 transition hover:-translate-y-0.5 hover:from-indigo-500 hover:to-violet-500"
            >
                <i data-lucide="user-plus" class="h-4 w-4"></i>
                <span>Tambah Petugas</span>
            </a>
        </div>

        <!-- Tabel Akun Petugas -->
        <div class="overflow-hidden rounded-2xl border border-indigo-200/70 bg-gradient-to-br from-white via-white to-indigo-50/40 shadow-xs">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200/80">
                    <thead class="bg-gradient-to-r from-slate-50 via-indigo-50/35 to-slate-50">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-bold tracking-wider text-slate-600 uppercase">Nama</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold tracking-wider text-slate-600 uppercase">Email</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold tracking-wider text-slate-600 uppercase">Dibuat</th>
                            <th class="px-5 py-3.5 text-right text-xs font-bold tracking-wider text-slate-600 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white/90">
                        @forelse($officers as $officer)
                            <tr class="transition hover:bg-indigo-50/25">
                                <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-slate-900">
                                    {{ $officer->name }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                    {{ $officer->email }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-500 tabular-nums">
                                    {{ $officer->created_at?->format('d M Y H:i') }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right text-sm">
                                    <div class="flex justify-end gap-1.5">
                                        @if(\Illuminate\Support\Facades\Route::has('admin.officers.edit'))
                                            <a
                                                href="{{ route('admin.officers.edit', $officer) }}"
                                                class="inline-flex items-center rounded-xl border border-slate-200 bg-white p-2 text-slate-600 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-900"
                                                title="Edit"
                                            >
                                                <i data-lucide="pencil" class="h-4 w-4"></i>
                                            </a>
                                        @endif
                                        <form action="{{ route('admin.officers.destroy', $officer) }}" method="POST" onsubmit="return confirm('Hapus akun petugas ini?');">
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
                                <td colspan="4" class="px-5 py-14 text-center">
                                    <div class="mx-auto flex max-w-xs flex-col items-center">
                                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500/15 via-violet-500/15 to-cyan-400/15 text-indigo-600 ring-1 ring-indigo-200/70">
                                            <i data-lucide="id-card" class="h-6 w-6"></i>
                                        </div>
                                        <p class="mt-3.5 text-sm font-semibold text-slate-700">Belum ada akun petugas.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($officers, 'hasPages') && $officers->hasPages())
                <div class="border-t border-slate-200/80 bg-slate-50/50 px-5 py-3.5">
                    {{ $officers->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
