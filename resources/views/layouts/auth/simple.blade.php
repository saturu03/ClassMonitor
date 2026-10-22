<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-zinc-100 font-sans text-zinc-900 antialiased">
        <div class="flex min-h-svh flex-col items-center justify-center gap-6 px-4 py-10">
            <a href="{{ route('home') }}" class="flex items-center gap-3 font-medium">
                <span class="flex size-10 items-center justify-center rounded-xl bg-navy-800 text-white shadow-sm">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block text-base font-semibold tracking-tight text-navy-900">
                        ClassMonitor
                    </span>
                    <span class="block text-[11px] text-zinc-500">
                        Sistem Manajemen Komputer Laboratorium
                    </span>
                </span>
            </a>

            <div class="w-full max-w-sm rounded-xl border border-zinc-200 bg-white p-6 shadow-sm sm:p-8">
                {{ $slot }}
            </div>

            <p class="text-[11px] text-zinc-400">
                &copy; {{ date('Y') }} ClassMonitor
            </p>
        </div>

        @fluxScripts
    </body>
</html>
