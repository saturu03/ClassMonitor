<x-layouts::auth>
    <div class="flex flex-col gap-6">
        <x-auth-header title="Atur ulang kata sandi" description="Masukkan kata sandi baru untuk akun Anda." />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-5">
            @csrf

            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <flux:input
                name="email"
                value="{{ request('email') }}"
                label="Alamat email"
                type="email"
                required
                autocomplete="email"
            />

            <flux:input
                name="password"
                label="Kata sandi baru"
                type="password"
                required
                autocomplete="new-password"
                placeholder="Kata sandi baru"
                viewable
            />

            <flux:input
                name="password_confirmation"
                label="Konfirmasi kata sandi"
                type="password"
                required
                autocomplete="new-password"
                placeholder="Ulangi kata sandi baru"
                viewable
            />

            <flux:button type="submit" variant="primary" class="w-full" data-test="reset-password-button">
                Atur ulang kata sandi
            </flux:button>
        </form>
    </div>
</x-layouts::auth>
