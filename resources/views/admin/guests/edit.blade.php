@extends('layouts.event')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.guests.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-slate-900">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali ke daftar tamu
        </a>
        <h1 class="mt-2 text-2xl font-semibold text-slate-900">Edit Tamu / Pelanggan</h1>
        <p class="mt-1 text-sm text-slate-600">Perbarui informasi pelanggan.</p>
    </div>

    <div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6">
        <form action="{{ route('admin.guests.update', $guest) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name', $guest->name) }}" required class="w-full rounded-md border border-slate-200 px-3 py-2 text-sm text-slate-900 focus:border-slate-400 focus:outline-none">
            </div>
            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $guest->email) }}" required class="w-full rounded-md border border-slate-200 px-3 py-2 text-sm text-slate-900 focus:border-slate-400 focus:outline-none">
            </div>
            <div>
                <label for="category" class="mb-1.5 block text-sm font-medium text-slate-700">Kategori</label>
                <select id="category" name="category" required class="w-full rounded-md border border-slate-200 px-3 py-2 text-sm text-slate-900 focus:border-slate-400 focus:outline-none">
                    @foreach(['VIP','Reguler','Media','Sponsor','Lainnya'] as $cat)
                        <option value="{{ $cat }}" {{ old('category', $guest->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                    @if(!in_array(old('category', $guest->category), ['VIP','Reguler','Media','Sponsor','Lainnya']))
                        <option value="{{ old('category', $guest->category) }}" selected>{{ old('category', $guest->category) }}</option>
                    @endif
                </select>
            </div>
            <div class="rounded-md border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
                <span class="font-medium text-slate-700">QR Token:</span> <span class="break-all">{{ $guest->qr_token }}</span>
            </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Simpan Perubahan</button>
                <a href="{{ route('admin.guests.index') }}" class="inline-flex items-center rounded-md border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
