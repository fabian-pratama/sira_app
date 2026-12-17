<x-layouts.landing>

    {{-- ===================== HERO ===================== --}}
    <section class="relative overflow-hidden bg-linear-to-br from-emerald-950 via-emerald-900 to-emerald-800">
        <div class="bg-dots absolute inset-0"></div>
        <div class="absolute -top-24 -left-24 size-96 rounded-full bg-amber-400/20 blur-3xl"></div>
        <div class="absolute -right-24 bottom-0 size-96 rounded-full bg-emerald-400/20 blur-3xl"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-4 py-16 sm:px-6 sm:py-24 lg:grid-cols-2 lg:px-8 lg:py-28">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 rounded-full border border-amber-300/30 bg-amber-300/10 px-3.5 py-1.5 text-xs font-semibold text-amber-200">
                    <span class="size-1.5 rounded-full bg-amber-300"></span>
                    Sistem Informasi & Pelaporan RT/RW
                </span>

                <h1 class="mt-6 text-4xl font-extrabold leading-[1.1] tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Administrasi RT/RW yang
                    <span class="text-amber-300">rapi, cepat,</span>
                    dan transparan.
                </h1>

                <p class="mt-6 max-w-xl text-lg leading-relaxed text-emerald-100/85">
                    SIRA menggantikan pencatatan manual dan laporan lewat pesan instan dengan satu sistem terpusat:
                    surat pengantar otomatis, pengaduan berfoto, iuran bulanan, dan dashboard statistik.
                </p>

                <div class="mt-9 flex flex-wrap items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-amber-400 px-6 py-3.5 font-bold text-emerald-950 shadow-lg shadow-amber-400/20 transition hover:bg-amber-300">
                            Buka Dashboard
                            <x-landing.icon name="arrow" class="size-5" />
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl bg-amber-400 px-6 py-3.5 font-bold text-emerald-950 shadow-lg shadow-amber-400/20 transition hover:bg-amber-300">
                            Masuk ke SIRA
                            <x-landing.icon name="arrow" class="size-5" />
                        </a>
                        <a href="{{ url('/aktivasi') }}" class="rounded-xl border border-white/25 px-6 py-3.5 font-semibold text-white transition hover:bg-white/10">
                            Aktivasi Akun Warga
                        </a>
                    @endauth
                </div>

                <p class="mt-6 text-sm text-emerald-100/60">
                    Pendaftaran tidak dibuka untuk umum. Akun warga diaktifkan dari data yang dicatat oleh pengurus RT.
                </p>
            </div>

            {{-- Mockup dashboard (HTML/CSS murni) --}}
            <div class="reveal relative mx-auto w-full max-w-xl lg:max-w-none">
                <div class="overflow-hidden rounded-2xl bg-white shadow-2xl shadow-black/40 ring-1 ring-white/20">
                    <div class="flex items-center gap-1.5 border-b border-stone-200 bg-stone-100 px-4 py-3">
                        <span class="size-2.5 rounded-full bg-red-400"></span>
                        <span class="size-2.5 rounded-full bg-amber-400"></span>
                        <span class="size-2.5 rounded-full bg-emerald-400"></span>
                        <span class="ml-3 text-xs font-medium text-stone-500">Dashboard Admin &middot; contoh tampilan</span>
                    </div>

                    <div class="p-5">
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                            @foreach ([['Total Warga', '128', 'text-emerald-700'], ['Surat Menunggu', '4', 'text-amber-600'], ['Pengaduan', '3', 'text-rose-600'], ['Iuran Lunas', '86%', 'text-emerald-700']] as [$label, $value, $color])
                                <div class="rounded-xl border border-stone-200 bg-stone-50 p-3">
                                    <p class="text-[11px] font-medium text-stone-500">{{ $label }}</p>
                                    <p class="mt-1 text-xl font-extrabold {{ $color }}">{{ $value }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4 rounded-xl border border-stone-200 p-4">
                            <p class="text-xs font-semibold text-stone-700">Iuran 6 periode terakhir</p>
                            <div class="mt-3 flex h-28 items-end justify-between gap-3">
                                @foreach ([['Jul', 'h-[55%]'], ['Agu', 'h-[70%]'], ['Sep', 'h-[62%]'], ['Okt', 'h-[85%]'], ['Nov', 'h-[78%]'], ['Des', 'h-[92%]']] as [$m, $h])
                                    <div class="flex h-full flex-1 flex-col items-center justify-end gap-1.5">
                                        <div class="w-full rounded-t-md bg-linear-to-t from-emerald-700 to-emerald-400 {{ $h }}"></div>
                                        <span class="text-[10px] text-stone-500">{{ $m }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-4 space-y-2">
                            <div class="flex items-center justify-between rounded-lg bg-stone-50 px-3 py-2 text-xs">
                                <span class="font-medium text-stone-700">Surat Pengantar KTP</span>
                                <span class="rounded-full bg-amber-100 px-2 py-0.5 font-semibold text-amber-700">Menunggu</span>
                            </div>
                            <div class="flex items-center justify-between rounded-lg bg-stone-50 px-3 py-2 text-xs">
                                <span class="font-medium text-stone-700">Lampu jalan mati</span>
                                <span class="rounded-full bg-sky-100 px-2 py-0.5 font-semibold text-sky-700">Diproses</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Chip melayang --}}
                <div class="absolute -bottom-5 -left-3 hidden items-center gap-3 rounded-xl bg-white px-4 py-3 shadow-xl ring-1 ring-stone-200 sm:flex">
                    <span class="flex size-9 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                        <x-landing.icon name="check" class="size-5" />
                    </span>
                    <div>
                        <p class="text-xs font-bold text-stone-800">Surat disetujui</p>
                        <p class="text-[11px] text-stone-500">001/RT.01/RW.05/XII/2026</p>
                    </div>
                </div>
                <div class="absolute -top-4 -right-2 hidden items-center gap-3 rounded-xl bg-white px-4 py-3 shadow-xl ring-1 ring-stone-200 sm:flex">
                    <span class="flex size-9 items-center justify-center rounded-full bg-amber-100 text-amber-700">
                        <x-landing.icon name="phone" class="size-5" />
                    </span>
                    <div>
                        <p class="text-xs font-bold text-stone-800">OTP WhatsApp terkirim</p>
                        <p class="text-[11px] text-stone-500">Berlaku 5 menit</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== STRIP ANGKA ===================== --}}
    <section class="border-b border-stone-200 bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-2 gap-6 px-4 py-10 sm:px-6 md:grid-cols-4 lg:px-8">
            @foreach ([['5', 'Jenis surat pengantar'], ['3', 'Modul inti: surat, pengaduan, iuran'], ['6', 'Digit OTP via WhatsApp'], ['2', 'Peran: Admin RT & Warga']] as [$n, $label])
                <div class="reveal text-center">
                    <p class="text-4xl font-extrabold text-emerald-700">{{ $n }}</p>
                    <p class="mt-1 text-sm text-stone-600">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ===================== MASALAH vs SOLUSI ===================== --}}
    <section id="solusi" class="scroll-mt-16 py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-landing.section-title
                eyebrow="Mengapa SIRA"
                title="Dari catatan berserakan menjadi satu sistem"
                subtitle="Administrasi RT/RW sering bertumpu pada buku catatan dan grup pesan instan. Akibatnya data sulit dicari, laporan terselip, dan rekap kas memakan waktu." />

            <div class="mt-14 grid gap-6 lg:grid-cols-2">
                <div class="reveal rounded-2xl border border-rose-200 bg-rose-50/60 p-8">
                    <h3 class="text-lg font-bold text-rose-800">Cara lama</h3>
                    <ul class="mt-5 space-y-3.5 text-stone-700">
                        @foreach (['Warga harus datang langsung dan antre untuk meminta surat pengantar.', 'Pengaduan dikirim lewat chat, mudah tenggelam dan tidak ada status tindak lanjut.', 'Iuran dicatat di buku, rekap bulanan dikerjakan manual dan rawan salah hitung.', 'Data warga tercecer, nomor surat dibuat dan diketik satu per satu.'] as $item)
                            <li class="flex gap-3">
                                <x-landing.icon name="x" class="mt-0.5 size-5 shrink-0 text-rose-500" />
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="reveal rounded-2xl border border-emerald-200 bg-emerald-50/70 p-8">
                    <h3 class="text-lg font-bold text-emerald-800">Dengan SIRA</h3>
                    <ul class="mt-5 space-y-3.5 text-stone-700">
                        @foreach (['Surat diajukan dari rumah, disetujui admin, nomor surat dan PDF resmi tercipta otomatis.', 'Pengaduan berfoto dengan status jelas: Dilaporkan, Diproses, Selesai.', 'Tagihan massal sekali klik, pembayaran dicatat, rekap kas dan tunggakan dihitung otomatis.', 'Data warga terpusat, bisa di-import dari Excel/CSV, dengan status akun yang jelas.'] as $item)
                            <li class="flex gap-3">
                                <x-landing.icon name="check" class="mt-0.5 size-5 shrink-0 text-emerald-600" />
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== FITUR ===================== --}}
    <section id="fitur" class="scroll-mt-16 bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-landing.section-title
                eyebrow="Fitur"
                title="Semua kebutuhan RT/RW dalam satu aplikasi"
                subtitle="Setiap modul dirancang agar mudah dipakai pengurus maupun warga, termasuk dari ponsel." />

            @php
                $features = [
                    ['users', 'Data Warga Terpusat', 'Admin menambah, mengubah, dan menonaktifkan warga. Impor massal dari CSV/XLSX dengan laporan per baris, dan nomor WhatsApp dinormalisasi otomatis ke format 628xxx.', ['Impor hingga 500 baris', 'Template Excel siap pakai', 'Status: Aktif, Belum Diklaim, Nonaktif']],
                    ['document', 'Surat Pengantar + PDF', 'Warga memilih jenis surat (KTP, KK, SKCK, Kelahiran, Domisili) dan mengisi keperluan. Admin menyetujui atau menolak dengan alasan, lalu PDF resmi dapat dicetak.', ['Nomor surat otomatis per tahun', 'PDF dengan kop dan tanda tangan', 'Maksimal 3 pengajuan menunggu']],
                    ['chat', 'Pengaduan Warga + Foto', 'Warga melaporkan masalah lingkungan lengkap dengan foto. Admin mengubah status dan warga memantau lewat stepper tahapan.', ['Foto wajib, maksimal 5 MB', 'Pratinjau foto sebelum kirim', 'Maksimal 5 laporan per 24 jam']],
                    ['wallet', 'Iuran Bulanan', 'Tagihan dibuat massal untuk seluruh warga dalam sekali klik tanpa data ganda. Admin mencatat pembayaran, warga melihat tagihan dan riwayatnya.', ['Tagihan massal idempoten', 'Tandai lunas & batalkan', 'Rekap per periode dan persentase']],
                    ['chart', 'Dashboard Statistik', 'Admin melihat ringkasan warga, surat menunggu, pengaduan, dan kas dalam grafik 6 periode. Warga punya dashboard pribadi dengan tombol cepat.', ['Lencana notifikasi di menu', 'Total pemasukan dan tunggakan', 'Aktivitas terbaru']],
                    ['phone', 'Aktivasi via WhatsApp', 'Warga mengklaim akun dengan NIK, nomor WhatsApp, dan kode OTP. Tidak ada pendaftaran publik sehingga bebas akun palsu dan spam.', ['OTP 6 digit, berlaku 5 menit', 'Konfirmasi data sebelum aktif', 'Reset aktivasi oleh admin']],
                ];
            @endphp

            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($features as [$icon, $title, $desc, $points])
                    <article class="reveal group rounded-2xl border border-stone-200 bg-stone-50 p-7 transition hover:-translate-y-1 hover:border-emerald-300 hover:bg-white hover:shadow-xl hover:shadow-emerald-900/5">
                        <span class="flex size-12 items-center justify-center rounded-xl bg-emerald-700 text-white transition group-hover:bg-amber-400 group-hover:text-emerald-950">
                            <x-landing.icon :name="$icon" class="size-6" />
                        </span>
                        <h3 class="mt-5 text-lg font-bold text-stone-900">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-stone-600">{{ $desc }}</p>
                        <ul class="mt-4 space-y-1.5 text-sm text-stone-700">
                            @foreach ($points as $p)
                                <li class="flex items-center gap-2">
                                    <x-landing.icon name="check" class="size-4 shrink-0 text-emerald-600" />
                                    {{ $p }}
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== ALUR AKTIVASI ===================== --}}
    <section id="alur" class="scroll-mt-16 bg-emerald-950 py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-landing.section-title
                dark
                eyebrow="Cara Kerja"
                title="Dari pendataan hingga akun aktif dalam 6 langkah"
                subtitle="Alur anti-spam: hanya warga yang sudah didata pengurus RT yang bisa mengaktifkan akun." />

            @php
                $steps = [
                    ['Admin mendata warga', 'Pengurus RT menginput atau mengimpor NIK, nama, nomor WhatsApp, dan alamat. Password dikosongkan.'],
                    ['Warga membuka /aktivasi', 'Warga mengisi NIK dan nomor WhatsApp. Sistem mencocokkan dengan data admin tanpa membocorkan data lain.'],
                    ['OTP dikirim ke WhatsApp', 'Kode 6 digit dikirim ke nomor terdaftar, disimpan dalam bentuk hash, dan berlaku singkat.'],
                    ['Konfirmasi data diri', 'Warga memastikan nama, NIK tersamar, alamat, dan nomor. Jika bukan datanya, proses dibatalkan.'],
                    ['Buat password', 'Minimal 8 karakter berisi huruf dan angka. Setelah itu warga otomatis masuk ke dashboard.'],
                    ['Login berikutnya', 'Masuk dengan NIK atau email dan password. Pengajuan surat, pengaduan, dan iuran siap dipakai.'],
                ];
            @endphp

            <ol class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($steps as $i => [$title, $desc])
                    <li class="reveal relative rounded-2xl border border-white/10 bg-white/5 p-7 backdrop-blur">
                        <span class="flex size-10 items-center justify-center rounded-full bg-amber-400 text-lg font-extrabold text-emerald-950">{{ $i + 1 }}</span>
                        <h3 class="mt-4 text-lg font-bold text-white">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-emerald-100/75">{{ $desc }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ===================== PERAN ===================== --}}
    <section id="peran" class="scroll-mt-16 py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-landing.section-title
                eyebrow="Peran Pengguna"
                title="Satu sistem, dua peran dengan akses berbeda"
                subtitle="Hak akses dipisahkan tegas oleh role middleware dan policy." />

            <div class="mt-14 grid gap-6 lg:grid-cols-2">
                <div class="reveal rounded-2xl bg-white p-8 shadow-sm ring-1 ring-stone-200">
                    <div class="flex items-center gap-3">
                        <span class="flex size-11 items-center justify-center rounded-xl bg-emerald-700 text-white"><x-landing.icon name="shield" class="size-6" /></span>
                        <div>
                            <h3 class="text-xl font-bold text-stone-900">Admin (Pengurus RT)</h3>
                            <p class="text-sm text-stone-500">Login dengan NIK/email dan password</p>
                        </div>
                    </div>
                    <ul class="mt-6 space-y-3 text-stone-700">
                        @foreach (['Mengelola data warga: tambah, ubah, impor, nonaktifkan, reset aktivasi', 'Menyetujui atau menolak surat pengantar dan mencetak PDF', 'Mengubah status pengaduan: Pending, Proses, Selesai', 'Membuat tagihan bulanan dan mencatat pembayaran iuran', 'Memantau dashboard statistik dan rekap kas'] as $i)
                            <li class="flex gap-3"><x-landing.icon name="check" class="mt-0.5 size-5 shrink-0 text-emerald-600" />{{ $i }}</li>
                        @endforeach
                    </ul>
                </div>

                <div class="reveal rounded-2xl bg-white p-8 shadow-sm ring-1 ring-stone-200">
                    <div class="flex items-center gap-3">
                        <span class="flex size-11 items-center justify-center rounded-xl bg-amber-400 text-emerald-950"><x-landing.icon name="users" class="size-6" /></span>
                        <div>
                            <h3 class="text-xl font-bold text-stone-900">Warga</h3>
                            <p class="text-sm text-stone-500">Klaim akun via NIK, WhatsApp, dan OTP</p>
                        </div>
                    </div>
                    <ul class="mt-6 space-y-3 text-stone-700">
                        @foreach (['Dashboard pribadi: iuran, tunggakan, surat, dan pengaduan aktif', 'Mengajukan surat pengantar dan mengunduh PDF setelah disetujui', 'Mengirim pengaduan lengkap dengan foto dan memantau statusnya', 'Melihat tagihan bulan ini, total belum dibayar, dan riwayat iuran', 'Hanya dapat mengakses datanya sendiri'] as $i)
                            <li class="flex gap-3"><x-landing.icon name="check" class="mt-0.5 size-5 shrink-0 text-emerald-600" />{{ $i }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== KEAMANAN ===================== --}}
    <section id="keamanan" class="scroll-mt-16 bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-landing.section-title
                eyebrow="Keamanan"
                title="Data warga dijaga sejak dari pendaftaran"
                subtitle="Keamanan diterapkan di setiap lapisan, bukan sekadar tambahan di akhir." />

            @php
                $security = [
                    ['lock', 'OTP ter-hash & berbatas', 'Kode disimpan sebagai hash, punya masa berlaku, batas 5 salah input, jeda kirim ulang, dan maksimal 5 OTP per jam.'],
                    ['shield', 'Anti-enumerasi NIK', 'Pesan gagal klaim dibuat generik, jadi pihak luar tidak bisa menebak NIK mana yang terdaftar. NIK ditampilkan tersamar.'],
                    ['users', 'Role & Policy', 'Role middleware memisahkan admin dan warga. Policy memastikan warga hanya membuka surat dan foto miliknya.'],
                    ['document', 'Foto pengaduan privat', 'File disimpan di disk privat dengan nama acak dan hanya dilayani lewat route berotorisasi (pemilik atau admin).'],
                    ['check', 'Validasi menyeluruh', 'Form Request memvalidasi isi file unggahan, format NIK, dan aturan bisnis. Data diambil lewat validated(), bukan all().'],
                    ['phone', 'Rate limiting', 'Pembatasan percobaan login, klaim akun per NIK dan IP, serta throttle pada rute aktivasi.'],
                ];
            @endphp

            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($security as [$icon, $title, $desc])
                    <div class="reveal flex gap-4 rounded-2xl border border-stone-200 p-6">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                            <x-landing.icon :name="$icon" class="size-6" />
                        </span>
                        <div>
                            <h3 class="font-bold text-stone-900">{{ $title }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-stone-600">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== TEKNOLOGI ===================== --}}
    <section class="py-16">
        <div class="mx-auto max-w-5xl px-4 text-center sm:px-6 lg:px-8">
            <p class="reveal text-sm font-semibold uppercase tracking-widest text-emerald-700">Dibangun dengan</p>
            <div class="reveal mt-6 flex flex-wrap justify-center gap-3">
                @foreach (['Laravel 13', 'PHP 8.3', 'MySQL', 'Tailwind CSS v4', 'Vite', 'Blade Components', 'DomPDF', 'Laravel Excel', 'WhatsApp Gateway (Fonnte)'] as $tech)
                    <span class="rounded-full border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700">{{ $tech }}</span>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== ROADMAP ===================== --}}
    <section id="roadmap" class="scroll-mt-16 bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-landing.section-title
                eyebrow="Roadmap"
                title="Terus berkembang bersama kebutuhan warga"
                subtitle="Fitur inti sudah berjalan. Berikut rencana pengembangan berikutnya." />

            <div class="mt-14 grid gap-6 lg:grid-cols-3">
                <div class="reveal rounded-2xl border border-emerald-200 bg-emerald-50 p-7">
                    <span class="rounded-full bg-emerald-700 px-3 py-1 text-xs font-bold text-white">Sudah tersedia</span>
                    <ul class="mt-5 space-y-2.5 text-sm text-stone-700">
                        @foreach (['Aktivasi akun via OTP WhatsApp', 'Manajemen & impor data warga', 'Surat pengantar + PDF', 'Pengaduan + foto privat', 'Iuran bulanan & rekap kas', 'Dashboard admin dan warga'] as $i)
                            <li class="flex gap-2"><x-landing.icon name="check" class="mt-0.5 size-4 shrink-0 text-emerald-600" />{{ $i }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="reveal rounded-2xl border border-amber-200 bg-amber-50 p-7">
                    <span class="rounded-full bg-amber-400 px-3 py-1 text-xs font-bold text-emerald-950">Berikutnya</span>
                    <ul class="mt-5 space-y-2.5 text-sm text-stone-700">
                        @foreach (['Lupa kata sandi mandiri via OTP', 'Unggah bukti transfer iuran', 'Ekspor rekap kas & pengaduan (PDF/Excel)', 'Pengajuan ulang surat yang ditolak', 'Tagihan bulanan otomatis (scheduler)', 'Catatan tanggapan admin pada pengaduan'] as $i)
                            <li class="flex gap-2"><span class="mt-2 size-1.5 shrink-0 rounded-full bg-amber-500"></span>{{ $i }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="reveal rounded-2xl border border-stone-200 bg-stone-50 p-7">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-stone-800 px-3 py-1 text-xs font-bold text-white">
                        <x-landing.icon name="sparkles" class="size-3.5" /> Rencana AI
                    </span>
                    <p class="mt-5 text-sm leading-relaxed text-stone-700">
                        Asisten AI asinkron untuk mengklasifikasikan kategori pengaduan (kebersihan, infrastruktur, keamanan)
                        dan menandai urgensi, misalnya kabel putus atau pohon tumbang, agar pengurus bisa memprioritaskan tindak lanjut.
                    </p>
                    <p class="mt-4 text-sm text-stone-500">Struktur kode sudah siap: cukup menambahkan job setelah pengaduan dibuat.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== CTA ===================== --}}
    <section class="px-4 py-20 sm:px-6 lg:px-8">
        <div class="reveal relative mx-auto max-w-5xl overflow-hidden rounded-3xl bg-linear-to-br from-emerald-800 to-emerald-950 px-6 py-14 text-center shadow-2xl sm:px-12">
            <div class="bg-dots absolute inset-0"></div>
            <div class="absolute -top-16 -right-16 size-64 rounded-full bg-amber-400/25 blur-3xl"></div>
            <div class="relative">
                <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">Siap merapikan administrasi lingkungan Anda?</h2>
                <p class="mx-auto mt-4 max-w-xl text-emerald-100/80">
                    Pengurus RT dapat langsung masuk. Warga yang sudah didata cukup mengaktifkan akun dengan NIK dan nomor WhatsApp.
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-xl bg-amber-400 px-7 py-3.5 font-bold text-emerald-950 transition hover:bg-amber-300">Buka Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-xl bg-amber-400 px-7 py-3.5 font-bold text-emerald-950 transition hover:bg-amber-300">Masuk</a>
                        <a href="{{ url('/aktivasi') }}" class="rounded-xl border border-white/30 px-7 py-3.5 font-semibold text-white transition hover:bg-white/10">Aktivasi Akun Warga</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

</x-layouts.landing>