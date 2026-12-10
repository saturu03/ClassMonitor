@extends('layouts.event')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.guests.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-slate-900">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali ke daftar tamu
        </a>
        <h1 class="mt-2 text-2xl font-semibold text-slate-900">Tambah Tamu / Pelanggan</h1>
        <p class="mt-1 text-sm text-slate-600">Masukkan data pelanggan baru. QR code dibuat otomatis dan bukti transaksi bisa langsung dikirim ke email tamu.</p>
    </div>

    <div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6">
        <form action="{{ route('admin.guests.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required class="w-full rounded-md border border-slate-200 px-3 py-2 text-sm text-slate-900 focus:border-slate-400 focus:outline-none">
            </div>
            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required class="w-full rounded-md border border-slate-200 px-3 py-2 text-sm text-slate-900 focus:border-slate-400 focus:outline-none">
            </div>
            <div>
                <label for="category" class="mb-1.5 block text-sm font-medium text-slate-700">Kategori</label>
                <select id="category" name="category" required class="w-full rounded-md border border-slate-200 px-3 py-2 text-sm text-slate-900 focus:border-slate-400 focus:outline-none">
                    <option value="" disabled {{ old('category') ? '' : 'selected' }}>Pilih kategori</option>
                    <option value="VIP" {{ old('category') === 'VIP' ? 'selected' : '' }}>VIP</option>
                    <option value="Reguler" {{ old('category') === 'Reguler' ? 'selected' : '' }}>Reguler</option>
                    <option value="Media" {{ old('category') === 'Media' ? 'selected' : '' }}>Media</option>
                    <option value="Sponsor" {{ old('category') === 'Sponsor' ? 'selected' : '' }}>Sponsor</option>
                    <option value="Lainnya" {{ old('category') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>
            <div class="flex items-start gap-2 rounded-md border border-slate-200 bg-slate-50 p-3">
                <input type="checkbox" id="send_email" name="send_email" value="1" {{ old('send_email', true) ? 'checked' : '' }} class="mt-0.5 h-4 w-4 rounded border-slate-300 text-slate-900">
                <div>
                    <label for="send_email" class="text-sm font-medium text-slate-800">Kirim bukti transaksi & QR code sekarang</label>
                    <p class="mt-0.5 text-xs text-slate-500">Email akan dikirim ke alamat ini setelah data tamu disimpan.</p>
                </div>
            </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Simpan Tamu</button>
                <a href="{{ route('admin.guests.index') }}" class="inline-flex items-center rounded-md border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
