@props(['title' => null])
@php
    $isAdmin           = auth()->user()->isAdmin();
    $pendingLetters    = $isAdmin ? \App\Models\LetterRequest::pending()->count() : 0;
    $pendingComplaints = $isAdmin ? \App\Models\Complaint::pending()->count() : 0;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' — SIRA' : 'SIRA' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <header class="bg-white shadow-sm ring-1 ring-slate-200">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
            <span class="text-xl font-extrabold tracking-tight text-emerald-700">SIRA</span>

            <div class="flex items-center gap-4">
                <div class="text-right text-sm leading-tight">
                    <p class="font-medium text-slate-900">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-500">{{ auth()->user()->role->label() }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <nav class="border-t border-slate-100">
            <div class="mx-auto flex max-w-6xl gap-1 overflow-x-auto px-4 py-2">
                @if ($isAdmin)
                    <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">Dashboard</x-nav-link>
                    <x-nav-link :href="route('admin.residents.index')" :active="request()->routeIs('admin.residents.*')">Data Warga</x-nav-link>
                    <x-nav-link :href="route('admin.letters.index')" :active="request()->routeIs('admin.letters.*')">
                        Surat Pengantar
                        @if ($pendingLetters > 0)
                            <span class="ml-1 rounded-full bg-amber-500 px-1.5 py-0.5 text-xs font-semibold text-white">{{ $pendingLetters }}</span>
                        @endif
                    </x-nav-link>
                    <x-nav-link :href="route('admin.complaints.index')" :active="request()->routeIs('admin.complaints.*')">
                        Pengaduan
                        @if ($pendingComplaints > 0)
                            <span class="ml-1 rounded-full bg-amber-500 px-1.5 py-0.5 text-xs font-semibold text-white">{{ $pendingComplaints }}</span>
                        @endif
                    </x-nav-link>
                    <x-nav-link :href="route('admin.dues.index')" :active="request()->routeIs('admin.dues.*')">Iuran</x-nav-link>
                @else
                    <x-nav-link :href="route('warga.dashboard')" :active="request()->routeIs('warga.dashboard')">Dashboard</x-nav-link>
                    <x-nav-link :href="route('warga.letters.index')" :active="request()->routeIs('warga.letters.*')">Surat Pengantar</x-nav-link>
                    <x-nav-link :href="route('warga.complaints.index')" :active="request()->routeIs('warga.complaints.*')">Pengaduan</x-nav-link>
                    <x-nav-link :href="route('warga.dues.index')" :active="request()->routeIs('warga.dues.*')">Iuran</x-nav-link>
                @endif
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8">
        @if (session('status'))
            <div class="mb-6 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-800 ring-1 ring-emerald-200">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200">
                {{ session('error') }}
            </div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>