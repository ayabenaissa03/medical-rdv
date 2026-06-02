<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('messages.app_title') }}</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
<div class="min-h-screen md:flex">
    <aside class="hidden md:flex md:w-72 md:flex-col md:justify-between bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 text-slate-100 shadow-2xl">
        <div>
            <div class="px-6 py-6 border-b border-slate-700/70">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="h-11 w-11 rounded-xl bg-cyan-500/20 text-cyan-300 ring-1 ring-cyan-400/40 grid place-items-center font-semibold">MB</div>
                    <div>
                        <p class="text-lg font-semibold tracking-wide">{{ __('messages.app_title') }}</p>
                        <p class="text-xs text-slate-400">Medical management panel</p>
                    </div>
                </a>
            </div>

            <div class="px-5 pt-5">
                <div class="rounded-2xl bg-slate-800/70 p-4 ring-1 ring-slate-700">
                    <p class="text-[11px] uppercase tracking-[0.2em] text-slate-400">Profile</p>
                    <p class="mt-2 font-semibold truncate">{{ Auth::user()->name }}</p>
                    <p class="text-sm text-slate-400 truncate">{{ Auth::user()->email }}</p>
                    <a href="{{ route('profile.edit') }}" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-cyan-500 px-3 py-2 text-sm font-medium text-white hover:bg-cyan-400 transition">
                        View my profile
                    </a>
                </div>
            </div>

            <nav class="px-4 py-6 space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center rounded-xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-cyan-500 text-white shadow-lg shadow-cyan-900/30' : 'text-slate-200 hover:bg-slate-700/80' }}">
                    Dashboard
                </a>
                <a href="{{ route('appointments.index') }}" class="flex items-center rounded-xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('appointments.*') ? 'bg-cyan-500 text-white shadow-lg shadow-cyan-900/30' : 'text-slate-200 hover:bg-slate-700/80' }}">
                    Appointments
                </a>
                <a href="{{ route('doctors.index') }}" class="flex items-center rounded-xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('doctors.*') ? 'bg-cyan-500 text-white shadow-lg shadow-cyan-900/30' : 'text-slate-200 hover:bg-slate-700/80' }}">
                    Doctors
                </a>
            </nav>
        </div>

        <div class="px-4 pb-6">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full rounded-xl bg-rose-500 px-4 py-3 text-sm font-semibold text-white hover:bg-rose-400 transition">
                    Log out
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1">
        <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/95 backdrop-blur-sm">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-6 py-5">
                <div>
                    <h1 class="text-2xl font-semibold">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-sm text-slate-500">@yield('page-subtitle', 'Manage appointments, doctors and account settings.')</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="inline-flex rounded-xl border border-slate-200 bg-slate-100 p-1">
                        <a href="{{ route('locale.switch', 'en') }}" class="rounded-lg px-3 py-1 text-xs font-semibold transition {{ app()->getLocale() === 'en' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">
                            EN
                        </a>
                        <a href="{{ route('locale.switch', 'fr') }}" class="rounded-lg px-3 py-1 text-xs font-semibold transition {{ app()->getLocale() === 'fr' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">
                            FR
                        </a>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="hidden rounded-full bg-slate-100 px-3 py-2 text-sm text-slate-700 sm:inline-flex hover:bg-slate-200 transition">
                        {{ Auth::user()->name }}
                    </a>
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-slate-200 text-slate-700 font-semibold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>
        </header>

        <div class="mx-auto max-w-7xl px-6 py-6">
            @if(session('error'))
                <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-700">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700">{{ session('success') }}</div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

<footer class="border-t border-slate-200 bg-white py-4">
    <div class="mx-auto max-w-7xl px-6 text-center text-sm text-slate-500">
        {{ __('messages.app_title') }} — {{ date('Y') }}. All rights reserved.
    </div>
</footer>

<script>
    window.appTranslations = {
        edit: "{{ __('messages.edit') }}",
        delete: "{{ __('messages.delete') }}",
        cancel: "{{ __('messages.cancel') }}",
        delete_confirmation: "{{ __('messages.delete_confirmation', ['id' => ':id']) }}",
        appointments_not_found: "{{ __('messages.appointments_not_found') }}",
        appointments_load_error: "{{ __('messages.appointments_load_error') }}",
        cancel_appointment: "{{ __('messages.cancel_appointment') }}",
    };
</script>
<script>
    // Defensive cleanup in case any stale backdrop remains from older compiled assets.
    document.addEventListener('DOMContentLoaded', function () {
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('padding-right');
        document.querySelectorAll('.modal-backdrop').forEach(function (el) {
            el.remove();
        });
    });
</script>
</body>
</html>