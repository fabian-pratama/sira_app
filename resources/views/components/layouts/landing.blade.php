<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'SIRA - Sistem Informasi & Pelaporan RT/RW' }}</title>
    <meta name="description" content="SIRA mendigitalkan administrasi RT/RW: surat pengantar otomatis dengan PDF, pengaduan warga berfoto, iuran bulanan, dan dashboard statistik.">
    <meta property="og:title" content="SIRA - Sistem Informasi & Pelaporan RT/RW">
    <meta property="og:description" content="Administrasi RT/RW yang rapi, cepat, dan transparan.">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <noscript><style>.reveal{opacity:1!important;transform:none!important}</style></noscript>
</head>
<body class="bg-stone-50 font-sans text-stone-800 antialiased">
    {{-- ============ NAVBAR ============ --}}
    <header class="sticky top-0 z-50 border-b border-white/10 bg-emerald-950/85 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="#top" class="flex items-center gap-2.5">
                <span class="flex size-9 items-center justify-center rounded-xl bg-amber-400 text-lg font-extrabold text-emerald-950">S</span>
                <span class="text-lg font-extrabold tracking-tight text-white">SIRA</span>
            </a>

            <nav class="hidden items-center gap-7 text-sm font-medium text-emerald-100/80 lg:flex">
                <a href="#solusi" class="transition hover:text-white">Solusi</a>
                <a href="#fitur" class="transition hover:text-white">Fitur</a>
                <a href="#alur" class="transition hover:text-white">Cara Kerja</a>
                <a href="#peran" class="transition hover:text-white">Peran</a>
                <a href="#keamanan" class="transition hover:text-white">Keamanan</a>
                <a href="#roadmap" class="transition hover:text-white">Roadmap</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-amber-400 px-4 py-2 text-sm font-bold text-emerald-950 transition hover:bg-amber-300">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg bg-amber-400 px-4 py-2 text-sm font-bold text-emerald-950 transition hover:bg-amber-300">
                        Masuk
                    </a>
                @endauth
                <button id="menu-btn" type="button" class="rounded-lg p-2 text-white hover:bg-white/10 lg:hidden" aria-label="Buka menu" aria-expanded="false">
                    <x-landing.icon name="menu" class="size-6" />
                </button>
            </div>
        </div>

        {{-- Menu mobile --}}
        <div id="mobile-menu" class="hidden border-t border-white/10 bg-emerald-950 lg:hidden">
            <nav class="mx-auto flex max-w-7xl flex-col px-4 py-3 text-sm font-medium text-emerald-100">
                @foreach (['solusi' => 'Solusi', 'fitur' => 'Fitur', 'alur' => 'Cara Kerja', 'peran' => 'Peran', 'keamanan' => 'Keamanan', 'roadmap' => 'Roadmap'] as $id => $label)
                    <a href="#{{ $id }}" class="mobile-link rounded-lg px-3 py-2.5 hover:bg-white/10">{{ $label }}</a>
                @endforeach
            </nav>
        </div>
    </header>

    <main id="top">
        {{ $slot }}
    </main>

    {{-- ============ FOOTER ============ --}}
    @php($rt = config('sira.rt', []))
    <footer class="bg-emerald-950 text-emerald-100/80">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-3">
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="flex size-9 items-center justify-center rounded-xl bg-amber-400 text-lg font-extrabold text-emerald-950">S</span>
                        <span class="text-lg font-extrabold text-white">SIRA</span>
                    </div>
                    <p class="mt-4 max-w-xs text-sm leading-relaxed">
                        Sistem Informasi & Pelaporan RT/RW. Satu sistem terpusat untuk surat, pengaduan, dan iuran warga.
                    </p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-white">Wilayah Layanan</h3>
                    <p class="mt-4 text-sm leading-relaxed">
                        RT {{ data_get($rt, 'rt', '01') }} / RW {{ data_get($rt, 'rw', '05') }}<br>
                        @if (data_get($rt, 'kelurahan')) Kel. {{ data_get($rt, 'kelurahan') }}, @endif
                        @if (data_get($rt, 'kecamatan')) Kec. {{ data_get($rt, 'kecamatan') }}<br> @endif
                        {{ data_get($rt, 'city', 'Surakarta') }}
                    </p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-white">Akses Cepat</h3>
                    <ul class="mt-4 space-y-2 text-sm">
                        <li><a href="{{ route('login') }}" class="hover:text-white">Masuk</a></li>
                        <li><a href="{{ url('/aktivasi') }}" class="hover:text-white">Aktivasi Akun Warga</a></li>
                        <li><a href="#fitur" class="hover:text-white">Fitur</a></li>
                        <li><a href="#alur" class="hover:text-white">Cara Kerja</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-10 border-t border-white/10 pt-6 text-xs text-emerald-100/60">
                &copy; {{ now()->year }} SIRA &middot; Proyek PKL &middot; Dibangun dengan Laravel {{ app()->version() ? '' : '' }}dan Tailwind CSS.
            </div>
        </div>
    </footer>

    <script>
        // Menu mobile
        const btn = document.getElementById('menu-btn');
        const menu = document.getElementById('mobile-menu');
        btn?.addEventListener('click', () => {
            const open = menu.classList.toggle('hidden') === false;
            btn.setAttribute('aria-expanded', open);
        });
        document.querySelectorAll('.mobile-link').forEach(a =>
            a.addEventListener('click', () => menu.classList.add('hidden')));

        // Animasi muncul saat di-scroll
        const items = document.querySelectorAll('.reveal');
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                entries.forEach(e => {
                    if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
                });
            }, { threshold: 0.12 });
            items.forEach(el => io.observe(el));
        } else {
            items.forEach(el => el.classList.add('is-visible'));
        }
    </script>
</body>
</html>