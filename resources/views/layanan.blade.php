@extends('layouts.app')

@section('title', 'Formulir Pengajuan Layanan & Beasiswa — Denpasar Hotel School')
@section('meta_description', $formSettings['notice_text'] ?? 'Pengajuan online Beasiswa Prestasi, STT/Desa, Beasiswa Khusus, serta pengurusan dokumen resmi Passport, BST, SDSD, CCM, SSAT, PSCRB, dan C1/D Visa di Denpasar Hotel School.')
@section('og_image', !empty($formSettings['hero_image']) ? $formSettings['hero_image'] : '/image/hero_registration.jpg')

@section('content')

@php
$programs = [];
if (isset($categories) && $categories->count() > 0) {
    foreach ($categories as $cat) {
        $programs[$cat->category_key] = [
            'label'   => $cat->category_name,
            'options' => $cat->programs->where('is_active', 1)->map(fn($p) => [
                'title' => $p->title,
                'fee'   => $p->tuition_fee ? (float) $p->tuition_fee : 0,
            ])->values()->toArray(),
        ];
    }
} else {
    $programs = [
        'internasional' => [
            'label'   => 'Program Internasional',
            'options' => [
                ['title' => 'Program 1 Tahun + Ausbildung Jerman', 'fee' => 0],
                ['title' => 'Program 2 Tahun + 1 Semester TAFE Australia', 'fee' => 0],
                ['title' => 'TAFE Australia Pathway', 'fee' => 0],
                ['title' => 'THS Australia Pathway', 'fee' => 0],
                ['title' => 'Australia Short Course', 'fee' => 0],
                ['title' => 'Study Visit (Australia & Singapura)', 'fee' => 0],
            ]
        ],
        '2-tahun' => [
            'label'   => 'Vokasi 2 Tahun',
            'options' => [
                ['title' => 'Perhotelan (FO & HK) — 2 Tahun', 'fee' => 0],
                ['title' => 'Tata Boga (Culinary Art) — 2 Tahun', 'fee' => 0],
                ['title' => 'Tata Hidangan (FBS & Bartender) — 2 Tahun', 'fee' => 0],
            ]
        ],
        '1-tahun' => [
            'label'   => 'Vokasi 1 Tahun',
            'options' => [
                ['title' => 'Perhotelan (FO & HK) — 1 Tahun', 'fee' => 0],
                ['title' => 'Tata Boga (Culinary Art) — 1 Tahun', 'fee' => 0],
                ['title' => 'Tata Hidangan (FBS & Bartender) — 1 Tahun', 'fee' => 0],
            ]
        ],
        '1-tahun-kapal-pesiar' => [
            'label'   => '1 Tahun Kapal Pesiar',
            'options' => [
                ['title' => 'Cook (Asisten Koki) — Kapal Pesiar', 'fee' => 0],
                ['title' => 'Waiter & Bartender — Kapal Pesiar', 'fee' => 0],
                ['title' => 'Hotel Steward — Kapal Pesiar', 'fee' => 0],
            ]
        ],
        '6-bulan' => [
            'label'   => 'Short Course 6 Bulan',
            'options' => [
                ['title' => 'Perhotelan (FO & HK) — 6 Bulan', 'fee' => 0],
                ['title' => 'Tata Boga (Culinary Art) — 6 Bulan', 'fee' => 0],
                ['title' => 'Tata Hidangan (FBS & Bartender) — 6 Bulan', 'fee' => 0],
            ]
        ],
        'eksekutif' => [
            'label'   => 'Program Eksekutif (6 Bln)',
            'options' => [
                ['title' => 'FBS & Bar (Cruise Line)', 'fee' => 0],
                ['title' => 'Hotel Steward (Cruise Line)', 'fee' => 0],
                ['title' => 'Cook (Cruise Line)', 'fee' => 0],
                ['title' => 'Flair Bartending & Sommelier', 'fee' => 0],
                ['title' => 'Butler', 'fee' => 0],
                ['title' => 'SPA Therapist', 'fee' => 0],
            ]
        ],
    ];
}
@endphp

<!-- Hero Section (Exact Match to registration.blade.php) -->
<section class="relative h-[60vh] sm:h-[75vh] min-h-[430px] sm:min-h-[520px] flex items-center justify-center text-center overflow-hidden">
    <div class="absolute inset-0 bg-black/55 z-10"></div>
    <img alt="DHS Layanan Hero" class="absolute inset-0 w-full h-full object-cover" fetchpriority="high" decoding="async"
        src="{{ !empty($formSettings['hero_image']) ? $formSettings['hero_image'] : '/image/hero_registration.jpg' }}">

    <div class="relative z-20 px-4 sm:px-6 max-w-5xl mx-auto pt-24 sm:pt-36 md:pt-40 text-white" data-reveal="fade-up">
        <div class="mb-5 sm:mb-6 inline-flex flex-wrap items-center gap-1.5 sm:space-x-2 justify-center text-white/90 text-[11px] sm:text-xs font-semibold uppercase tracking-wider" style="text-shadow: 0 1px 3px rgba(0,0,0,0.8);">
            <a class="hover:text-white transition-colors" href="/"><span data-id="Beranda" data-en="Home">Beranda</span></a>
            <span class="material-icons text-sm text-white/60">chevron_right</span>
            <span class="text-white font-bold"><span data-id="Formulir Layanan" data-en="Service Form">Formulir Layanan</span></span>
        </div>
        <h1 class="text-3xl sm:text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-white mb-4 sm:mb-6 leading-[1.12]" style="text-shadow: 0 3px 12px rgba(0,0,0,0.85);">
            <span>{{ $formSettings['header_title'] ?? 'Formulir Pengajuan Beasiswa & Dokumen' }}</span>
        </h1>
        <p class="text-[11px] sm:text-xs md:text-sm uppercase tracking-[0.2em] sm:tracking-[0.25em] text-white/90 font-medium max-w-2xl mx-auto" style="text-shadow: 0 2px 6px rgba(0,0,0,0.85);">
            <span>{{ $formSettings['header_subtitle'] ?? 'Pilih Jenis Pengajuan & Daftarkan Diri Anda secara Online di DHS' }}</span>
        </p>
    </div>
</section>

<!-- Main Form Section (Exact Match to registration.blade.php) -->
<main class="pt-8 sm:pt-16 pb-16 sm:pb-24 bg-[#F7FAFC]">
    <section class="max-w-[850px] mx-auto px-4 sm:px-5 md:px-8">
        <div class="bg-white border border-black/10 rounded-2xl p-5 sm:p-8 md:p-12 shadow-md">

            <!-- Title Header -->
            <div class="text-center mb-8 sm:mb-10">
                <span class="text-[0.7rem] uppercase tracking-[0.2em] font-bold text-primary mb-2 block">
                    {{ $formSettings['badge_text'] ?? 'PENGAJUAN ONLINE DHS' }}
                </span>
                <h2 class="text-2xl md:text-3xl font-serif font-bold text-dhs-navy mb-3">
                    FORMULIR PENGAJUAN DENPASAR HOTEL SCHOOL
                </h2>
                <p class="text-sm text-muted-light max-w-xl mx-auto leading-relaxed">
                    {{ $formSettings['notice_text'] ?? 'Silakan pilih jenis pengajuan yang diinginkan dan lengkapi data di bawah ini. Tim DHS akan segera memproses pengajuan Anda.' }}
                </p>
            </div>

            <!-- Notifications -->
            @if(session('reg_success'))
            <div class="bg-green-50 border border-green-200 rounded-xl p-5 mb-8 flex gap-3 items-start">
                <span class="material-icons text-green-500 mt-0.5">check_circle</span>
                <div>
                    <p class="font-semibold text-green-800">Pengajuan Berhasil Dikirim!</p>
                    <p class="text-sm text-green-700 mt-1">{{ session('reg_success') }}</p>
                </div>
            </div>
            @endif

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-5 mb-8">
                <p class="font-semibold text-red-800 text-sm mb-1">Mohon perbaiki kesalahan berikut:</p>
                <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Form Body -->
            <form action="/layanan" method="POST" enctype="multipart/form-data" class="space-y-6" id="form-layanan">
                @csrf

                <!-- 1. PILIH JENIS PENGAJUAN (DROPDOWN DIRECT UTAMA) -->
                <div>
                    <label class="block text-sm font-semibold text-text-light mb-2">
                        <span>Pilih Jenis Pengajuan</span> <span class="text-red-500">*</span>
                    </label>
                    <input type="hidden" name="tipe_pengajuan" id="hidden-tipe-pengajuan" value="beasiswa">
                    <input type="hidden" name="jenis_pengajuan_utama" id="hidden-jenis-utama" value="">

                    <select id="reg-jenis-pengajuan-select" onchange="onJenisPengajuanSelect(this)"
                        class="w-full border border-black/15 rounded-lg px-4 py-3 text-sm font-['Inter'] font-semibold text-dhs-navy outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all bg-white cursor-pointer"
                        required>
                        <option value="" disabled {{ !old('jenis_pengajuan_utama') && !request('type') && !request('doc') && !request('beasiswa') ? 'selected' : '' }}>-- Pilih Beasiswa atau Dokumen yang Ingin Diajukan --</option>

                        <optgroup label="🎓 JALUR BEASISWA DHS">
                            @php
                                $beasiswaParam = request('beasiswa');
                                $beasiswaList = !empty($formSettings['beasiswa_options']) ? $formSettings['beasiswa_options'] : [
                                    ['name' => 'Beasiswa Prestasi', 'desc' => 'Keringanan Biaya Pendidikan s/d 50%'],
                                    ['name' => 'Beasiswa STT / Desa', 'desc' => 'Utusan Sekaa Teruna & Desa Adat Bali'],
                                    ['name' => 'Beasiswa Khusus', 'desc' => 'Keluarga Kurang Mampu']
                                ];
                            @endphp
                            @foreach($beasiswaList as $bItem)
                                @if(!isset($bItem['is_active']) || $bItem['is_active'])
                                    @php $bVal = $bItem['name']; $bFee = (float)($bItem['fee'] ?? 0); @endphp
                                    <option value="{{ $bVal }}" data-type="beasiswa" data-fee="{{ $bFee }}" {{ old('jenis_pengajuan_utama') === $bVal || (!old('jenis_pengajuan_utama') && ($beasiswaParam === $bVal || (!$beasiswaParam && !request('doc') && request('type') === 'beasiswa' && $loop->first))) ? 'selected' : '' }}>
                                        🎓 {{ $bVal }} {{ !empty($bItem['desc']) ? '(' . $bItem['desc'] . ')' : '' }}
                                    </option>
                                @endif
                            @endforeach
                        </optgroup>

                        <optgroup label="📑 LAYANAN DOKUMEN &amp; SERTIFIKASI KAPAL">
                            @php
                                $docParam = request('doc');
                                $docList = !empty($formSettings['dokumen_options']) ? $formSettings['dokumen_options'] : [
                                    ['name' => 'Passport', 'desc' => 'Paspor 48 Hal / Pelaut'],
                                    ['name' => 'BST', 'desc' => 'Basic Safety Training'],
                                    ['name' => 'SDSD', 'desc' => 'Security Duties on Ships'],
                                    ['name' => 'CCM', 'desc' => 'Crowd Control Management'],
                                    ['name' => 'SSAT', 'desc' => 'Ship Security Awareness'],
                                    ['name' => 'PSCRB', 'desc' => 'Proficiency in Survival Craft'],
                                    ['name' => 'C1/D Visa', 'desc' => 'US Seaman Visa'],
                                    ['name' => 'Surat Keterangan Alumni', 'desc' => 'Surat Keterangan Lulus'],
                                    ['name' => 'Transkrip Nilai', 'desc' => 'Transkrip Nilai Akademik'],
                                    ['name' => 'Surat Rekomendasi Kerja', 'desc' => 'Rekomendasi Kerja / Magang'],
                                    ['name' => 'Legalisir Dokumen', 'desc' => 'Legalisir Dokumen DHS'],
                                    ['name' => 'Paket Dokumen Kapal Pesiar', 'desc' => 'Paket Dokumen Kapal Pesiar Lengkap']
                                ];
                            @endphp
                            @foreach($docList as $dItem)
                                @if(!isset($dItem['is_active']) || $dItem['is_active'])
                                    @php $dVal = $dItem['name']; $dFee = (float)($dItem['fee'] ?? 0); @endphp
                                    <option value="{{ $dVal }}" data-type="dokumen" data-fee="{{ $dFee }}" {{ old('jenis_pengajuan_utama') === $dVal || (!old('jenis_pengajuan_utama') && ($docParam === $dVal || (!$docParam && request('type') === 'dokumen' && $loop->first))) ? 'selected' : '' }}>
                                        📑 {{ $dVal }} {{ !empty($dItem['desc']) ? '(' . $dItem['desc'] . ')' : '' }}
                                    </option>
                                @endif
                            @endforeach
                        </optgroup>
                    </select>
                </div>


                <!-- 2. NAMA LENGKAP -->
                <div>
                    <label class="block text-sm font-semibold text-text-light mb-2">
                        <span>Nama Lengkap</span> <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                        placeholder="Masukkan nama lengkap Anda sesuai KTP / Ijazah"
                        class="w-full border border-black/15 rounded-lg px-4 py-3 text-sm font-['Inter'] outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all"
                        required>
                </div>

                <!-- 3. HP / WA -->
                <div>
                    <label class="block text-sm font-semibold text-text-light mb-2">
                        <span>HP / WA (WhatsApp Aktif)</span> <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" name="hp_wa" value="{{ old('hp_wa') }}"
                        placeholder="08xxxxxxxxxx"
                        class="w-full border border-black/15 rounded-lg px-4 py-3 text-sm font-['Inter'] outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all"
                        required>
                </div>

                <!-- 4. EMAIL -->
                <div>
                    <label class="block text-sm font-semibold text-text-light mb-2">
                        <span>Email</span> <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        placeholder="alamat@email.com"
                        class="w-full border border-black/15 rounded-lg px-4 py-3 text-sm font-['Inter'] outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all"
                        required>
                </div>

                <!-- ================= DROPDOWN OPSI BEASISWA ================= -->
                <div id="panel-beasiswa-options" class="space-y-6">
                    <!-- Dropdown Program Studi -->
                    <div>
                        <label class="block text-sm font-semibold text-text-light mb-2">
                            <span>Program Studi Diminati</span> <span class="text-red-500">*</span>
                        </label>
                        <input type="hidden" name="kategori" id="hidden-kategori" value="{{ old('kategori', '1-tahun') }}">
                        <select name="program" id="select-program-beasiswa"
                            class="w-full border border-black/15 rounded-lg px-4 py-3 text-sm font-['Inter'] outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all bg-white cursor-pointer">
                            <option value="" disabled selected>-- Pilih Program Studi --</option>
                            @foreach($programs as $catKey => $cat)
                            <optgroup label="{{ $cat['label'] }}">
                                @foreach($cat['options'] as $progOpt)
                                <option value="{{ $progOpt['title'] }}" data-cat="{{ $catKey }}" data-fee="{{ $progOpt['fee'] }}" {{ old('program') === $progOpt['title'] ? 'selected' : '' }}>{{ $progOpt['title'] }}</option>
                                @endforeach
                            </optgroup>
                            @endforeach
                        </select>
                    </div>

                    <!-- Asal Sekolah -->
                    <div>
                        <label class="block text-sm font-semibold text-text-light mb-2">
                            <span>Asal Sekolah / Perguruan Tinggi</span>
                        </label>
                        <input type="text" name="asal_sekolah" value="{{ old('asal_sekolah') }}"
                            placeholder="Contoh: SMAN 1 Denpasar / SMKN 1 Kuta"
                            class="w-full border border-black/15 rounded-lg px-4 py-3 text-sm font-['Inter'] outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all">
                    </div>
                </div>

                <!-- ================= DROPDOWN OPSI DOKUMEN ================= -->
                <div id="panel-dokumen-options" class="space-y-6 hidden">
                    <!-- Informational Banner for Documents -->
                    <div class="p-4 sm:p-5 bg-gradient-to-r from-sky-50 to-blue-50/80 border border-sky-200/80 rounded-2xl flex flex-col sm:flex-row items-start gap-3.5 sm:gap-4 shadow-sm">
                        <div class="w-10 h-10 rounded-xl bg-primary text-white flex items-center justify-center shrink-0 shadow-md">
                            <span class="material-icons text-xl">description</span>
                        </div>
                        <div class="space-y-1 text-xs text-slate-700 min-w-0">
                            <h4 class="font-bold text-sm text-dhs-navy flex flex-wrap items-center gap-2">
                                <span>Layanan Pengurusan Dokumen Sertifikasi Resmi DHS</span>
                                <span class="text-[0.65rem] font-semibold px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full">Resmi &amp; Terdaftar</span>
                            </h4>
                            <p class="leading-relaxed text-slate-600">
                                Permintaan pengurusan paspor, BST, SDSD, CCM, SSAT, PSCRB, C1/D Visa, maupun surat keterangan alumni akan langsung diverifikasi oleh Tim Admisi DHS. 
                            </p>
                            <div class="pt-1.5 flex flex-wrap items-center gap-3 font-semibold text-primary">
                                <span class="flex items-center gap-1"><span class="material-icons text-xs text-emerald-600">check_circle</span> Waktu Proses: 1 - 14 Hari</span>
                                <span class="flex items-center gap-1"><span class="material-icons text-xs text-emerald-600">check_circle</span> Verifikasi 1x24 Jam</span>
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown Tujuan Pengurusan -->
                    <div>
                        <label class="block text-sm font-semibold text-text-light mb-2">
                            <span>Tujuan Pengurusan Dokumen</span>
                        </label>
                        <select name="tujuan" id="select-tujuan-dokumen"
                            class="w-full border border-black/15 rounded-lg px-4 py-3 text-sm font-['Inter'] outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all bg-white cursor-pointer">
                            <option value="" disabled selected>-- Pilih Tujuan Pengurusan --</option>
                            <option value="Kapal Pesiar Internasional" {{ old('tujuan') === 'Kapal Pesiar Internasional' ? 'selected' : '' }}>🚢 Bekerja di Kapal Pesiar Internasional</option>
                            <option value="Hotel Luar Negeri" {{ old('tujuan') === 'Hotel Luar Negeri' ? 'selected' : '' }}>🏨 Bekerja di Hotel Luar Negeri (Jepang / Dubai / Australia)</option>
                            <option value="Persiapan Program DHS" {{ old('tujuan') === 'Persiapan Program DHS' ? 'selected' : '' }}>🎓 Persiapan Mengikuti Program DHS</option>
                            <option value="Persyaratan Administrasi Alumni" {{ old('tujuan') === 'Persyaratan Administrasi Alumni' ? 'selected' : '' }}>📄 Persyaratan Administrasi Alumni / Kerja</option>
                            <option value="Lainnya" {{ old('tujuan') === 'Lainnya' ? 'selected' : '' }}>✨ Lainnya</option>
                        </select>
                    </div>

                    <!-- Tahun Lulus & NIM -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-text-light mb-1">Tahun Lulus (jika Alumni DHS)</label>
                            <input type="text" name="tahun_lulus" value="{{ old('tahun_lulus') }}" placeholder="Contoh: 2023"
                                class="w-full border border-black/15 rounded-lg px-4 py-3 text-sm font-['Inter'] outline-none focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-text-light mb-1">Nomor Induk Siswa / NIM (opsional)</label>
                            <input type="text" name="nomor_induk" value="{{ old('nomor_induk') }}" placeholder="Contoh: DHS-2023-014"
                                class="w-full border border-black/15 rounded-lg px-4 py-3 text-sm font-['Inter'] outline-none focus:border-primary">
                        </div>
                    </div>
                </div>

                <!-- 5. PENGUMPULAN BERKAS / FOTO VIA GOOGLE DRIVE -->
                <div class="pt-4 border-t border-black/10 space-y-4">
                    <label class="block text-sm font-semibold text-text-light mb-1">
                        <span>Pengumpulan Berkas &amp; Foto via Google Drive</span> <span class="text-red-500">*</span>
                    </label>

                    <!-- Informasi & Langkah-langkah Pengumpulan -->
                    <div class="bg-blue-50/80 border border-blue-200 rounded-xl p-4 sm:p-5 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs font-bold uppercase tracking-wider text-blue-900 flex items-center gap-1.5">
                                <span class="material-icons text-base text-blue-600 shrink-0">info</span>
                                <span>Langkah-Langkah Pengiriman Berkas Drive:</span>
                            </p>
                            <a href="https://drive.google.com" target="_blank" rel="noopener"
                               class="inline-flex items-center gap-1 px-3 py-1 bg-white border border-blue-300 rounded text-[0.7rem] font-bold text-blue-700 hover:bg-blue-100 transition-colors shrink-0">
                                <span class="material-icons text-xs">open_in_new</span>
                                Buka Drive
                            </a>
                        </div>
                        <ol class="text-xs text-blue-800 space-y-1.5 list-decimal list-inside leading-relaxed">
                            <li>Siapkan foto/scan dokumen yang diperlukan (Foto diri, KTP, KK, Ijazah, Sertifikat).</li>
                            <li>Upload file dokumen tersebut ke dalam 1 folder di <strong>Google Drive</strong> Anda.</li>
                            <li>Atur akses folder ke <strong class="text-blue-950">"Siapa saja yang memiliki link" (Anyone with the link)</strong>.</li>
                            <li>Salin link folder tersebut dan tempel di kolom di bawah ini.</li>
                        </ol>
                    </div>

                    <!-- Clean Checklist Berkas Beasiswa (Tanpa Kotak Dalam) -->
                    <div id="checklist-beasiswa-info" class="bg-slate-50 border border-slate-200/90 rounded-xl p-4 space-y-3" style="font-family: 'Inter', sans-serif !important;">
                        <div class="flex items-center gap-2 border-b border-slate-200/80 pb-2.5">
                            <span class="material-icons text-amber-600 text-sm shrink-0">assignment_turned_in</span>
                            <span class="font-bold text-xs uppercase tracking-wider text-slate-800" style="font-size: 12px !important; font-family: 'Inter', sans-serif !important;">
                                Dokumen Persyaratan Pengajuan Beasiswa
                            </span>
                        </div>

                        <div class="space-y-2.5 text-xs text-slate-700" style="font-family: 'Inter', sans-serif !important;">
                            <div class="flex flex-col sm:flex-row sm:items-start gap-1 sm:gap-2" style="font-size: 12px !important;">
                                <span class="font-bold text-slate-900 sm:shrink-0">🏆 Beasiswa Prestasi:</span>
                                <span class="text-slate-600">Pas Foto, KTP/Kartu Pelajar, Kartu Keluarga, Rapor/Ijazah, &amp; Sertifikat Prestasi.</span>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:items-start gap-1 sm:gap-2" style="font-size: 12px !important;">
                                <span class="font-bold text-slate-900 sm:shrink-0">👥 Beasiswa STT / Desa:</span>
                                <span class="text-slate-600">Pas Foto, KTP, Kartu Keluarga, Rapor/Ijazah, &amp; Rekomendasi Bendesa Adat.</span>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:items-start gap-1 sm:gap-2" style="font-size: 12px !important;">
                                <span class="font-bold text-slate-900 sm:shrink-0">🎓 Beasiswa Khusus:</span>
                                <span class="text-slate-600">Pas Foto, KTP, Kartu Keluarga, Rapor/Ijazah, &amp; Surat Keterangan Tidak Mampu.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Clean Checklist Berkas Dokumen (Tanpa Kotak Dalam) -->
                    <div id="checklist-dokumen-info" class="bg-slate-50 border border-slate-200/90 rounded-xl p-4 space-y-3 hidden" style="font-family: 'Inter', sans-serif !important;">
                        <div class="flex items-center gap-2 border-b border-slate-200/80 pb-2.5">
                            <span class="material-icons text-cyan-600 text-sm">verified</span>
                            <span class="font-bold text-xs uppercase tracking-wider text-slate-800" style="font-size: 12px !important; font-family: 'Inter', sans-serif !important;">
                                Dokumen Sertifikasi Kapal &amp; Akademik Resmi
                            </span>
                        </div>

                        <div class="flex flex-wrap gap-2 text-xs font-semibold text-slate-800" style="font-size: 12px !important; font-family: 'Inter', sans-serif !important;">
                            <span class="px-2.5 py-1 bg-white border border-slate-200 rounded-full flex items-center gap-1.5 shadow-2xs">🛃 Passport</span>
                            <span class="px-2.5 py-1 bg-white border border-slate-200 rounded-full flex items-center gap-1.5 shadow-2xs">⚓ BST</span>
                            <span class="px-2.5 py-1 bg-white border border-slate-200 rounded-full flex items-center gap-1.5 shadow-2xs">🛡️ SDSD</span>
                            <span class="px-2.5 py-1 bg-white border border-slate-200 rounded-full flex items-center gap-1.5 shadow-2xs">👥 CCM</span>
                            <span class="px-2.5 py-1 bg-white border border-slate-200 rounded-full flex items-center gap-1.5 shadow-2xs">🛡️ SSAT</span>
                            <span class="px-2.5 py-1 bg-white border border-slate-200 rounded-full flex items-center gap-1.5 shadow-2xs">⛵ PSCRB</span>
                            <span class="px-2.5 py-1 bg-white border border-slate-200 rounded-full flex items-center gap-1.5 shadow-2xs">📛 C1/D VISA</span>
                            <span class="px-2.5 py-1 bg-white border border-slate-200 rounded-full flex items-center gap-1.5 shadow-2xs">📄 Alumni / Legalisir</span>
                        </div>
                    </div>






                    <!-- Input Link Drive -->
                    <div>
                        <label class="block text-sm font-semibold text-text-light mb-2">
                            <span>Link Folder Google Drive Berkas</span> <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center gap-2 border border-black/15 rounded-lg px-4 py-3 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/10 transition-all bg-white shadow-2xs">
                            <span class="material-icons text-primary shrink-0 text-xl">link</span>
                            <input type="url" name="link_berkas" id="field-link-berkas" value="{{ old('link_berkas') }}"
                                placeholder="https://drive.google.com/drive/folders/..."
                                class="w-full text-sm font-['Inter'] outline-none bg-transparent"
                                required>
                        </div>
                        <p class="text-xs text-muted-light mt-1.5">Pastikan akses folder sudah disetel ke "Siapa saja yang memiliki link" (Anyone with the link).</p>
                    </div>
                </div>

                {{-- 6. UPLOAD BUKTI PEMBAYARAN JIKA ADA (KHUSUS BEASISWA) --}}
                <div id="payment-beasiswa-wrapper" class="hidden">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-text-light mb-1">
                                <span>Unggah Bukti Pembayaran / Transfer (jika ada)</span>
                                <span class="text-xs text-muted-light font-normal">(opsional)</span>
                            </label>
                            <p class="text-xs text-muted-light mb-2">Format: JPG, PNG, atau PDF (maks. 2MB)</p>
                            <div class="border-2 border-dashed border-black/15 rounded-lg px-4 py-4 flex items-center gap-3 hover:border-primary/40 transition-colors cursor-pointer" onclick="document.getElementById('bukti_pembayaran_layanan').click()">
                                <span class="material-icons text-muted-light shrink-0">upload_file</span>
                                <div class="flex-1 min-w-0">
                                    <input type="file" id="bukti_pembayaran_layanan" name="bukti_pembayaran" accept=".jpg,.jpeg,.png,.pdf"
                                        class="hidden" onchange="showLayananFileName(this, 'label-bukti-layanan')">
                                    <span id="label-bukti-layanan" class="block truncate text-sm text-muted-light">Choose File | No file chosen</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Notifikasi khusus dokumen: tidak ada pembayaran di sini --}}
                <div id="notif-dokumen-tanpa-bayar" class="hidden rounded-xl border border-emerald-200 bg-emerald-50/80 px-4 py-3 flex items-start gap-3 text-xs text-emerald-800">
                    <span class="material-icons text-emerald-500 text-base mt-0.5 shrink-0">info</span>
                    <span>Pengajuan dokumen <strong>tidak memerlukan pembayaran di sini</strong>. Kirim formulir dan tim administrasi DHS akan menghubungi Anda via WhatsApp untuk informasi biaya & proses selanjutnya.</span>
                </div>

                <!-- 7. CATATAN TAMBAHAN (OPSIONAL) -->
                <div>
                    <label class="block text-sm font-semibold text-text-light mb-2">
                        <span>Catatan Tambahan (opsional)</span>
                    </label>
                    <textarea name="catatan" rows="2"
                        placeholder="Tuliskan instruksi tambahan, hari, waktu, atau hal lain jika ada..."
                        class="w-full border border-black/15 rounded-lg px-4 py-3 text-sm font-['Inter'] outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all resize-none">{{ old('catatan') }}</textarea>
                </div>

                <!-- 8. INFORMASI DIPEROLEH DARI -->
                <div>
                    <label class="block text-sm font-semibold text-text-light mb-3">
                        <span>Informasi tentang Denpasar Hotel School diperoleh dari:</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach(['Keluarga', 'Teman', 'Lembaga Tempat Belajar atau Kerja', 'Media Sosial', 'Situs Denpasar Hotel School', 'Pameran Pendidikan', 'Lainnya'] as $src)
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="checkbox" name="sumber_info[]" value="{{ $src }}"
                                class="w-4 h-4 accent-primary shrink-0"
                                {{ in_array($src, old('sumber_info', [])) ? 'checked' : '' }}>
                            <span class="text-sm text-text-light group-hover:text-primary transition-colors">{{ $src }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- FORM ACTION BUTTONS (Exact match to registration.blade.php) -->
                <div class="flex flex-wrap justify-end gap-3 pt-6 border-t border-black/10">
                    <button type="reset" onclick="resetFormState()"
                        class="px-5 sm:px-6 py-2.5 bg-gray-100 hover:bg-gray-200 border border-black/10 text-text-light text-xs font-semibold rounded transition-all">
                        <span>Batal</span>
                    </button>
                    <button type="submit"
                        class="px-6 sm:px-8 py-2.5 bg-dhs-navy hover:bg-primary text-white text-xs font-bold rounded transition-all shadow-sm flex items-center gap-2">
                        <span id="btn-submit-text">Kirim Pengajuan</span>
                        <span class="material-icons text-sm">send</span>
                    </button>
                </div>
            </form>
        </div>
    </section>
</main>

<!-- HELPDESK ADMISI SECTION (Exact match to registration.blade.php) -->
@php
    $waNum = $formSettings['helpdesk_wa'] ?? ($helpdesk['helpdesk_wa'] ?? ($footerSettings['phone_denpasar'] ?? '+62 81 246 319966'));
    $waClean = preg_replace('/[^0-9]/', '', $waNum);
    if (str_starts_with($waClean, '0')) {
        $waClean = '62' . substr($waClean, 1);
    }
    $emailAddr = $formSettings['helpdesk_email'] ?? ($helpdesk['helpdesk_email'] ?? ($footerSettings['email_denpasar'] ?? 'dhsvokasi@gmail.com'));
    $serviceHours = $formSettings['helpdesk_hours'] ?? ($helpdesk['helpdesk_hours'] ?? 'Senin – Sabtu: 08:00 – 17:00 WITA');
@endphp
<section class="bg-dhs-lightblue py-12 sm:py-16 px-4 sm:px-6 md:px-16">
    <div class="max-w-[850px] mx-auto">
        <div class="bg-white border border-black/10 rounded-2xl p-6 sm:p-8 md:p-10 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center gap-6 sm:gap-8">
                <div class="flex-1">
                    <span class="text-[0.7rem] uppercase tracking-[0.2em] font-bold text-primary mb-2 block">BUTUH BANTUAN?</span>
                    <h3 class="text-2xl md:text-3xl font-serif font-bold text-dhs-navy mb-2 leading-tight">Hubungi Tim Admisi</h3>
                    <p class="text-sm text-muted-light">Tim helpdesk kami siap menjawab pertanyaan Anda seputar pengajuan beasiswa dan dokumen.</p>
                </div>
                <div class="flex flex-col gap-3 sm:gap-4 md:min-w-[260px]">
                    <a href="https://wa.me/{{ $waClean }}" target="_blank"
                        class="flex items-center gap-4 p-4 border border-black/10 rounded-xl hover:border-primary/40 hover:shadow-md transition-all group">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                            <span class="material-icons text-green-600 text-xl">chat</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[0.65rem] uppercase tracking-widest text-muted-light font-semibold">WhatsApp</p>
                            <p class="text-sm font-bold text-dhs-navy group-hover:text-primary transition-colors break-words">{{ $waNum }}</p>
                        </div>
                    </a>
                    <a href="mailto:{{ $emailAddr }}"
                        class="flex items-center gap-4 p-4 border border-black/10 rounded-xl hover:border-primary/40 hover:shadow-md transition-all group">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <span class="material-icons text-blue-600 text-xl">email</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[0.65rem] uppercase tracking-widest text-muted-light font-semibold">Email</p>
                            <p class="text-sm font-bold text-dhs-navy group-hover:text-primary transition-colors break-all">{{ $emailAddr }}</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function showLayananFileName(input, labelId) {
    const label = document.getElementById(labelId);
    if (input.files && input.files[0]) {
        const file = input.files[0];
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file melebihi batas 2MB.');
            input.value = '';
            label.textContent = 'Choose File | No file chosen';
        } else {
            label.textContent = '✓ ' + file.name;
            label.style.color = '#1A365D';
        }
    }
}

function syncLayananFee(fromInit = false) {
    if (!window.DHSFrontPay) return;
    const jenisSelect = document.getElementById('reg-jenis-pengajuan-select');
    const progSelect = document.getElementById('select-program-beasiswa');
    if (!jenisSelect) return;

    const selectedJenis = jenisSelect.options[jenisSelect.selectedIndex];
    const type = selectedJenis && selectedJenis.dataset ? (selectedJenis.dataset.type || 'beasiswa') : 'beasiswa';
    const jenisFee = selectedJenis && selectedJenis.dataset ? parseFloat(selectedJenis.dataset.fee || '0') : 0;

    if (type === 'dokumen') {
        window.DHSFrontPay.setOfficialFee('layanan', jenisFee, true, fromInit);
    } else {
        const progOpt = progSelect && progSelect.selectedIndex >= 0 ? progSelect.options[progSelect.selectedIndex] : null;
        const progFee = progOpt && progOpt.dataset ? parseFloat(progOpt.dataset.fee || '0') : 0;
        const resolvedFee = jenisFee > 0 ? jenisFee : progFee;
        // Untuk beasiswa, tarif acuan boleh disesuaikan bila mendapat potongan
        window.DHSFrontPay.setOfficialFee('layanan', resolvedFee, false, fromInit);
    }
}

function onJenisPengajuanSelect(selectEl) {
    const selectedOpt = selectEl.options[selectEl.selectedIndex];
    const type = selectedOpt.dataset.type || 'beasiswa';
    const value = selectedOpt.value;

    document.getElementById('hidden-tipe-pengajuan').value = type;
    document.getElementById('hidden-jenis-utama').value = value;

    const isBeasiswa = (type === 'beasiswa');

    document.getElementById('panel-beasiswa-options').classList.toggle('hidden', !isBeasiswa);
    document.getElementById('panel-dokumen-options').classList.toggle('hidden', isBeasiswa);

    document.getElementById('checklist-beasiswa-info').classList.toggle('hidden', !isBeasiswa);
    document.getElementById('checklist-dokumen-info').classList.toggle('hidden', isBeasiswa);

    // Tampilkan payment hanya untuk beasiswa; dokumen tidak ada pembayaran
    const payWrapper = document.getElementById('payment-beasiswa-wrapper');
    const notifDokumen = document.getElementById('notif-dokumen-tanpa-bayar');
    if (payWrapper) payWrapper.classList.toggle('hidden', !isBeasiswa);
    if (notifDokumen) notifDokumen.classList.toggle('hidden', isBeasiswa);

    const submitText = document.getElementById('btn-submit-text');
    if (submitText) {
        submitText.textContent = isBeasiswa ? `Kirim Pengajuan ${value}` : `Kirim Pengurusan ${value}`;
    }

    // Toggle required fields
    const progSelectEl = document.getElementById('select-program-beasiswa');
    if (progSelectEl) {
        progSelectEl.required = isBeasiswa;
    }

    syncLayananFee(false);
}

function resetFormState() {
    const lbl = document.getElementById('label-bukti-layanan');
    if (lbl) lbl.textContent = 'Choose File | No file chosen';
    if (window.DHSFrontPay) {
        window.DHSFrontPay.reset('layanan');
    }
    setTimeout(() => {
        const select = document.getElementById('reg-jenis-pengajuan-select');
        if (select && select.value) onJenisPengajuanSelect(select);
    }, 100);
}

document.addEventListener('DOMContentLoaded', function() {
    if (window.DHSFrontPay) {
        window.DHSFrontPay.init('layanan', 'form-layanan');
    }

    // Sync hidden category & fee when program selection changes
    const progSelect = document.getElementById('select-program-beasiswa');
    if (progSelect) {
        progSelect.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            const cat = (opt && opt.dataset ? opt.dataset.cat : '') || '1-tahun';
            const hidden = document.getElementById('hidden-kategori');
            if (hidden) hidden.value = cat;
            syncLayananFee(false);
        });
    }

    // Init on load if pre-selected
    const initialSelect = document.getElementById('reg-jenis-pengajuan-select');
    if (initialSelect && initialSelect.value) {
        onJenisPengajuanSelect(initialSelect);
        syncLayananFee(true);
    }
});
</script>

@endsection

