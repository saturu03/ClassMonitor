<x-layouts::auth>
    <div class="flex flex-col gap-6">

        <x-auth-header title="Masuk ke akun Anda" description="Silakan login untuk melanjutkan." />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5" autocomplete="off">
            @csrf

            <flux:input name="email" label="Email" type="email" required autocomplete="off"
                placeholder="Masukkan email" class:input="!text-black" />

            <flux:input name="password" label="Password" type="password" required autocomplete="new-password"
                placeholder="Masukkan password" viewable class:input="!text-black" />

            <flux:checkbox name="remember" label="Ingat saya" :checked="old('remember')" />

            <flux:button variant="primary" type="submit" class="w-full">
                Masuk
            </flux:button>
        </form>

        @if (Route::has('register'))
            <div class="text-center text-sm text-slate-500">
                Belum punya akun?

                <flux:link :href="route('register')" wire:navigate>
                    Daftar
                </flux:link>
            </div>
        @endif

    </div>
</x-layouts::auth>
