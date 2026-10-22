<x-layouts::auth>
    <div class="flex flex-col gap-6">
        <x-auth-header title="Verifikasi email" description="Konfirmasi alamat email Anda untuk mengaktifkan seluruh fitur ClassMonitor." />

        <flux:text class="text-center">
            Silakan verifikasi alamat email Anda melalui tautan yang baru kami kirimkan.
        </flux:text>

        @if (session('status') == 'verification-link-sent')
            <flux:text class="text-center font-medium !text-green-600 dark:!text-green-400">
                Tautan verifikasi baru telah dikirim ke alamat email yang Anda daftarkan.
            </flux:text>
        @endif

        <div class="flex flex-col items-center gap-3">
            <form method="POST" action="{{ route('verification.send') }}" class="w-full">
                @csrf
                <flux:button type="submit" variant="primary" class="w-full">
                    Kirim ulang email verifikasi
                </flux:button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <flux:button variant="ghost" type="submit" class="text-sm cursor-pointer" data-test="logout-button">
                    Keluar
                </flux:button>
            </form>
        </div>
    </div>
</x-layouts::auth>
