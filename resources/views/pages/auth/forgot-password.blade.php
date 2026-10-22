<x-layouts::auth>
    <div class="flex flex-col gap-6">
        <x-auth-header title="Lupa kata sandi" description="Masukkan email Anda untuk menerima tautan pengaturan ulang kata sandi." />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-5">
            @csrf

            <flux:input
                name="email"
                label="Alamat email"
                type="email"
                required
                autofocus
                placeholder="nama@sekolah.sch.id"
            />

            <flux:button variant="primary" type="submit" class="w-full" data-test="email-password-reset-link-button">
                Kirim tautan reset
            </flux:button>
        </form>

        <div class="space-x-1 text-center text-sm text-zinc-500 rtl:space-x-reverse">
            <span>Atau, kembali ke</span>
            <flux:link :href="route('login')" wire:navigate>halaman masuk</flux:link>
        </div>
    </div>
</x-layouts::auth>
