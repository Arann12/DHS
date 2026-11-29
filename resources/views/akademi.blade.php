@extends('layouts.app')

@section('title', 'Program Akademi — Denpasar Hotel School')
@section('meta_description', 'Katalog lengkap Program Vokasi 1 & 2 Tahun, Kapal Pesiar, Ausbildung Jerman, TAFE Australia, Short Course 6 Bulan, Beasiswa, dan Sertifikasi Maritim di Denpasar Hotel School.')
@section('og_image', $academyHero['bgImage'] ?? '/image/hero_registration.jpg')

@section('content')
    @include('partials.architectural-motion')
    <!-- Hero Section -->
    @php
        $academyHeroTitle = $academyHero['title'] ?? 'Program Vokasi & Kursus';
        $academyHeroSubtitle = $academyHero['subtitle'] ?? 'Program Akademik & Pelatihan';
        $academyHeroBg = $academyHero['bgImage'] ?? '/image/hero_registration.jpg';

        $docBadge = $academyDocs['badge'] ?? 'Layanan Pendampingan Resmi';
        $docTitle = $academyDocs['title'] ?? 'Layanan Pengurusan Dokumen Sertifikasi';
        $docDesc = $academyDocs['desc'] ?? 'Denpasar Hotel School mengawal dan mendampingi proses pengurusan sertifikasi maritim serta dokumen kerja luar negeri secara resmi & cepat:';
        $docItems = !empty($academyDocs['items']) ? $academyDocs['items'] : [
            ['title' => 'Passport & Buku Pelaut', 'icon' => 'card_travel',   'slug' => 'passport',   'tag' => 'Imigrasi & Dephub'],
            ['title' => 'BST (Basic Safety)',     'icon' => 'anchor',        'slug' => 'bst',        'tag' => 'STCW 2010'],
            ['title' => 'SDSD (Security Duties)', 'icon' => 'security',      'slug' => 'sdsd',       'tag' => 'ISPS Code VI/6'],
            ['title' => 'CCM (Crowd & Crisis)',   'icon' => 'groups',        'slug' => 'ccm',        'tag' => 'STCW V/2 Passenger'],
            ['title' => 'SSAT (Security Aware)',  'icon' => 'verified_user', 'slug' => 'ssat',       'tag' => 'STCW VI/6 Security'],
            ['title' => 'PSCRB (Survival Craft)', 'icon' => 'sailing',       'slug' => 'pscrb',      'tag' => 'Advanced Lifeboat'],
            ['title' => 'C1/D Visa (US Seaman)',  'icon' => 'badge',         'slug' => 'c1d-visa',   'tag' => 'US Embassy Visa'],
        ];
        $docCalloutText = $academyDocs['callout_text'] ?? 'Butuh pengurusan dokumen tambahan? Tim admisi DHS siap membantu pendaftaran & konsultasi berkas online.';
        $docCalloutBtnText = $academyDocs['callout_btn_text'] ?? 'Ajukan Dokumen Online';
        $docCalloutBtnLink = $academyDocs['callout_btn_link'] ?? '/layanan?type=dokumen';

        $ctaTitle = $academyCta['title'] ?? 'Mulai Karir Sukses Anda';
        $ctaDesc = $academyCta['desc'] ?? 'Denpasar Hotel School siap mengawal Anda menjadi profesional muda yang kompeten dan memiliki daya saing global. Gabung sekarang juga secara online.';
        $ctaBtnText = $academyCta['btn_text'] ?? 'Pendaftaran Online';
        $ctaBtnLink = $academyCta['btn_link'] ?? '/formulir-pendaftaran';

        $schData = $academyScholarships ?? [];
        $schBadge = !empty($schData['badge']) ? $schData['badge'] : 'JALUR BEASISWA';
        $schTitle = !empty($schData['title']) ? $schData['title'] : 'Program Beasiswa DHS';
        $schDesc  = !empty($schData['desc']) ? $schData['desc'] : 'Denpasar Hotel School menyediakan keringanan biaya pendidikan melalui berbagai skema beasiswa bagi calon profesional berprestasi.';
        $schBtnText = !empty($schData['btn_text']) ? $schData['btn_text'] : 'Ajukan Beasiswa Sekarang';
        $schBtnLink = !empty($schData['btn_link']) ? $schData['btn_link'] : '/layanan?type=beasiswa';
        $schCards = (!empty($schData['cards']) && is_array($schData['cards'])) ? $schData['cards'] : [
            [
                'title' => 'Beasiswa Prestasi',
                'slug'  => 'beasiswa-prestasi',
                'icon'  => 'emoji_events',
                'badge' => '',
                'desc'  => 'Bagi calon peserta didik dengan prestasi akademik dan non-akademik yang unggul. Keringanan biaya pendidikan hingga 50%.',
                'perks' => ['Nilai rata-rata rapor/ijazah ≥ 80', 'Piagam atau sertifikat prestasi', 'Lulus seleksi wawancara'],
            ],
            [
                'title' => 'Beasiswa STT / Desa',
                'slug'  => 'beasiswa-stt',
                'icon'  => 'groups',
                'badge' => 'Populer',
                'desc'  => 'Khusus bagi anggota Sekaa Teruna Teruni (STT) dan utusan desa adat yang ingin meningkatkan kompetensi di bidang perhotelan.',
                'perks' => ['Surat rekomendasi Bendesa Adat', 'Aktif sebagai anggota STT', 'Warga Bali berdomisili di Bali'],
            ],
            [
                'title' => 'Beasiswa Khusus',
                'slug'  => 'beasiswa-khusus',
                'icon'  => 'workspace_premium',
                'badge' => '',
                'desc'  => 'Bagi calon peserta didik dari keluarga kurang mampu dengan komitmen tinggi untuk berkarir di industri perhotelan dan pariwisata.',
                'perks' => ['Surat keterangan tidak mampu', 'Esai motivasi dan wawancara', 'Seleksi oleh Tim DHS'],
            ],
        ];
    @endphp
    <section class="relative h-[60vh] sm:h-[72vh] min-h-[420px] sm:min-h-[500px] flex items-center justify-center text-center overflow-hidden">
        <div class="absolute inset-0 bg-black/50 z-10"></div>
        <img alt="Students in training kitchen" width="1920" height="1080" class="dhs-img-parallax absolute inset-0 w-full h-full object-cover" data-img-parallax="44" src="{{ $academyHeroBg }}">

        <div class="dhs-parallax-layer relative z-20 px-5 sm:px-6 max-w-5xl mx-auto pt-20 sm:pt-28 md:pt-32 text-white" data-parallax="-32">
            <div data-reveal="fade-up">
                <div class="mb-4 sm:mb-6 inline-flex items-center space-x-2 justify-center text-white/80 text-xs font-semibold uppercase tracking-wider">
                    <a class="hover:text-white transition-colors" href="/"><span data-id="Beranda" data-en="Home">Beranda</span></a>
                    <span class="material-icons text-sm text-white/40">chevron_right</span>
                    <span class="text-white font-bold"><span data-id="Akademi" data-en="Academy">Akademi</span></span>
                </div>
                <h1 class="text-[30px] sm:text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-white mb-4 sm:mb-6 leading-[1.15] sm:leading-[1.1]">
                    {{ $academyHeroTitle }}
                </h1>
                <p class="text-[11px] sm:text-xs md:text-sm uppercase tracking-[0.22em] sm:tracking-[0.25em] text-white/75 font-medium">
                    {{ $academyHeroSubtitle }}
                </p>
            </div>
        </div>
    </section>

    <!-- Main Content with FAQ-4A-Style Sticky Magic-Pill Category Deck -->
    <div>
        <style>
            .akademi-pills-wrap {
                position: relative;
            }
            #akademi-magic-pill {
                position: absolute;
                top: 0;
                left: 0;
                border-radius: 9999px;
                background-color: #1A365D;
                box-shadow: 0 6px 18px -6px rgba(15, 36, 64, 0.42);
                pointer-events: none;
                z-index: 0;
                transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1),
                            width 0.5s cubic-bezier(0.22, 1, 0.36, 1),
                            height 0.5s cubic-bezier(0.22, 1, 0.36, 1),
                            opacity 0.3s ease;
            }
            .akademi-cat-pill {
                position: relative;
                z-index: 1;
                transition: color 0.35s ease, border-color 0.35s ease, background-color 0.35s ease;
            }
            .akademi-cat-pill.is-active {
                color: #ffffff;
                border-color: transparent;
                background-color: transparent;
            }
            .akademi-cat-pill .pill-dot {
                transform: scale(0);
                opacity: 0;
                transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.3s ease;
            }
            .akademi-cat-pill.is-active .pill-dot {
                background-color: #C53030;
                transform: scale(1);
                opacity: 1;
            }
            @keyframes akademiWaveIn {
                0%   { opacity: 0; transform: translateY(16px) scale(0.985); }
                100% { opacity: 1; transform: translateY(0) scale(1); }
            }
            .akademi-program-card.akademi-pop {
                animation: akademiWaveIn 0.55s cubic-bezier(0.16, 1, 0.3, 1) both;
            }
        </style>

        @php
            $allActivePrograms = $categories->flatMap(function ($cat) {
                return $cat->programs->where('is_active', 1)->map(function ($prog) use ($cat) {
                    $prog->setRelation('category', $cat);
                    return $prog;
                });
            });
            $totalProgCount = $allActivePrograms->count();
        @endphp

        <!-- Unified Sticky Category Control Bar + Category Panels Deck (Matches FAQ 4A) -->
        <section id="akademi-catalog-deck" class="bg-[#F7FAFC] border-b border-slate-200/70 pt-6 sm:pt-10 pb-12 sm:pb-16 mb-12 sm:mb-16">
            <div class="max-w-[1280px] mx-auto px-4 sm:px-5 md:px-16">
                <!-- Sticky Smart Category Control Bar (Sticky on Mobile, Tablet & Desktop) -->
                <div id="akademi-sticky-bar" class="sticky top-[60px] sm:top-[64px] md:top-[68px] z-30 mb-6 sm:mb-8 bg-white/95 backdrop-blur-md rounded-2xl border border-slate-200/80 px-3.5 sm:px-6 py-3 sm:py-4 shadow-sm">
                    <!-- Row 1: Active Category Title + Program Count Badge (Left) & Reset Button (Right) -->
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-2 sm:w-2.5 h-2 sm:h-2.5 rounded-full bg-primary shrink-0"></span>
                            <div class="flex flex-wrap items-center gap-2 sm:gap-2.5 min-w-0">
                                <span id="akademi-active-label" class="text-sm sm:text-lg font-serif font-bold text-dhs-darknavy truncate">
                                    Semua Program
                                </span>
                                <span id="akademi-count-chip" class="text-[10.5px] sm:text-xs font-bold px-2.5 py-0.5 rounded-full bg-dhs-lightblue text-dhs-navy border border-dhs-navy/10 shrink-0">
                                    {{ $totalProgCount }} Program
                                </span>
                            </div>
                        </div>

                        <button type="button"
                                id="akademi-reset-btn"
                                class="hidden items-center gap-1 px-2.5 sm:px-3 py-1.5 rounded-xl text-xs font-semibold bg-primary/10 text-primary hover:bg-primary hover:text-white transition-colors duration-300 cursor-pointer shrink-0">
                            <span class="material-icons text-sm">restart_alt</span>
                            <span>Reset</span>
                        </button>
                    </div>

                    <!-- Row 2: Single Static Horizontal Scrollable Chip Strip on Mobile (<640px), Wrapping on Tablet/Desktop -->
                    @if($categories->count() > 0)
                    <div class="mt-2.5 sm:mt-3.5 pt-2.5 sm:pt-3.5 border-t border-slate-100">
                        <div id="akademi-pills-container" class="akademi-pills-wrap flex flex-nowrap sm:flex-wrap items-center gap-2 overflow-x-auto sm:overflow-visible no-scrollbar snap-x py-0.5" style="-webkit-overflow-scrolling: touch;">
                            <div id="akademi-magic-pill" aria-hidden="true"></div>
                            <button type="button"
                                    class="akademi-cat-pill is-active shrink-0 whitespace-nowrap snap-start inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-1.5 rounded-full text-xs font-semibold border border-slate-200/90 text-dhs-darknavy hover:border-dhs-navy/40 cursor-pointer"
                                    data-target="all"
                                    data-cat-name="Semua Program"
                                    data-prog-count="{{ $totalProgCount }}">
                                <span class="pill-dot w-1.5 h-1.5 rounded-full"></span>
                                <span>Semua</span>
                            </button>
                            @foreach($categories as $cat)
                            @php
                                $catProgCount = $cat->programs->where('is_active', 1)->count();
                            @endphp
                            <button type="button"
                                    class="akademi-cat-pill shrink-0 whitespace-nowrap snap-start inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-1.5 rounded-full text-xs font-semibold border border-slate-200/90 text-dhs-darknavy hover:border-dhs-navy/40 cursor-pointer"
                                    data-target="{{ $cat->category_key }}"
                                    data-cat-name="{{ $cat->category_name }}"
                                    data-prog-count="{{ $catProgCount }}">
                                <span class="pill-dot w-1.5 h-1.5 rounded-full"></span>
                                <span>{{ $cat->category_name }}</span>
                            </button>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Panel: Semua Program (Combined All-Category Catalog right inside Akademi) -->
                <div class="category-content-panel active" id="panel-all">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                        @forelse($allActivePrograms as $program)
                        <a href="/program/{{ $program->slug }}" class="akademi-program-card group bg-white border border-slate-200/80 rounded-2xl shadow-sm hover:shadow-xl hover:-translate-y-1.5 hover:border-primary/25 transition-all duration-500 ease-out overflow-hidden flex flex-col h-full">
                            <div class="relative overflow-hidden h-44 sm:h-48 lg:h-52 shrink-0">
                                <img src="{{ $program->thumbnail_url ?? 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?q=80&w=800' }}" alt="{{ $program->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0F2440]/65 via-transparent to-transparent opacity-70"></div>
                                @if($program->category)
                                <span class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm text-dhs-darknavy text-[10px] font-bold px-3 py-1 rounded-full tracking-wider shadow-xs inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                    <span>{{ $program->category->category_name }}</span>
                                </span>
                                @endif
                                @if($program->country_badge)
                                <span class="absolute top-3 right-3 bg-[#0F2440]/85 backdrop-blur-md border border-white/20 text-white text-[10px] font-bold px-3 py-1 rounded-full tracking-wider shadow-sm">
                                    {{ $program->country_badge }}
                                </span>
                                @endif
                            </div>
                            <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="w-6 h-[2px] bg-primary group-hover:w-11 transition-all duration-400 mb-3 rounded-full"></div>
                                    <h3 class="font-serif font-bold text-lg text-dhs-darknavy group-hover:text-primary transition-colors mb-2 leading-snug">{{ $program->title }}</h3>
                                    @if($program->description)
                                    <p class="text-xs text-muted-light leading-relaxed mb-4">{{ Str::limit($program->description, 120) }}</p>
                                    @endif
                                </div>
                                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-primary font-semibold">
                                    <span data-id="Lihat Detail Program" data-en="View Program Details">Lihat Detail Program</span>
                                    <span class="material-icons text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                                </div>
                            </div>
                        </a>
                        @empty
                        <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-slate-200/80 text-muted-light">
                            <p>Belum ada program tersedia.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Category Panels -->
                @foreach($categories as $cat)
                <div class="category-content-panel hidden" id="panel-{{ $cat->category_key }}">
                    <!-- Compact Mobile & Tablet Category Summary Strip (<1024px) so Program Cards show immediately -->
                    @if($cat->description || $cat->career_opportunities)
                    <div class="lg:hidden mb-5 p-4 sm:p-5 bg-white rounded-2xl border border-slate-200/80 shadow-2xs">
                        @if($cat->subtitle)
                        <span class="text-[10.5px] font-bold uppercase tracking-[0.16em] text-primary block mb-1">{{ $cat->subtitle }}</span>
                        @endif
                        @if($cat->description)
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $cat->description }}</p>
                        @endif
                        @if($cat->career_opportunities)
                        <div class="mt-3 pt-2.5 border-t border-slate-100 text-[11.5px] sm:text-xs text-slate-500">
                            <strong class="text-dhs-darknavy">Peluang Karier:</strong> {{ $cat->career_opportunities }}
                        </div>
                        @endif
                    </div>
                    @endif

                    <div class="grid grid-cols-1 lg:grid-cols-3 xl:grid-cols-4 gap-6 lg:gap-10 items-start">
                        <!-- Desktop Sticky Category Sidebar (>=1024px) -->
                        <div class="hidden lg:block lg:col-span-1 relative overflow-hidden bg-white p-8 border border-slate-200/80 shadow-md rounded-2xl lg:sticky lg:top-44">
                            <div class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#0F2440] via-primary to-[#0F2440]"></div>
                            <span class="text-xs font-bold uppercase tracking-widest text-primary mb-3 block">{{ $cat->category_name }}</span>
                            <h2 class="text-3xl font-serif font-bold text-dhs-darknavy mb-4 leading-tight">{{ $cat->category_name }}</h2>
                            @if($cat->subtitle)
                            <p class="text-xs text-muted-light uppercase tracking-wider mb-4">{{ $cat->subtitle }}</p>
                            @endif
                            @if($cat->description)
                            <p class="text-sm text-muted-light leading-relaxed {{ $cat->career_opportunities ? 'mb-6' : '' }}">{{ $cat->description }}</p>
                            @endif
                            @if($cat->career_opportunities)
                            <div class="pt-4 border-t border-slate-200/80">
                                <p class="text-xs font-bold text-dhs-darknavy uppercase tracking-wider mb-2">Peluang Kerja Lulusan:</p>
                                <p class="text-xs text-muted-light leading-relaxed">{{ $cat->career_opportunities }}</p>
                            </div>
                            @endif
                        </div>

                        <!-- Programs Grid -->
                        <div class="lg:col-span-2 xl:col-span-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                            @forelse($cat->programs->where('is_active', 1) as $program)
                            <a href="/program/{{ $program->slug }}" class="akademi-program-card group bg-white border border-slate-200/80 rounded-2xl shadow-sm hover:shadow-xl hover:-translate-y-1.5 hover:border-primary/25 transition-all duration-500 ease-out overflow-hidden flex flex-col h-full">
                                <div class="relative overflow-hidden h-44 sm:h-48 lg:h-52 shrink-0">
                                    <img src="{{ $program->thumbnail_url ?? 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?q=80&w=800' }}" alt="{{ $program->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#0F2440]/65 via-transparent to-transparent opacity-70"></div>
                                    @if($program->country_badge)
                                    <span class="absolute top-3 right-3 bg-[#0F2440]/85 backdrop-blur-md border border-white/20 text-white text-[10px] font-bold px-3 py-1 rounded-full tracking-wider shadow-sm">
                                        {{ $program->country_badge }}
                                    </span>
                                    @endif
                                </div>
                                <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between">
                                    <div>
                                        <div class="w-6 h-[2px] bg-primary group-hover:w-11 transition-all duration-400 mb-3 rounded-full"></div>
                                        <h3 class="font-serif font-bold text-lg text-dhs-darknavy group-hover:text-primary transition-colors mb-2 leading-snug">{{ $program->title }}</h3>
                                        @if($program->description)
                                        <p class="text-xs text-muted-light leading-relaxed mb-4">{{ Str::limit($program->description, 120) }}</p>
                                        @endif
                                    </div>
                                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-primary font-semibold">
                                        <span data-id="Lihat Detail Program" data-en="View Program Details">Lihat Detail Program</span>
                                        <span class="material-icons text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                                    </div>
                                </div>
                            </a>
                            @empty
                            <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-slate-200/80 text-muted-light">
                                <p>Belum ada program tersedia.</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        <!-- Beasiswa Section — Architectural Sheet + Frosted Glass Cards (Synced with Beranda) -->
        <div class="dhs-sheet-stage bg-white mb-14">
            <section class="dhs-arch-sheet bg-dhs-darknavy py-16 sm:py-24 text-white px-5 sm:px-8 md:px-14 lg:px-16" data-arch-sheet>
                <div class="dhs-scroll-seam dhs-scroll-seam-top" aria-hidden="true"><div class="dhs-scroll-seam-fill"></div></div>
                <div class="dhs-scroll-seam dhs-scroll-seam-bottom" aria-hidden="true"><div class="dhs-scroll-seam-fill"></div></div>
                <div class="dhs-scroll-seam-glow" aria-hidden="true"></div>
                <div class="home-ambient-a absolute -top-24 -right-24 w-96 h-96 rounded-full bg-white/[0.045] blur-3xl pointer-events-none"></div>
                <div class="home-ambient-b absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-primary/[0.08] blur-3xl pointer-events-none"></div>

                <div class="max-w-[1280px] mx-auto relative z-10">
                    <div class="text-center mb-12 sm:mb-14" data-reveal="fade-up">
                        <span class="text-[0.7rem] uppercase tracking-[0.15em] font-semibold text-red-400 mb-4 block" data-id="{{ $schBadge }}" data-en="SCHOLARSHIP PATHWAYS">{{ $schBadge }}</span>
                        <h3 class="text-3xl md:text-5xl font-serif font-semibold text-white mb-4 leading-tight" data-id="{{ $schTitle }}" data-en="DHS Scholarship Program">{{ $schTitle }}</h3>
                        <p class="text-sm sm:text-base text-white/75 max-w-2xl mx-auto leading-relaxed" data-id="{{ $schDesc }}" data-en="Denpasar Hotel School provides educational fee relief through various scholarship schemes for high-achieving prospective professionals.">{{ $schDesc }}</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 mb-12">
                        @foreach($schCards as $idx => $sc)
                            @php
                                $isPopular = !empty($sc['badge']);
                                $scSlug = !empty($sc['slug']) ? ltrim($sc['slug'], '/') : 'beasiswa-prestasi';
                                $scUrl = str_starts_with($scSlug, 'beasiswa/') ? ('/' . $scSlug) : ('/beasiswa/' . $scSlug);
                                $scPerks = is_array($sc['perks'] ?? null) ? $sc['perks'] : [];
                            @endphp
                            <a href="{{ $scUrl }}"
                               class="dhs-glass-card group relative rounded-2xl {{ $isPopular ? 'bg-white/[0.1] hover:bg-white/[0.15] border-red-400/40 hover:border-red-300/70 shadow-[0_22px_48px_-16px_rgba(0,0,0,0.55)]' : 'bg-white/[0.06] hover:bg-white/[0.12] border-white/15 hover:border-white/35 shadow-[0_18px_42px_-16px_rgba(0,0,0,0.48)]' }} backdrop-blur-md border p-6 sm:p-8 hover:-translate-y-1.5 flex flex-col justify-between overflow-hidden"
                               data-reveal="zoom-in" data-delay="{{ ($idx + 1) * 100 }}">
                                <div class="absolute inset-x-0 top-0 {{ $isPopular ? 'h-[2px] bg-gradient-to-r from-transparent via-primary to-transparent' : 'h-px bg-gradient-to-r from-transparent via-white/35 to-transparent' }} pointer-events-none"></div>
                                <div>
                                    <div class="flex items-start justify-between gap-3 mb-6">
                                        <div class="w-12 h-12 rounded-xl {{ $isPopular ? 'bg-primary border border-red-400/40 text-white shadow-md' : 'bg-primary/20 border border-red-400/30 text-red-400 group-hover:bg-primary group-hover:text-white group-hover:border-primary' }} flex items-center justify-center transition-all duration-400">
                                            <span class="material-icons text-2xl">{{ $sc['icon'] ?? 'workspace_premium' }}</span>
                                        </div>
                                        @if($isPopular)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary/25 border border-red-400/40 text-red-200 text-[10px] font-bold uppercase tracking-wider">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
                                                <span>{{ $sc['badge'] }}</span>
                                            </span>
                                        @else
                                            <span class="font-serif text-2xl font-bold text-white/20 group-hover:text-white/40 transition-colors select-none">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                        @endif
                                    </div>
                                    <div class="{{ $isPopular ? 'w-9 group-hover:w-14' : 'w-7 group-hover:w-12' }} h-[2px] bg-primary transition-all duration-500 mb-3 rounded-full"></div>
                                    <h4 class="font-bold font-serif text-xl text-white mb-3">{{ $sc['title'] ?? '' }}</h4>
                                    <p class="text-xs sm:text-[13px] {{ $isPopular ? 'text-white/80' : 'text-white/75' }} leading-relaxed mb-5">{{ $sc['desc'] ?? '' }}</p>
                                    @if(count($scPerks) > 0)
                                        <ul class="text-xs {{ $isPopular ? 'text-white/90' : 'text-white/85' }} space-y-2.5">
                                            @foreach($scPerks as $perk)
                                                @if(trim((string)$perk) !== '')
                                                    <li class="flex items-start gap-2"><span class="material-icons text-red-400 text-sm mt-0.5">check_circle</span>{{ $perk }}</li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="text-center">
                        <a class="inline-flex items-center gap-3 px-8 py-4 bg-primary hover:bg-red-700 text-white text-[0.7rem] uppercase tracking-[0.15em] font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300" href="{{ $schBtnLink }}">
                            <span class="material-icons text-base">school</span>
                            <span data-id="{{ $schBtnText }}" data-en="Apply for Scholarship Now">{{ $schBtnText }}</span>
                        </a>
                    </div>
                </div>
            </section>
        </div>

        <!-- Document Assistance Section (Desain Bersih & Lengkung seperti PILIH KATEGORI DURASI) -->
        <section class="max-w-6xl mx-auto px-5 md:px-8 mb-24" data-reveal="fade-up">
            <!-- Section Header -->
            <div class="text-center mb-10">
                <span class="inline-flex items-center gap-2 text-primary text-[0.7rem] uppercase tracking-wider font-bold mb-3">
                    <span class="material-icons text-xs text-primary">verified</span>
                    {{ $docBadge }}
                </span>
                <h3 class="text-2xl md:text-3xl lg:text-4xl font-serif font-bold text-slate-900 mb-3 leading-snug" data-id="{{ $docTitle }}" data-en="{{ $docTitle }}">
                    {{ $docTitle }}
                </h3>
                <p class="text-xs md:text-sm text-slate-500 leading-relaxed max-w-xl mx-auto" data-id="{{ $docDesc }}" data-en="{{ $docDesc }}">
                    {{ $docDesc }}
                </p>
            </div>

            <!-- 1 Deret Horizontal Murni (Style Clean & Rounded-2xl dengan Jarak Antar Card Lebih Luwes) -->
            <div class="flex flex-row items-stretch overflow-x-auto gap-5 md:gap-6 lg:gap-7 pb-5 pt-2 no-scrollbar px-2">
                @foreach($docItems as $doc)
                    <a href="/dokumen/{{ $doc['slug'] ?? 'passport' }}"
                       class="group bg-white hover:bg-slate-50/90 rounded-2xl p-4 md:p-5 border border-slate-200 shadow-xs hover:shadow-md hover:border-primary/40 hover:-translate-y-1 transition-all duration-500 ease-out flex flex-col items-center justify-between text-center flex-1 min-w-[155px] max-w-[185px] h-[155px] shrink-0 md:shrink relative overflow-hidden">

                        <!-- Top Icon Box in rounded-xl container -->
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 transition-all duration-500 ease-out bg-slate-100/90 text-[#0F2440] group-hover:bg-primary/10 group-hover:text-primary mb-2">
                            <span class="material-icons text-[1.25rem] group-hover:scale-110 transition-transform duration-500 ease-out">{{ $doc['icon'] ?? 'description' }}</span>
                        </div>

                        <!-- Bottom Title & Sub-tag Centered -->
                        <div class="space-y-1 w-full">
                            <div class="h-9 flex items-center justify-center">
                                <h4 class="font-semibold text-xs md:text-[0.82rem] text-slate-800 group-hover:text-primary transition-colors leading-snug line-clamp-2">
                                    {{ $doc['title'] ?? '' }}
                                </h4>
                            </div>
                            <span class="text-[0.66rem] font-medium text-slate-400 block group-hover:text-slate-600 transition-colors truncate">
                                {{ $doc['tag'] ?? '' }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Bottom Action & Info Callout (Clean & Rounded-2xl) -->
            <div class="mt-6 p-4 px-5 bg-white border border-slate-200 shadow-xs rounded-2xl flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
                <div class="flex items-center gap-2.5 text-xs text-slate-600 font-medium">
                    <span class="material-icons text-base text-primary shrink-0">headset_mic</span>
                    <span>{{ $docCalloutText }}</span>
                </div>

                <a class="text-xs font-bold text-primary hover:text-red-700 transition-colors flex items-center gap-1 shrink-0 group" href="{{ $docCalloutBtnLink }}">
                    <span>{{ $docCalloutBtnText }}</span>
                    <span class="material-icons text-sm group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
                </a>
            </div>
        </section>


        <!-- CTA Section -->
        <section class="py-20 mb-0 bg-[#F8FAFC] border-t border-slate-200/80">
            <div class="max-w-3xl mx-auto px-5 text-center" data-reveal="zoom-in">
                <h2 class="text-3xl sm:text-[42px] md:text-[48px] leading-[1.2] font-semibold font-serif mb-6 text-dhs-darknavy" data-id="{{ $ctaTitle }}" data-en="{{ $ctaTitle }}">{{ $ctaTitle }}</h2>
                <p class="text-base text-muted-light mb-10 leading-relaxed" data-id="{{ $ctaDesc }}" data-en="{{ $ctaDesc }}">{{ $ctaDesc }}</p>
                <div class="flex justify-center">
                    <a class="px-8 py-4 bg-primary text-white text-[0.7rem] uppercase tracking-[0.15em] font-semibold hover:bg-red-700 shadow-md hover:shadow-lg transition-all rounded-xl" href="{{ $ctaBtnLink }}"><span data-id="{{ $ctaBtnText }}" data-en="{{ $ctaBtnText }}">{{ $ctaBtnText }}</span></a>
                </div>
            </div>
        </section>
    </div>

    <style>
        .category-content-panel.hidden {
            content-visibility: auto;
            contain-intrinsic-size: 0 2000px;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const catPills      = Array.from(document.querySelectorAll('.akademi-cat-pill'));
            const magicPill     = document.getElementById('akademi-magic-pill');
            const panels        = Array.from(document.querySelectorAll('.category-content-panel'));
            const activeLabelEl = document.getElementById('akademi-active-label');
            const countChipEl   = document.getElementById('akademi-count-chip');
            const resetBtnEl    = document.getElementById('akademi-reset-btn');
            const deckEl        = document.getElementById('akademi-catalog-deck');

            function moveMagicPill(instant = false) {
                if (!magicPill) return;
                const activeBtn = catPills.find(p => p.classList.contains('is-active'));
                if (!activeBtn) {
                    magicPill.style.opacity = '0';
                    return;
                }
                if (instant) magicPill.style.transition = 'none';
                magicPill.style.opacity = '1';
                magicPill.style.width = activeBtn.offsetWidth + 'px';
                magicPill.style.height = activeBtn.offsetHeight + 'px';
                magicPill.style.transform = `translate3d(${activeBtn.offsetLeft}px, ${activeBtn.offsetTop}px, 0)`;
                if (instant) {
                    void magicPill.offsetWidth;
                    magicPill.style.transition = '';
                }
                // Keep active category chip centered inside mobile horizontal scroll container
                const pillParent = activeBtn.parentElement;
                if (pillParent && window.innerWidth < 640) {
                    const targetScroll = activeBtn.offsetLeft - (pillParent.clientWidth / 2) + (activeBtn.offsetWidth / 2);
                    pillParent.scrollTo({ left: Math.max(0, targetScroll), behavior: instant ? 'auto' : 'smooth' });
                }
            }

            requestAnimationFrame(() => moveMagicPill(true));
            window.addEventListener('resize', () => moveMagicPill(true));

            function activateCategory(btn, isUserClick = false) {
                if (!btn) return;
                const target    = btn.dataset.target;
                const catName   = btn.dataset.catName || btn.textContent.trim();
                const progCount = btn.dataset.progCount || '0';

                catPills.forEach(p => p.classList.toggle('is-active', p === btn));
                moveMagicPill(!isUserClick);

                if (activeLabelEl) activeLabelEl.textContent = catName;
                if (countChipEl) countChipEl.textContent = progCount + ' Program';
                if (resetBtnEl) {
                    const isFiltered = target !== 'all';
                    resetBtnEl.classList.toggle('hidden', !isFiltered);
                    resetBtnEl.classList.toggle('inline-flex', isFiltered);
                }

                panels.forEach(panel => {
                    const isMatch = panel.id === 'panel-' + target;
                    panel.classList.toggle('hidden', !isMatch);
                    panel.classList.toggle('active', isMatch);

                    if (isMatch && isUserClick) {
                        const cards = panel.querySelectorAll('.akademi-program-card');
                        cards.forEach((card, idx) => {
                            card.classList.remove('akademi-pop');
                            void card.offsetWidth;
                            card.style.animationDelay = Math.min(idx * 45, 180) + 'ms';
                            card.classList.add('akademi-pop');
                        });
                    }
                });

                // If user scrolled deep down and tapped the sticky category bar, smoothly bring panel top into view
                if (isUserClick && deckEl) {
                    const deckRect = deckEl.getBoundingClientRect();
                    if (deckRect.top < -40) {
                        const topY = window.scrollY + deckRect.top - 64;
                        window.scrollTo({ top: Math.max(0, topY), behavior: 'smooth' });
                    }
                }
            }

            catPills.forEach(btn => {
                btn.addEventListener('click', () => activateCategory(btn, true));
            });

            if (resetBtnEl) {
                resetBtnEl.addEventListener('click', () => {
                    const allBtn = catPills.find(p => p.dataset.target === 'all');
                    if (allBtn) activateCategory(allBtn, true);
                });
            }

            const params = new URLSearchParams(window.location.search);
            const filterParam = params.get('filter') || params.get('category');
            if (filterParam) {
                const matchBtn = catPills.find(p => p.dataset.target === filterParam);
                if (matchBtn) {
                    activateCategory(matchBtn, false);
                    requestAnimationFrame(() => moveMagicPill(true));
                }
            }
        });
    </script>
@endsection
