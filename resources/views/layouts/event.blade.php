<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Event Management' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <div class="min-h-screen">
        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-6">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 text-lg font-semibold text-slate-900">
                        <i data-lucide="ticket" class="h-5 w-5"></i>
                        <span>Event Admin</span>
                    </a>
                    <nav class="hidden items-center gap-1 md:flex">
                        <a href="{{ route('admin.dashboard') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-slate-100 text-slate-900' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">Dashboard</a>
                        <a href="{{ route('admin.guests.index') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.guests.*') ? 'bg-slate-100 text-slate-900' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">Tamu</a>
                        <a href="{{ route('admin.officers.index') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.officers.*') ? 'bg-slate-100 text-slate-900' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">Petugas</a>
                        <a href="{{ route('scan.index') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('scan.*') ? 'bg-slate-100 text-slate-900' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">Scan</a>
                    </nav>
                </div>
                <div class="flex items-center gap-3">
                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-medium text-slate-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500">Administrator</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 rounded-md border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                            <i data-lucide="log-out" class="h-4 w-4"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
            <div class="border-t border-slate-200 px-4 py-2 md:hidden">
                <nav class="flex flex-wrap gap-1">
                    <a href="{{ route('admin.dashboard') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-slate-100 text-slate-900' : 'text-slate-600' }}">Dashboard</a>
                    <a href="{{ route('admin.guests.index') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.guests.*') ? 'bg-slate-100 text-slate-900' : 'text-slate-600' }}">Tamu</a>
                    <a href="{{ route('admin.officers.index') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.officers.*') ? 'bg-slate-100 text-slate-900' : 'text-slate-600' }}">Petugas</a>
                    <a href="{{ route('scan.index') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('scan.*') ? 'bg-slate-100 text-slate-900' : 'text-slate-600' }}">Scan</a>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    <i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <i data-lucide="alert-circle" class="mt-0.5 h-4 w-4"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </div>

    <script>lucide.createIcons();</script>
    @stack('scripts')
</body>
</html>
