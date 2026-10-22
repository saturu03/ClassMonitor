<x-layouts::auth>
    <div class="flex flex-col gap-6">
        <x-auth-header title="Buat akun" description="Lengkapi data di bawah untuk membuat akun ClassMonitor." />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-5">
            @csrf

            <flux:input
                name="name"
                label="Nama lengkap"
                :value="old('name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                placeholder="Nama lengkap"
            />

            <flux:input
                name="email"
                label="Alamat email"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="nama@sekolah.sch.id"
            />

            <flux:input
                name="password"
                label="Kata sandi"
                type="password"
                required
                autocomplete="new-password"
                placeholder="Minimal 8 karakter"
                viewable
            />

            <flux:input
                name="password_confirmation"
                label="Konfirmasi kata sandi"
                type="password"
                required
                autocomplete="new-password"
                placeholder="Ulangi kata sandi"
                viewable
            />

            <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                Buat akun
            </flux:button>
        </form>

        <div class="space-x-1 text-center text-sm text-zinc-600 rtl:space-x-reverse">
            <span>Sudah punya akun?</span>
            <flux:link :href="route('login')" wire:navigate>Masuk</flux:link>
        </div>
    </div>
</x-layouts::auth>
