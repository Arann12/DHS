@extends('layouts.app')

@section('title', 'Tentang Kami — Denpasar Hotel School')
@section('meta_description', 'Profil, visi misi, rekam jejak perjalanan, jajaran pimpinan, dan kemitraan global Denpasar Hotel School — Pusat Pelatihan Vokasi Perhotelan & Kapal Pesiar di Bali.')
@section('og_image', !empty($sections['hero']->section_content['bgImage'] ?? '') ? $sections['hero']->section_content['bgImage'] : '/image/hero_registration.jpg')
@section('canonical_url', url('/tentang-kami'))

@php
    $aboutHero = isset($sections['hero']) ? $sections['hero']->section_content : [];
    $aboutIntro = isset($sections['intro']) ? $sections['intro']->section_content : [];
    $aboutVision = isset($sections['vision']) ? $sections['vision']->section_content : [];
    $aboutTimeline = isset($sections['timeline']) ? $sections['timeline']->section_content : [];
    $aboutDirector = isset($sections['director']) ? $sections['director']->section_content : [];
    $aboutLeader = isset($sections['leader']) ? $sections['leader']->section_content : [];
    $aboutPartner = isset($sections['partner']) ? $sections['partner']->section_content : [];
    $aboutCta = isset($sections['cta']) ? $sections['cta']->section_content : [];

    $heroTitle   = $aboutHero['title'] ?? 'Membangun Pemimpin Hospitality Masa Depan';
    $heroSubtitle= $aboutHero['subtitle'] ?? 'INSTITUSI &amp; WARISAN';
    $heroBgImage = !empty($aboutHero['bgImage']) ? $aboutHero['bgImage'] : 'https://lh3.googleusercontent.com/aida-public/AB6AXuDvULZTmcRw3vX-f-CzNGg8stMRI2Ea5NrSmiyucdED1Ui6mqgK2AmexIratVtInAzxZCCHoL-zzOc0IKiakMVptfS6D7Totb7TxRP3hnBTI6jiqWvMeiM_1-hkImIpVicdfMM6OIO2stFSZu3ragqM52MjEfHpklP14W0JSFCG3J7oNfgCwfP2lub1AqE-vF_htAw-tUtFYRPRud-E7yvapjggWrzGecs_O5JgHck2s4ToD8oRnYCnxg';

    $introLabel = $aboutIntro['label'] ?? 'TENTANG DHS';
    $introHeadline = $aboutIntro['headline'] ?? 'Transforming Into Excellent';
    $introP1 = $aboutIntro['p1'] ?? 'Denpasar Hotel School (DHS) adalah lembaga pendidikan dan pelatihan bidang perhotelan yang mengusung pendidikan luar negeri...';
    $introP2 = $aboutIntro['p2'] ?? 'Lembaga ini hadir untuk mengajak mahasiswa belajar sambil bekerja di Australia, Jerman dan Asia Tenggara melalui Partnership Program of DHS, dikenal dengan sebutan PP DHS.';
    $introQuote = $aboutIntro['quote'] ?? '"Mengintegrasikan pendidikan perhotelan dengan dunia industri nyata untuk karir global."';

    $visionVisi = $aboutVision['visi'] ?? 'Mentransformasi lulusan SMA, SMK, dan sederajat menjadi tenaga profesional di bidang perhotelan dan pariwisata yang mau dan mampu bersaing di tingkat global.';
    $visionMisi = $aboutVision['misi'] ?? [
        'Melaksanakan program pendidikan inovatif sesuai kebutuhan industri.',
        'Mengembangkan sumberdaya pendidikan dan pelatihan secara profesional.',
        'Memberikan kesempatan mahasiswa untuk belajar sambil bekerja di Australia, Jerman dan Asia Tenggara.'
    ];
    $visionCoreValues = $aboutVision['coreValues'] ?? [
        ['title' => 'Integritas (Integrity)', 'desc' => 'DHS memegang teguh visi dan misi guna membentuk insan pariwisata yang kompeten dan berdaya saing.'],
        ['title' => 'Tanggung Jawab (Responsibility)', 'desc' => 'DHS bertanggung jawab menghasilkan lulusan yang sesuai dengan kriteria dunia kerja serta tantangan di masa depan.'],
        ['title' => 'Kualitas (Quality)', 'desc' => 'DHS memberikan pelayanan dan solusi terbaik yang berfokus pada kualitas pembelajaran.']
    ];

    $visionSectionLabel = !empty($aboutVision['sectionLabel']) ? $aboutVision['sectionLabel'] : 'Tujuan Kami';
    $visionSectionTitle = !empty($aboutVision['sectionTitle']) ? $aboutVision['sectionTitle'] : 'Visi, Misi & Core Values';
    $visionVisiLabel    = !empty($aboutVision['visiLabel']) ? $aboutVision['visiLabel'] : 'Visi';
    $visionMisiLabel    = !empty($aboutVision['misiLabel']) ? $aboutVision['misiLabel'] : 'Misi';
    $visionCoreTitle    = !empty($aboutVision['coreValuesTitle']) ? $aboutVision['coreValuesTitle'] : 'Core Values (Nilai-Nilai Utama)';

    $timelineSectionLabel    = !empty($aboutTimeline['sectionLabel']) ? $aboutTimeline['sectionLabel'] : 'Perjalanan Kami';
    $timelineSectionTitle    = !empty($aboutTimeline['sectionTitle']) ? $aboutTimeline['sectionTitle'] : 'Sejarah & Milestone';
    $timelineSectionSubtitle = !empty($aboutTimeline['sectionSubtitle']) ? $aboutTimeline['sectionSubtitle'] : 'Jejak langkah transformasi Denpasar Hotel School dari pulau Bali menuju panggung perhotelan dan kapal pesiar dunia.';
    $timelineItems = (!empty($aboutTimeline['items']) && is_array($aboutTimeline['items'])) ? $aboutTimeline['items'] : [
        ['year' => '2017', 'title' => 'Kemitraan Marriott International', 'desc' => 'Penandatanganan kemitraan strategis dengan Marriott International membuka akses penyaluran karir langsung tanpa potongan biaya agen fee ke jaringan hotel bintang 5 dunia.'],
        ['year' => '2022', 'title' => 'Program Internasional Swiss & Singapura', 'desc' => 'Peluncuran program pertukaran mahasiswa dan magang berbayar lintas benua di Swiss dan Singapura, memperkuat kompetensi berstandar hospitality global.'],
        ['year' => '2024', 'title' => '3.000+ Alumni di 20+ Negara Dunia', 'desc' => 'Lebih dari 3.000 alumni DHS sukses berkarir di maskapai kapal pesiar mewah internasional serta jaringan hotel bintang 5 di lebih dari 20 negara.'],
    ];

    // Meta konfigurasi interaktif 3 Milestone Strategis (2017 - 2024)
    $stageMeta = [
        '2017' => [
            'phase' => 'Kemitraan Global Bintang 5',
            'hub' => 'Jaringan Hotel Bintang 5 Dunia',
            'image' => '/image/hotel_lobby.jpg',
            'stat_val' => '5-STAR',
            'stat_label' => 'Mitra Marriott Group',
            'stat_desc' => 'Jalur karir langsung tanpa potongan biaya agen',
            'badge' => 'GLOBAL NETWORK',
            'quote' => 'Membuka akses karir eksklusif ke jaringan hotel bintang 5 global tanpa biaya agen.'
        ],
        '2022' => [
            'phase' => 'Program Lintas Benua',
            'hub' => 'Swiss & Singapura (2 Benua)',
            'image' => '/image/international_program.jpg',
            'stat_val' => '2 BENUA',
            'stat_label' => 'Program Exchange & Magang',
            'stat_desc' => 'Belajar dan magang berbayar di Eropa dan Asia',
            'badge' => 'GO INTERNATIONAL',
            'quote' => 'Pengalaman belajar dan magang kerja berbayar di pusat hospitality Eropa dan Asia.'
        ],
        '2024' => [
            'phase' => 'Jejak Global & Prestasi Alumni',
            'hub' => '20+ Negara & Kapal Pesiar Mewah',
            'image' => '/image/Kapal.jpg',
            'stat_val' => '3.000+',
            'stat_label' => 'Alumni Internasional',
            'stat_desc' => 'Berkarir di kapal pesiar dunia & hotel bintang 5',
            'badge' => 'ALUMNI DUNIA',
            'quote' => 'Bukti nyata alumni DHS dipercaya oleh maskapai kapal pesiar dan luxury resort dunia.'
        ]
    ];

    $timelineStages = [];
    foreach ($timelineItems as $item) {
        $yr = (string)($item['year'] ?? '');
        $meta = $stageMeta[$yr] ?? [];
        $timelineStages[] = [
            'year'       => $yr,
            'title'      => !empty($item['title']) ? $item['title'] : ($meta['phase'] ?? 'Milestone DHS'),
            'desc'       => !empty($item['desc']) ? $item['desc'] : ($meta['stat_desc'] ?? ''),
            'phase'      => !empty($item['phase']) ? $item['phase'] : ($meta['phase'] ?? 'Milestone Strategis'),
            'hub'        => !empty($item['hub']) ? $item['hub'] : ($meta['hub'] ?? 'Jaringan Global DHS'),
            'image'      => !empty($item['image']) ? $item['image'] : ($meta['image'] ?? '/image/hotel_lobby.jpg'),
            'stat_val'   => !empty($item['stat_val']) ? $item['stat_val'] : ($meta['stat_val'] ?? $yr),
            'stat_label' => !empty($item['stat_label']) ? $item['stat_label'] : ($meta['stat_label'] ?? 'Pencapaian'),
            'stat_desc'  => !empty($item['stat_desc']) ? $item['stat_desc'] : ($meta['stat_desc'] ?? ''),
            'badge'      => !empty($item['badge']) ? $item['badge'] : ($meta['badge'] ?? 'MILESTONE'),
            'quote'      => isset($item['quote']) ? $item['quote'] : ($meta['quote'] ?? 'Komitmen pendidikan hospitality kelas dunia.')
        ];
    }
    // Fallback if empty
    if (empty($timelineStages)) {
        foreach ($stageMeta as $yr => $meta) {
            $timelineStages[] = array_merge([
                'year' => (string)$yr,
                'title' => $meta['phase'],
                'desc' => $meta['stat_desc'],
            ], $meta);
        }
    }

    $directorLabel = !empty($aboutDirector['label']) ? $aboutDirector['label'] : 'KATA SAMBUTAN';
    $directorTitle = !empty($aboutDirector['title']) ? $aboutDirector['title'] : 'Pesan Direktur';
    $directorP1 = $aboutDirector['p1'] ?? '';
    $directorP2 = $aboutDirector['p2'] ?? '';

    $partnerLabel = !empty($aboutPartner['label']) ? $aboutPartner['label'] : 'Kemitraan & Jaringan Global';
    $partnerTitle = !empty($aboutPartner['title']) ? $aboutPartner['title'] : 'Partnership Program';
    $partnerDesc  = !empty($aboutPartner['desc']) ? $aboutPartner['desc'] : 'DHS berkomitmen penuh untuk mengintegrasikan pendidikan vokasi dengan dunia industri global. Program ini menjamin penempatan magang internasional (OJT) berkualitas dan penyaluran kerja langsung di hotel bintang 4 & 5 serta kapal pesiar mewah tanpa potongan agen fee (Zero Agent Fee).';
    $directorPhoto = !empty($aboutDirector['photo']) ? $aboutDirector['photo'] : 'https://lh3.googleusercontent.com/aida-public/AB6AXuDeYrRiWE5PIngmO86w0Cn5hPsDfiG59HTAVn8-asaEPcvD_fxcdAfcXy_4KR3Pj-pL3DyMS_WN9hCkZFO-lSelGflhgKm5r2oTS_3HJ83ZvydeMvZY_QKmjAItPrh0n3Yvymm1YaFTXkLZpopTGMNQl17m_JEFUai2rxAdUHMzWu383ihOl9jx19ZEtRwSlqf0azKeZNaeaNPVSW6SAXdOP0RroYx1ZflK8JBFkyTsOLiVdTtucCRmxQ';

    // Baca tim kepemimpinan — support format baru (array members) dan lama (single object)
    if (isset($aboutLeader['members']) && is_array($aboutLeader['members']) && count($aboutLeader['members']) > 0) {
        $leaderTeam = $aboutLeader['members'];
    } elseif (!empty($aboutLeader['name'])) {
        // Backward compat: format lama single object
        $leaderTeam = [[
            'name'  => $aboutLeader['name']  ?? 'I Made Dwija Suastana, S.H., M.H.',
            'title' => $aboutLeader['title'] ?? 'Direktur Denpasar Hotel School',
            'bio'   => $aboutLeader['bio']   ?? 'Memimpin Denpasar Hotel School (DHS) dengan komitmen penuh untuk mencetak SDM unggul berdaya saing global.',
            'photo' => !empty($aboutLeader['photo']) ? $aboutLeader['photo'] : $directorPhoto,
        ]];
    } else {
        $leaderTeam = [
            [
                'name'  => 'I Made Dwija Suastana, S.H., M.H.',
                'title' => 'Direktur Denpasar Hotel School',
                'bio'   => 'Memimpin Denpasar Hotel School (DHS) dengan komitmen penuh untuk mencetak SDM unggul berdaya saing global.',
                'photo' => $directorPhoto,
            ]
        ];
    }

    $ctaTitle  = $aboutCta['title'] ?? 'Jadilah Bagian dari Keluarga DHS';
    $ctaDesc   = $aboutCta['desc'] ?? 'Bergabunglah dengan ribuan alumni kami yang telah berhasil membangun karir gemilang di industri hospitality global.';
    $ctaBtn1   = $aboutCta['btn1Text'] ?? 'Jelajahi Program';
    $ctaBtn1Url = $aboutCta['btn1Url'] ?? '/akademi';
    $ctaBtn2   = $aboutCta['btn2Text'] ?? 'Daftar Sekarang';
    $ctaBtn2Url = $aboutCta['btn2Url'] ?? '/formulir-pendaftaran';
    if ($ctaBtn2Url === '/cara-mendaftar') { $ctaBtn2Url = '/formulir-pendaftaran'; }
@endphp

@section('content')
    @include('partials.architectural-motion')
    <!-- Hero Section -->
    <section class="relative h-[62vh] sm:h-[75vh] min-h-[430px] sm:min-h-[520px] flex items-center justify-center text-center overflow-hidden">
        <div class="absolute inset-0 bg-black/50 z-10"></div>
        <img alt="DHS Campus panoramic view" class="dhs-img-parallax absolute inset-0 w-full h-full object-cover" data-img-parallax="44"
            src="{{ $heroBgImage }}">

        <div class="dhs-parallax-layer relative z-20 px-5 sm:px-6 max-w-5xl mx-auto pt-20 sm:pt-24 text-white" data-parallax="-32">
            <div data-reveal="fade-up">
                <div class="mb-4 sm:mb-6 inline-flex items-center space-x-2 justify-center text-white/80 text-xs font-semibold uppercase tracking-wider">
                    <a class="hover:text-white transition-colors" href="/"><span data-id="Beranda" data-en="Home">Beranda</span></a>
                    <span class="material-icons text-sm text-white/40">chevron_right</span>
                    <span class="text-white font-bold"><span data-id="Tentang Kami" data-en="About Us">Tentang Kami</span></span>
                </div>
                <h1 class="text-[30px] sm:text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-white mb-4 sm:mb-6 leading-[1.16] sm:leading-[1.1]">
                    <span data-id="{{ $heroTitle }}" data-en="{{ $heroTitle }}">{{ $heroTitle }}</span>
                </h1>
                <p class="text-[11px] sm:text-xs md:text-sm uppercase tracking-[0.22em] sm:tracking-[0.25em] text-white/75 font-medium">
                    <span data-id="{{ $heroSubtitle }}" data-en="{{ $heroSubtitle }}">{{ $heroSubtitle }}</span>
                </p>
            </div>
        </div>
    </section>

    <!-- Tagline / Intro -->
    <section class="bg-white py-14 sm:py-20 md:py-26 overflow-hidden">
        <div class="max-w-[1280px] mx-auto px-5 md:px-16 grid grid-cols-1 md:grid-cols-2 gap-8 sm:gap-12 md:gap-16 items-center">
            <div class="dhs-parallax-layer" data-parallax="-20">
                <div data-reveal="fade-up">
                    <span class="text-[0.7rem] uppercase tracking-[0.15em] font-semibold text-primary mb-3 sm:mb-4 block">
                        <span data-id="{{ $introLabel }}" data-en="ABOUT DHS">{{ $introLabel }}</span>
                    </span>
                    <h2 class="text-[28px] sm:text-[40px] md:text-[48px] leading-[1.2] font-semibold font-serif text-text-light mb-4 sm:mb-6">
                        <span data-id="{{ $introHeadline }}" data-en="{{ $introHeadline }}">{{ $introHeadline }}</span>
                    </h2>
                    <p class="text-[15px] sm:text-base text-muted-light leading-relaxed mb-4 sm:mb-6">
                        <span data-id="{{ $introP1 }}" data-en="{{ $introP1 }}">{{ $introP1 }}</span>
                    </p>
                    <p class="text-[15px] sm:text-base text-muted-light leading-relaxed">
                        <span data-id="{{ $introP2 }}" data-en="{{ $introP2 }}">{{ $introP2 }}</span>
                    </p>
                </div>
            </div>
            <div class="dhs-parallax-layer" data-parallax="24">
                <div class="relative overflow-hidden rounded-2xl shadow-xl border border-slate-200/70 min-h-[290px] sm:min-h-[380px] md:min-h-[440px]" data-reveal="fade-up" data-delay="150">
                    @php
                        $introImage = !empty($aboutIntro['image']) ? $aboutIntro['image'] : '/image/about_dhs.jpg';
                    @endphp
                    <img
                        src="{{ $introImage }}"
                        alt="Mahasiswa DHS berprestasi di dunia hospitality internasional"
                        class="dhs-img-parallax w-full h-full object-cover absolute inset-0"
                        data-img-parallax="36"
                    >
                    <!-- Overlay with quote -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0F2440]/88 via-[#0F2440]/30 to-transparent flex items-end p-5 sm:p-8">
                        <blockquote class="text-white">
                            <p class="font-serif text-base sm:text-lg md:text-xl italic leading-relaxed mb-2.5 sm:mb-3">
                                <span data-id="{{ $introQuote }}" data-en="{{ $introQuote }}">{{ $introQuote }}</span>
                            </p>
                            <footer class="text-white/75 text-[11px] sm:text-xs uppercase tracking-widest font-semibold">— Denpasar Hotel School</footer>
                        </blockquote>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi, Misi & Core Values — Architectural Sheet + Frosted Glass -->
    <div class="dhs-sheet-stage bg-white">
        <section class="dhs-arch-sheet bg-dhs-darknavy py-14 sm:py-24 text-white px-4 sm:px-8 md:px-14 lg:px-16" data-arch-sheet>
            <div class="dhs-scroll-seam dhs-scroll-seam-top" aria-hidden="true"><div class="dhs-scroll-seam-fill"></div></div>
            <div class="dhs-scroll-seam dhs-scroll-seam-bottom" aria-hidden="true"><div class="dhs-scroll-seam-fill"></div></div>
            <div class="dhs-scroll-seam-glow" aria-hidden="true"></div>
            <div class="home-ambient-a absolute -top-24 right-0 w-[420px] h-[420px] rounded-full bg-white/[0.045] blur-3xl pointer-events-none"></div>
            <div class="home-ambient-b absolute -bottom-24 left-0 w-[360px] h-[360px] rounded-full bg-primary/[0.08] blur-3xl pointer-events-none"></div>

            <div class="max-w-[1280px] mx-auto relative z-10">
                <div class="text-center mb-10 sm:mb-16" data-reveal="fade-up">
                    <span class="text-[0.7rem] uppercase tracking-[0.15em] font-semibold text-red-400 mb-3 sm:mb-4 block">
                        <span data-id="Tujuan Kami" data-en="Our Purpose">{{ $visionSectionLabel }}</span>
                    </span>
                    <h2 class="text-[28px] sm:text-[40px] md:text-[48px] leading-[1.2] font-semibold font-serif text-white">
                        <span data-id="Visi, Misi &amp; Core Values" data-en="Vision, Mission &amp; Core Values">{{ $visionSectionTitle }}</span>
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-8 mb-8 sm:mb-10">
                    <!-- Visi Glass Card -->
                    <div class="dhs-glass-card group relative rounded-2xl bg-white/[0.06] hover:bg-white/[0.11] backdrop-blur-md border border-white/15 hover:border-white/30 p-6 sm:p-10 shadow-[0_18px_42px_-16px_rgba(0,0,0,0.45)] hover:-translate-y-1.5 overflow-hidden" data-reveal="fade-up" data-delay="100">
                        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/35 to-transparent pointer-events-none"></div>
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-primary/20 border border-red-400/30 text-red-400 group-hover:bg-primary group-hover:text-white group-hover:border-primary flex items-center justify-center mb-4 sm:mb-6 transition-all duration-400">
                            <span class="material-icons text-xl sm:text-2xl">visibility</span>
                        </div>
                        <div class="w-8 h-[2px] bg-primary group-hover:w-14 transition-all duration-500 mb-2.5 sm:mb-3 rounded-full"></div>
                        <h3 class="text-[21px] sm:text-[24px] font-semibold font-serif text-white mb-3 sm:mb-4"><span data-id="Visi" data-en="Vision">{{ $visionVisiLabel }}</span></h3>
                        <p class="text-[14.5px] sm:text-base text-white/85 leading-relaxed font-serif italic"><span data-id="{{ $visionVisi }}" data-en="{{ $visionVisi }}">"{{ $visionVisi }}"</span></p>
                    </div>

                    <!-- Misi Glass Card -->
                    <div class="dhs-glass-card group relative rounded-2xl bg-white/[0.06] hover:bg-white/[0.11] backdrop-blur-md border border-white/15 hover:border-white/30 p-6 sm:p-10 shadow-[0_18px_42px_-16px_rgba(0,0,0,0.45)] hover:-translate-y-1.5 overflow-hidden" data-reveal="fade-up" data-delay="180">
                        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/35 to-transparent pointer-events-none"></div>
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-primary/20 border border-red-400/30 text-red-400 group-hover:bg-primary group-hover:text-white group-hover:border-primary flex items-center justify-center mb-4 sm:mb-6 transition-all duration-400">
                            <span class="material-icons text-xl sm:text-2xl">flag</span>
                        </div>
                        <div class="w-8 h-[2px] bg-primary group-hover:w-14 transition-all duration-500 mb-2.5 sm:mb-3 rounded-full"></div>
                        <h3 class="text-[21px] sm:text-[24px] font-semibold font-serif text-white mb-3 sm:mb-4"><span data-id="Misi" data-en="Mission">{{ $visionMisiLabel }}</span></h3>
                        <ul class="space-y-2.5 sm:space-y-3 text-white/85 text-[14.5px] sm:text-base">
                            @foreach($visionMisi as $misiItem)
                            <li class="flex items-start"><span class="material-icons text-red-400 text-lg mr-2.5 mt-0.5 shrink-0">check_circle_outline</span> <span data-id="{{ $misiItem }}" data-en="{{ $misiItem }}">{{ $misiItem }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Core Values Glass Bento Grid -->
                <div class="pt-2 sm:pt-4">
                    <h3 class="text-[20px] sm:text-[26px] font-semibold font-serif text-white mb-5 sm:mb-7 text-center" data-reveal="fade-up">
                        <span data-id="{{ $visionCoreTitle }}" data-en="Core Values">{{ $visionCoreTitle }}</span>
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                        @foreach($visionCoreValues as $idx => $cv)
                        <div class="dhs-glass-card group relative rounded-2xl bg-white/[0.06] hover:bg-white/[0.11] backdrop-blur-md border border-white/15 hover:border-white/30 p-5 sm:p-7 flex flex-col justify-between hover:-translate-y-1.5 shadow-[0_14px_34px_-14px_rgba(0,0,0,0.45)] overflow-hidden"
                             data-reveal="zoom-in" data-delay="{{ ($idx + 1) * 100 }}">
                            <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/35 to-transparent pointer-events-none"></div>
                            <div class="flex items-center justify-between mb-3.5 sm:mb-5">
                                <div class="w-7 h-[2px] bg-primary group-hover:w-12 transition-all duration-500 rounded-full"></div>
                                <span class="font-serif text-xl sm:text-2xl font-bold text-white/20 group-hover:text-white/40 transition-colors select-none">
                                    {{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>
                            <div>
                                <h4 class="font-serif font-bold text-base sm:text-lg text-white mb-2"><span data-id="{{ $cv['title'] }}" data-en="{{ $cv['title'] }}">{{ $cv['title'] }}</span></h4>
                                <p class="text-[13.5px] sm:text-sm text-white/75 leading-relaxed"><span data-id="{{ $cv['desc'] }}" data-en="{{ $cv['desc'] }}">{{ $cv['desc'] }}</span></p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </div>


        
    
    
    
    
    <!-- ░░ FLUID STORYTELLING ODYSSEY (DESKTOP 3B) + CLASSIC LEFT TIMELINE RAIL (MOBILE 2B) ░░ -->
    <section id="dhs-odyssey-section" class="relative py-14 sm:py-20 md:py-28 bg-gradient-to-b from-white via-[#F8FAFC] to-white overflow-x-clip">
        {{-- Soft Ambient Background Orbs --}}
        <div class="pointer-events-none absolute top-24 -left-32 w-[480px] h-[480px] rounded-full bg-[#0F2440]/[0.03] blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-24 -right-32 w-[480px] h-[480px] rounded-full bg-primary/[0.04] blur-3xl"></div>

        <div class="max-w-[1240px] mx-auto px-5 sm:px-8 md:px-14 relative z-10">
            {{-- Editorial Section Header --}}
            <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-12" data-reveal="fade-up">
                <span class="inline-flex items-center gap-2 text-[0.68rem] sm:text-[0.7rem] uppercase tracking-[0.18em] sm:tracking-[0.2em] font-semibold text-primary mb-2.5 sm:mb-3">
                    <span class="w-5 sm:w-6 h-[1.5px] bg-primary rounded-full"></span>
                    <span data-id="{{ $timelineSectionLabel }}" data-en="Our Journey">{{ $timelineSectionLabel }}</span>
                    <span class="w-5 sm:w-6 h-[1.5px] bg-primary rounded-full"></span>
                </span>
                <h2 class="text-[26px] sm:text-[40px] md:text-[50px] leading-[1.18] sm:leading-[1.15] font-semibold font-serif text-dhs-darknavy mb-3 sm:mb-4">
                    <span data-id="{{ $timelineSectionTitle }}" data-en="History &amp; Milestones">{{ $timelineSectionTitle }}</span>
                </h2>
                <p class="text-[13.5px] sm:text-base text-muted-light leading-relaxed">
                    {{ $timelineSectionSubtitle }}
                </p>
            </div>

            {{-- Main Image-to-Image Storytelling Stage (Desktop 3B S-Curve / Mobile 2B Left Rail) --}}
            <div id="dhs-odyssey-stage" class="relative pt-2 sm:pt-4 pb-4 sm:pb-8">
                {{-- Desktop-Only Dynamic Clean Solid S-Curve Connectors Between Milestone Images --}}
                <svg id="dhs-odyssey-svg"
                     class="hidden md:block pointer-events-none absolute inset-0 w-full h-full z-30 overflow-visible"
                     aria-hidden="true">
                    <defs>
                        <linearGradient id="dhsOdysseyRibbonGrad" gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="0" y2="1200">
                            <stop offset="0%" stop-color="#0F2440" />
                            <stop offset="50%" stop-color="#C53030" />
                            <stop offset="100%" stop-color="#0F2440" />
                        </linearGradient>
                        <filter id="dhsOdysseyCometGlow" x="-80%" y="-80%" width="260%" height="260%">
                            <feGaussianBlur stdDeviation="5" result="blur" />
                            <feMerge>
                                <feMergeNode in="blur" />
                                <feMergeNode in="SourceGraphic" />
                            </feMerge>
                        </filter>
                    </defs>

                    {{-- Clean Solid Guide Curves (Gambar 1 -> 2 -> 3, Zero Corak) --}}
                    <g id="dhs-odyssey-guides"></g>

                    {{-- Clean Solid Drawn Progress Curves --}}
                    <g id="dhs-odyssey-draws"></g>

                    {{-- Clean Docking Nodes on Image Edges --}}
                    <g id="dhs-odyssey-nodes"></g>

                    {{-- Soft Travelling Light Point Along Active Bridge --}}
                    <g id="dhs-odyssey-comet" style="opacity:0; transition: opacity 0.35s ease;">
                        <circle id="dhs-odyssey-comet-halo" cx="0" cy="0" r="13" fill="rgba(197, 48, 48, 0.2)" />
                        <circle id="dhs-odyssey-comet-core" cx="0" cy="0" r="5" fill="#C53030" stroke="#FFFFFF" stroke-width="2" filter="url(#dhsOdysseyCometGlow)" />
                    </g>
                </svg>

                {{-- Milestone Story Chapters: Left Timeline Rail on Mobile (Opsi 2B), Alternating Stage on Desktop --}}
                <div class="relative z-20 space-y-6 sm:space-y-8 md:space-y-44 pl-6 sm:pl-8 md:pl-0 before:content-[''] before:absolute before:left-[7px] sm:before:left-[9px] before:top-5 before:bottom-5 before:w-[2px] before:bg-gradient-to-b before:from-[#0F2440]/25 before:via-primary/55 before:to-[#0F2440]/25 md:before:hidden">
                    @foreach($timelineStages as $idx => $m)
                        @php
                            $isEven = ($idx % 2 === 0);
                            $numDigits = preg_replace('/[^0-9]/', '', (string) ($m['stat_val'] ?? ''));
                            $hasAnimCounter = strlen($numDigits) >= 3;
                        @endphp
                        <article class="dhs-odyssey-chapter group relative"
                                 data-chapter-index="{{ $idx }}">

                            {{-- Mobile Classic Left Timeline Node (Opsi 2B) --}}
                            <span class="md:hidden absolute -left-[24px] sm:-left-[30px] top-5 w-4 h-4 rounded-full bg-primary border-[3px] border-white shadow-[0_0_0_3px_rgba(197,48,48,0.18)] z-20" aria-hidden="true"></span>

                            {{-- Giant Floating Parallax Watermark Year (Desktop Only so Mobile stays clean) --}}
                            <div class="dhs-odyssey-watermark hidden md:block {{ $isEven ? 'md:right-4' : 'md:left-4' }}" aria-hidden="true">
                                {{ $m['year'] }}
                            </div>

                            <div class="rounded-2xl bg-white border border-slate-200/90 p-4 sm:p-5 shadow-[0_12px_30px_-16px_rgba(15,36,64,0.16)] md:rounded-none md:bg-transparent md:border-0 md:p-0 md:shadow-none grid grid-cols-1 md:grid-cols-12 gap-4 sm:gap-5 md:gap-14 lg:gap-20 items-center relative">
                                {{-- Mobile In-Card Year & Stat Header (Opsi 2B — No Dangling Stat Pill Outside Image) --}}
                                <div class="flex md:hidden items-center justify-between gap-2 pb-2.5 border-b border-slate-100">
                                    <div class="flex items-center gap-2">
                                        <span class="font-serif text-2xl font-bold text-dhs-darknavy leading-none">{{ $m['year'] }}</span>
                                        <span class="px-2 py-0.5 rounded bg-primary/10 text-primary font-mono text-[10.5px] font-bold">0{{ $idx + 1 }}</span>
                                    </div>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-dhs-darknavy text-white text-[10.5px] font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-400 shrink-0"></span>
                                        <span>{{ $m['stat_val'] }} &middot; {{ $m['stat_label'] }}</span>
                                    </span>
                                </div>

                                {{-- Visual Side: Interactive 3D Magnetic Photo Frame + Desktop Outer-Corner Capsule --}}
                                <div class="md:col-span-6 {{ $isEven ? 'md:order-1 md:pr-4' : 'md:order-2 md:pl-4' }}">
                                    <div class="dhs-odyssey-photo-wrap relative mx-auto max-w-[510px]">
                                        <div class="dhs-odyssey-tilt dhs-lightbox-trigger relative rounded-2xl md:rounded-3xl overflow-hidden aspect-[16/10] bg-dhs-darknavy border border-slate-200/60 md:border-white/80 shadow-md md:shadow-[0_26px_60px_-20px_rgba(15,36,64,0.28)] cursor-pointer"
                                             data-lightbox-src="{{ $m['image'] }}"
                                             data-lightbox-caption="{{ $m['year'] }} — {{ $m['title'] }} ({{ $m['hub'] }})">

                                            <img src="{{ $m['image'] }}"
                                                 alt="{{ $m['year'] }} — {{ $m['title'] }}"
                                                 loading="lazy"
                                                 class="dhs-odyssey-img w-full h-full object-cover" />

                                            {{-- Soft Specular Interactive Light Glare --}}
                                            <div class="dhs-odyssey-glare" aria-hidden="true"></div>

                                            {{-- Subtle Editorial Bottom Gradient --}}
                                            <div class="absolute inset-0 bg-gradient-to-t from-[#0F2440]/80 via-[#0F2440]/15 to-transparent pointer-events-none"></div>

                                            {{-- Top-Left Era Badge & Top-Right Zoom Trigger --}}
                                            <div class="absolute top-3 left-3 right-3 md:top-4 md:left-4 md:right-4 flex items-center justify-between gap-2 pointer-events-none">
                                                <span class="px-2.5 py-1 md:px-3 rounded-full bg-[#0F2440]/70 backdrop-blur-md border border-white/25 text-white text-[9.5px] md:text-[10px] font-bold uppercase tracking-[0.14em] md:tracking-[0.16em]">
                                                    {{ $m['badge'] }}
                                                </span>
                                                <span class="w-8 h-8 md:w-9 md:h-9 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-white flex items-center justify-center opacity-85 group-hover:opacity-100 group-hover:scale-110 transition-all duration-300">
                                                    <span class="material-icons text-sm md:text-base">zoom_in</span>
                                                </span>
                                            </div>

                                            {{-- Bottom Location Hub Caption --}}
                                            <div class="absolute bottom-3 left-3.5 right-3.5 md:bottom-4 md:left-5 md:right-5 flex items-center gap-1.5 md:gap-2 text-white/95 text-[11px] md:text-xs font-medium pointer-events-none">
                                                <span class="material-icons text-sm text-red-400">place</span>
                                                <span class="truncate">{{ $m['hub'] }}</span>
                                            </div>
                                        </div>

                                        {{-- Desktop-Only Outer-Corner Floating Frosted Glass Stat Capsule --}}
                                        <div class="dhs-odyssey-stat-pill hidden md:block {{ $isEven ? 'md:-left-4' : 'md:-right-4' }} -bottom-5">
                                            <div class="flex items-center gap-3">
                                                <span class="w-2 h-2 rounded-full bg-red-400 animate-pulse shrink-0"></span>
                                                <div>
                                                    <div class="font-serif text-lg sm:text-xl font-bold text-white leading-none"
                                                         @if($hasAnimCounter) data-odyssey-stat="{{ $m['stat_val'] }}" @endif>
                                                        {{ $m['stat_val'] }}
                                                    </div>
                                                    <div class="text-[10px] uppercase tracking-wider text-white/75 font-semibold mt-1">
                                                        {{ $m['stat_label'] }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Narrative Story Side: Crisp In-Card Copy on Mobile, Flowing Editorial Chapter on Desktop --}}
                                <div class="dhs-odyssey-narrative md:col-span-6 {{ $isEven ? 'md:order-2 md:pl-6 text-left' : 'md:order-1 md:pr-6 md:text-right text-left' }}">
                                    <div class="inline-flex items-center gap-2 mb-2 md:mb-3 {{ !$isEven ? 'md:flex-row-reverse' : '' }}">
                                        <span class="hidden md:inline-block px-2.5 py-0.5 rounded-md bg-primary/10 text-primary font-mono text-xs font-bold">
                                            0{{ $idx + 1 }}
                                        </span>
                                        <span class="text-[10.5px] sm:text-[11px] uppercase tracking-[0.16em] md:tracking-[0.18em] font-bold text-primary">
                                            {{ $m['phase'] }}
                                        </span>
                                    </div>

                                    <div class="hidden md:block font-serif text-4xl sm:text-5xl font-bold text-dhs-darknavy/90 leading-none mb-3 tracking-tight">
                                        {{ $m['year'] }}
                                    </div>

                                    <h3 class="text-lg sm:text-2xl md:text-[28px] font-serif font-bold text-dhs-darknavy leading-[1.3] md:leading-[1.28] mb-2.5 md:mb-4">
                                        {{ $m['title'] }}
                                    </h3>

                                    <p class="text-[13.5px] sm:text-[15.5px] text-slate-600 leading-[1.72] md:leading-[1.78] mb-3.5 md:mb-5">
                                        {{ $m['desc'] }}
                                    </p>

                                    @if(!empty($m['quote']))
                                        <blockquote class="dhs-odyssey-quote block md:inline-block max-w-lg rounded-xl md:rounded-2xl bg-slate-50/90 md:bg-white/90 border border-slate-200/80 px-3.5 py-2.5 md:px-5 md:py-3.5 shadow-2xs md:shadow-xs text-left">
                                            <p class="font-serif italic text-xs sm:text-[13.5px] text-dhs-darknavy/85 leading-relaxed">
                                                <span class="text-primary font-bold mr-1">&ldquo;</span>{{ $m['quote'] }}<span class="text-primary font-bold ml-1">&rdquo;</span>
                                            </p>
                                        </blockquote>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Chapter Container & Giant Watermark */
        .dhs-odyssey-chapter {
            position: relative;
            transition: opacity 0.5s ease;
        }
        .dhs-odyssey-watermark {
            position: absolute;
            top: 50%;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(5.5rem, 13vw, 10.5rem);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.03em;
            color: rgba(15, 36, 64, 0.05);
            pointer-events: none;
            user-select: none;
            z-index: 0;
            will-change: transform;
        }

        /* 3D Magnetic Photo Frame */
        .dhs-odyssey-photo-wrap {
            perspective: 1100px;
        }
        .dhs-odyssey-tilt {
            transform-style: preserve-3d;
            will-change: transform;
            transition: box-shadow 0.55s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.45s ease;
        }
        .dhs-odyssey-tilt:hover {
            box-shadow: 0 32px 68px -18px rgba(15, 36, 64, 0.36);
            border-color: rgba(197, 48, 48, 0.35);
        }
        .dhs-odyssey-img {
            transition: transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .dhs-odyssey-tilt:hover .dhs-odyssey-img {
            transform: scale(1.05);
        }
        .dhs-odyssey-glare {
            position: absolute;
            inset: 0;
            pointer-events: none;
            background: radial-gradient(circle at var(--gx, 50%) var(--gy, 50%), rgba(255, 255, 255, 0.28) 0%, transparent 58%);
            opacity: var(--go, 0);
            transition: opacity 0.35s ease;
            mix-blend-mode: overlay;
        }

        /* Floating Frosted Glass Stat Capsule */
        .dhs-odyssey-stat-pill {
            position: absolute;
            z-index: 20;
            padding: 11px 18px;
            border-radius: 18px;
            background: rgba(15, 36, 64, 0.9);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.22);
            box-shadow: 0 18px 38px -12px rgba(15, 36, 64, 0.48);
            will-change: transform;
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .dhs-odyssey-chapter:hover .dhs-odyssey-stat-pill {
            border-color: rgba(248, 113, 113, 0.5);
        }

        .dhs-odyssey-quote {
            border-left: 3px solid #C53030;
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.45s ease;
        }
        .dhs-odyssey-chapter:hover .dhs-odyssey-quote {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px -12px rgba(15, 36, 64, 0.14);
        }

        /* Clean Docking Node on Image Frame */
        .dhs-odyssey-node {
            cursor: pointer;
            pointer-events: auto;
        }

        @media (prefers-reduced-motion: reduce) {
            .dhs-odyssey-chapter,
            .dhs-odyssey-narrative,
            .dhs-odyssey-tilt,
            .dhs-odyssey-stat-pill {
                filter: none !important;
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>

    <script>
    (function () {
        function initOdysseyStory() {
            var section = document.getElementById('dhs-odyssey-section');
            var stage = document.getElementById('dhs-odyssey-stage');
            var svg = document.getElementById('dhs-odyssey-svg');
            if (!section || !stage || !svg || section.dataset.odysseyInit === '1') return;
            section.dataset.odysseyInit = '1';

            var ribbonGrad = document.getElementById('dhsOdysseyRibbonGrad');
            var guidesGroup = document.getElementById('dhs-odyssey-guides');
            var drawsGroup = document.getElementById('dhs-odyssey-draws');
            var nodesGroup = document.getElementById('dhs-odyssey-nodes');
            var cometWrap = document.getElementById('dhs-odyssey-comet');
            var cometHalo = document.getElementById('dhs-odyssey-comet-halo');
            var cometCore = document.getElementById('dhs-odyssey-comet-core');

            var chapters = Array.prototype.slice.call(stage.querySelectorAll('.dhs-odyssey-chapter'));
            if (!chapters.length) return;

            var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var bridges = [];
            var hoveredIdx = -1;
            var rafRunning = false;

            // Transform-immune layout box relative to stage
            function getRelativeBox(el, root) {
                var x = 0;
                var y = 0;
                var cur = el;
                while (cur && cur !== root && cur !== document.body) {
                    x += cur.offsetLeft || 0;
                    y += cur.offsetTop || 0;
                    cur = cur.offsetParent;
                }
                return {
                    left: x,
                    top: y,
                    width: el.offsetWidth || 0,
                    height: el.offsetHeight || 0
                };
            }

            function scrollToChapter(idx) {
                var ch = chapters[idx];
                if (!ch) return;
                var rect = ch.getBoundingClientRect();
                var targetTop = window.scrollY + rect.top - (window.innerHeight * 0.24);
                window.scrollTo({ top: Math.max(0, targetTop), behavior: 'smooth' });
            }

            function makeDockNode(x, y, chapterIdx) {
                var g = document.createElementNS('http://www.w3.org/2000/svg', 'g');
                g.setAttribute('class', 'dhs-odyssey-node');

                var outer = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
                outer.setAttribute('cx', x.toFixed(1));
                outer.setAttribute('cy', y.toFixed(1));
                outer.setAttribute('r', '5.5');
                outer.setAttribute('fill', '#FFFFFF');
                outer.setAttribute('stroke', '#CBD5E1');
                outer.setAttribute('stroke-width', '2.5');

                g.appendChild(outer);
                g.addEventListener('click', function () {
                    scrollToChapter(chapterIdx);
                });
                nodesGroup.appendChild(g);
                return outer;
            }

            // 1. Build clean solid S-curve connectors directly from Gambar 1 -> Gambar 2 -> Gambar 3
            function buildCurveGeometry() {
                var w = stage.clientWidth || 1000;
                var h = stage.offsetHeight || 900;
                var isDesktop = window.innerWidth >= 768;
                svg.setAttribute('viewBox', '0 0 ' + w + ' ' + h);
                if (ribbonGrad) {
                    ribbonGrad.setAttribute('x2', String(w));
                    ribbonGrad.setAttribute('y2', String(h));
                }

                var prevProgress = bridges.map(function (b) { return b.smoothP; });
                bridges = [];
                guidesGroup.innerHTML = '';
                drawsGroup.innerHTML = '';
                nodesGroup.innerHTML = '';

                // On mobile (< 768px), Opsi 2B Classic Left Timeline Rail is active — skip SVG curve drawing
                if (!isDesktop) {
                    if (cometWrap) cometWrap.style.opacity = '0';
                    return;
                }

                for (var i = 0; i < chapters.length - 1; i++) {
                    var chA = chapters[i];
                    var chB = chapters[i + 1];
                    var photoA = chA.querySelector('.dhs-odyssey-tilt');
                    var photoB = chB.querySelector('.dhs-odyssey-tilt');
                    if (!photoA || !photoB) continue;

                    var boxA = getRelativeBox(photoA, stage);
                    var boxB = getRelativeBox(photoB, stage);
                    var rowA = getRelativeBox(chA, stage);
                    var rowB = getRelativeBox(chB, stage);

                    var x0, y0, x1, y1, d;
                    if (isDesktop) {
                        // Bottom-center of Gambar i -> graceful wide S-curve across open valley -> Top-center of Gambar i+1
                        x0 = boxA.left + boxA.width * 0.5;
                        y0 = boxA.top + boxA.height;
                        x1 = boxB.left + boxB.width * 0.5;
                        y1 = boxB.top;

                        var valleyTop = Math.max(y0 + 24, rowA.top + rowA.height + 8);
                        var valleyBot = Math.min(y1 - 24, rowB.top - 8);
                        var midY = valleyBot > valleyTop ? (valleyTop + valleyBot) * 0.5 : (y0 + y1) * 0.5;

                        d = 'M ' + x0.toFixed(1) + ' ' + y0.toFixed(1)
                          + ' C ' + x0.toFixed(1) + ' ' + midY.toFixed(1) + ', '
                                  + x1.toFixed(1) + ' ' + midY.toFixed(1) + ', '
                                  + x1.toFixed(1) + ' ' + y1.toFixed(1);
                    } else {
                        // Mobile: left-side of Gambar i -> clean curve along left margin -> left-side of Gambar i+1
                        x0 = boxA.left;
                        y0 = boxA.top + boxA.height * 0.84;
                        x1 = boxB.left;
                        y1 = boxB.top + boxB.height * 0.16;
                        var gutterX = 8;

                        d = 'M ' + x0.toFixed(1) + ' ' + y0.toFixed(1)
                          + ' C ' + gutterX.toFixed(1) + ' ' + (y0 + 34).toFixed(1) + ', '
                                  + gutterX.toFixed(1) + ' ' + (y1 - 34).toFixed(1) + ', '
                                  + x1.toFixed(1) + ' ' + y1.toFixed(1);
                    }

                    // Clean solid guide path (no pattern / no dashes)
                    var guide = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                    guide.setAttribute('d', d);
                    guide.setAttribute('fill', 'none');
                    guide.setAttribute('stroke', 'rgba(15, 36, 64, 0.13)');
                    guide.setAttribute('stroke-width', '2');
                    guide.setAttribute('stroke-linecap', 'round');
                    guidesGroup.appendChild(guide);

                    // Clean solid drawn progress path (no pattern / no corak)
                    var draw = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                    draw.setAttribute('d', d);
                    draw.setAttribute('fill', 'none');
                    draw.setAttribute('stroke', 'url(#dhsOdysseyRibbonGrad)');
                    draw.setAttribute('stroke-width', '3');
                    draw.setAttribute('stroke-linecap', 'round');
                    drawsGroup.appendChild(draw);

                    var len = draw.getTotalLength() || 1;
                    draw.style.strokeDasharray = len.toFixed(1);
                    var initP = prefersReduced ? 1 : (typeof prevProgress[i] === 'number' ? prevProgress[i] : 0);
                    draw.style.strokeDashoffset = (len * (1 - initP)).toFixed(1);

                    var startDot = makeDockNode(x0, y0, i);
                    var endDot = makeDockNode(x1, y1, i + 1);

                    bridges.push({
                        draw: draw,
                        len: len,
                        y0: y0,
                        y1: y1,
                        startDot: startDot,
                        endDot: endDot,
                        targetP: initP,
                        smoothP: initP
                    });
                }
            }

            function computeTargetProgress() {
                var rect = stage.getBoundingClientRect();
                var vh = window.innerHeight || 800;
                // Story reading horizon inside stage coordinates
                var triggerY = vh * 0.62 - rect.top;

                bridges.forEach(function (b) {
                    var midB = (b.y0 + b.y1) * 0.5;
                    var span = Math.max(280, (b.y1 - b.y0) * 1.55);
                    var raw = (triggerY - (midB - span * 0.5)) / span;
                    b.targetP = Math.max(0, Math.min(1, raw));
                });
            }

            // Optional stat number gentle roll-up when first illuminated
            function triggerStatRoll(ch) {
                var statEl = ch.querySelector('[data-odyssey-stat]');
                if (!statEl || statEl.dataset.rolled === '1') return;
                statEl.dataset.rolled = '1';
                var raw = statEl.getAttribute('data-odyssey-stat') || '';
                var digits = parseInt(raw.replace(/[^0-9]/g, ''), 10);
                if (!digits || digits < 100) return;
                var suffix = raw.replace(/[0-9.,]/g, '');
                var startT = null;
                var dur = 1300;
                function stepNum(ts) {
                    if (!startT) startT = ts;
                    var p = Math.min(1, (ts - startT) / dur);
                    var ease = 1 - Math.pow(1 - p, 3);
                    statEl.textContent = Math.round(digits * ease).toLocaleString('id-ID') + suffix;
                    if (p < 1) window.requestAnimationFrame(stepNum);
                    else statEl.textContent = raw;
                }
                window.requestAnimationFrame(stepNum);
            }

            // 2. Ultra-Soft 60fps Interpolated Render Loop
            function renderFrame() {
                var stillMoving = false;
                var activeTip = null;

                bridges.forEach(function (b) {
                    b.smoothP += (b.targetP - b.smoothP) * 0.065;
                    if (Math.abs(b.targetP - b.smoothP) > 0.0005) {
                        stillMoving = true;
                    }

                    var offset = b.len * (1 - b.smoothP);
                    b.draw.style.strokeDashoffset = offset.toFixed(1);

                    b.startDot.setAttribute('stroke', b.smoothP > 0.02 ? '#0F2440' : '#CBD5E1');
                    b.endDot.setAttribute('stroke', b.smoothP > 0.96 ? '#C53030' : '#CBD5E1');

                    if (b.smoothP > 0.015 && b.smoothP < 0.992) {
                        activeTip = b.draw.getPointAtLength(b.len * b.smoothP);
                    }
                });

                if (cometWrap) {
                    if (activeTip) {
                        var cx = activeTip.x.toFixed(1);
                        var cy = activeTip.y.toFixed(1);
                        cometHalo.setAttribute('cx', cx);
                        cometHalo.setAttribute('cy', cy);
                        cometCore.setAttribute('cx', cx);
                        cometCore.setAttribute('cy', cy);
                        cometWrap.style.opacity = '1';
                    } else {
                        cometWrap.style.opacity = '0';
                    }
                }

                var vh = window.innerHeight || 800;
                var isDesktop = window.innerWidth >= 768;

                chapters.forEach(function (ch, i) {
                    var wm = ch.querySelector('.dhs-odyssey-watermark');
                    var statPill = ch.querySelector('.dhs-odyssey-stat-pill');
                    var narrative = ch.querySelector('.dhs-odyssey-narrative');

                    // Mobile (< 768px, Opsi 2B): keep 100% crisp opacity & zero blur so timeline cards read cleanly
                    if (!isDesktop) {
                        ch.style.opacity = '1';
                        if (narrative) {
                            narrative.style.filter = 'none';
                            narrative.style.transform = 'none';
                        }
                        if (statPill) statPill.style.transform = '';
                        return;
                    }

                    var rect = ch.getBoundingClientRect();
                    var centerDist = (rect.top + rect.height * 0.5 - vh * 0.5) / vh;
                    var closeness = Math.max(0, 1 - Math.abs(centerDist) * 1.65);

                    var isHovered = (hoveredIdx === i);
                    var baseFocus = centerDist < 0
                        ? Math.max(0.78, closeness)
                        : Math.max(0.34, Math.min(1, 0.3 + closeness * 0.88));
                    var focus = isHovered ? 1 : baseFocus;

                    if (focus > 0.72) triggerStatRoll(ch);

                    ch.style.opacity = focus.toFixed(3);

                    if (wm) {
                        var wmShift = centerDist * -68;
                        wm.style.transform = 'translate3d(0, calc(-50% + ' + wmShift.toFixed(1) + 'px), 0)';
                    }

                    if (narrative) {
                        var blurPx = isHovered ? 0 : Math.max(0, (1 - focus) * 2.6);
                        var liftY = isHovered ? 0 : ((1 - focus) * 20);
                        narrative.style.filter = blurPx > 0.08 ? ('blur(' + blurPx.toFixed(2) + 'px)') : 'none';
                        narrative.style.transform = 'translate3d(0, ' + liftY.toFixed(1) + 'px, 0)';
                    }

                    if (statPill) {
                        var pillY = centerDist * -26;
                        statPill.style.transform = 'translate3d(0, ' + pillY.toFixed(1) + 'px, 0)';
                    }
                });

                if (stillMoving || hoveredIdx !== -1) {
                    window.requestAnimationFrame(renderFrame);
                } else {
                    rafRunning = false;
                }
            }

            function wakeLoop() {
                computeTargetProgress();
                if (!rafRunning && !prefersReduced) {
                    rafRunning = true;
                    window.requestAnimationFrame(renderFrame);
                }
            }

            // 3. Interactive Hover Focus & 3D Magnetic Photo Tilt
            chapters.forEach(function (ch, idx) {
                ch.addEventListener('mouseenter', function () {
                    hoveredIdx = idx;
                    wakeLoop();
                });
                ch.addEventListener('mouseleave', function () {
                    hoveredIdx = -1;
                    wakeLoop();
                });

                var tilt = ch.querySelector('.dhs-odyssey-tilt');
                if (tilt && !prefersReduced) {
                    tilt.addEventListener('mousemove', function (e) {
                        if (window.innerWidth < 768) return;
                        var r = tilt.getBoundingClientRect();
                        var x = e.clientX - r.left;
                        var y = e.clientY - r.top;
                        var rx = ((y - r.height * 0.5) / (r.height * 0.5)) * -4.2;
                        var ry = ((x - r.width * 0.5) / (r.width * 0.5)) * 4.2;
                        tilt.style.transform = 'perspective(1100px) rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg) scale(1.012)';
                        tilt.style.setProperty('--gx', ((x / r.width) * 100).toFixed(1) + '%');
                        tilt.style.setProperty('--gy', ((y / r.height) * 100).toFixed(1) + '%');
                        tilt.style.setProperty('--go', '1');
                    });
                    tilt.addEventListener('mouseleave', function () {
                        tilt.style.transform = '';
                        tilt.style.setProperty('--go', '0');
                        wakeLoop();
                    });
                }
            });

            buildCurveGeometry();
            computeTargetProgress();
            bridges.forEach(function (b) { b.smoothP = b.targetP; });
            if (!prefersReduced) {
                renderFrame();
            }

            window.addEventListener('scroll', wakeLoop, { passive: true });
            var resTimer = null;
            window.addEventListener('resize', function () {
                clearTimeout(resTimer);
                resTimer = setTimeout(function () {
                    buildCurveGeometry();
                    wakeLoop();
                }, 140);
            }, { passive: true });
            window.addEventListener('load', function () {
                buildCurveGeometry();
                wakeLoop();
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initOdysseyStory);
        } else {
            initOdysseyStory();
        }
    })();
    </script>


    <!-- Pesan Direktur Section -->
    <section class="bg-white py-14 sm:py-20 md:py-24 px-5 md:px-16 overflow-hidden border-t border-slate-100">
        <div class="max-w-[1280px] mx-auto grid grid-cols-1 md:grid-cols-3 gap-7 sm:gap-10 md:gap-12 items-center">
            <div class="dhs-parallax-layer md:col-span-1" data-parallax="18">
                <div class="relative rounded-2xl overflow-hidden shadow-xl border border-slate-200/80 aspect-[4/3] md:aspect-auto max-h-[300px] sm:max-h-[360px] md:max-h-none" data-reveal="fade-up">
                    <img class="dhs-img-parallax w-full h-full md:h-auto object-cover" data-img-parallax="24" alt="{{ $leaderTeam[0]['name'] ?? 'Direktur DHS' }}"
                        src="{{ $directorPhoto }}">
                </div>
            </div>
            <div class="dhs-parallax-layer md:col-span-2" data-parallax="-14">
                <div class="text-text-light" data-reveal="fade-up" data-delay="140">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#0F2440]/[0.05] border border-[#0F2440]/10 mb-4 sm:mb-5">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                        <span class="text-[0.68rem] uppercase tracking-[0.16em] font-semibold text-dhs-darknavy leading-none" data-id="{{ $directorLabel }}" data-en="WELCOME MESSAGE">{{ $directorLabel }}</span>
                    </div>
                    <h2 class="text-2xl sm:text-[36px] font-semibold font-serif text-dhs-darknavy mb-4 sm:mb-6"><span data-id="{{ $directorTitle }}" data-en="Director's Message">{{ $directorTitle }}</span></h2>
                    <div class="text-[15px] sm:text-base text-muted-light leading-relaxed space-y-4">
                        @if($directorP1)
                        <p><span data-id="{{ $directorP1 }}" data-en="{{ $directorP1 }}">{{ $directorP1 }}</span></p>
                        @endif
                        @if($directorP2)
                        <p><span data-id="{{ $directorP2 }}" data-en="{{ $directorP2 }}">{{ $directorP2 }}</span></p>
                        @endif
                        <p class="font-bold text-primary pt-4 border-t border-slate-200/80">Salam Excellent!<br><span class="text-dhs-darknavy">— {{ $leaderTeam[0]['name'] ?? 'Direktur DHS' }} (<span data-id="Direktur" data-en="Director">Direktur</span>)</span></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tim Kepemimpinan -->
    <section class="bg-white py-14 sm:py-20 md:py-24 border-t border-slate-100">
        <div class="px-5 md:px-16 max-w-[1280px] mx-auto">
            <div class="text-center mb-9 sm:mb-14" data-reveal="fade-up">
                <span class="text-[0.7rem] uppercase tracking-[0.15em] font-semibold text-primary mb-3 sm:mb-4 block">
                    <span data-id="Orang-Orang di Balik DHS" data-en="The People Behind DHS">Orang-Orang di Balik DHS</span>
                </span>
                <h2 class="text-[28px] sm:text-[40px] md:text-[48px] leading-[1.2] font-semibold font-serif text-dhs-darknavy">
                    <span data-id="Tim Kepemimpinan" data-en="Leadership Team">Tim Kepemimpinan</span>
                </h2>
            </div>

            @php
                $count = count($leaderTeam);
                $gridClass = match(true) {
                    $count === 1 => 'grid grid-cols-1 justify-items-center',
                    $count === 2 => 'grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 max-w-2xl mx-auto',
                    default      => 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8',
                };
            @endphp

            <div class="{{ $gridClass }}">
                @foreach($leaderTeam as $i => $member)
                @php
                    $mName  = $member['name']  ?? '';
                    $mTitle = $member['title'] ?? '';
                    $mBio   = $member['bio']   ?? '';
                    $mPhoto = !empty($member['photo']) ? $member['photo'] : $directorPhoto;
                @endphp
                <div class="group text-center bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-400 {{ $count === 1 ? 'mx-auto max-w-sm w-full' : '' }}" data-reveal="zoom-in" data-delay="{{ $i * 100 }}">
                    <div class="relative overflow-hidden rounded-xl mb-4 sm:mb-6 aspect-square max-w-[210px] sm:max-w-[280px] mx-auto border border-slate-100">
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            alt="{{ $mName }}"
                            src="{{ $mPhoto }}">
                    </div>
                    <h3 class="text-lg sm:text-[20px] font-semibold font-serif text-dhs-darknavy mb-1">{{ $mName }}</h3>
                    <p class="text-[0.68rem] sm:text-[0.7rem] uppercase tracking-[0.15em] font-semibold text-primary mb-2.5 sm:mb-3"><span data-id="{{ $mTitle }}" data-en="{{ $mTitle }}">{{ $mTitle }}</span></p>
                    <p class="text-[13.5px] sm:text-sm text-muted-light leading-relaxed"><span data-id="{{ $mBio }}" data-en="{{ $mBio }}">{{ $mBio }}</span></p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Partnership & Mitra Section — Architectural Sheet + Frosted Glass (Synced with Beranda) -->
    @php
        $renderCard = function($item) {
            $name = e(is_array($item) ? ($item['name'] ?? '') : ($item->name ?? ''));
            $logo = is_array($item) ? ($item['logo_url'] ?? '') : ($item->logo_url ?? '');
            $type = is_array($item) ? ($item['partner_group'] ?? '') : ($item->partner_group ?? '');
            $typeLabel = $type === 'partnership' ? 'Mitra Internasional' : 'Mitra Industri';

            $out = '<div class="dhs-glass-card bg-white/[0.07] hover:bg-white/[0.13] backdrop-blur-md border border-white/15 hover:border-white/35 shadow-[0_14px_34px_-14px_rgba(0,0,0,0.45)] hover:-translate-y-1.5 transition-all duration-400 flex flex-col items-center justify-between w-44 h-32 sm:w-56 sm:h-40 p-3 sm:p-3.5 cursor-pointer select-none shrink-0 rounded-2xl gap-2 sm:gap-2.5 group relative overflow-hidden">';
            $out .= '<div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-primary to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-400"></div>';
            $out .= '<div class="flex items-center justify-center w-full h-14 sm:h-20 px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl bg-white/95 shadow-xs flex-shrink-0 transition-transform duration-400 group-hover:scale-[1.03]">';
            if (!empty($logo)) {
                $out .= '<img src="' . e($logo) . '" alt="' . $name . '" class="max-w-full max-h-full object-contain transition-all duration-400" loading="lazy">';
            } else {
                $out .= '<div class="w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-slate-100 flex items-center justify-center"><span class="material-icons text-slate-400 text-xl sm:text-2xl">business</span></div>';
            }
            $out .= '</div>';
            $out .= '<div class="text-center w-full pt-0.5">';
            $out .= '<div class="font-sans text-[0.7rem] sm:text-[0.74rem] font-bold tracking-wide text-white line-clamp-1 leading-tight group-hover:text-red-300 transition-colors">' . $name . '</div>';
            $out .= '<span class="text-[0.58rem] sm:text-[0.6rem] text-white/65 uppercase tracking-wider block mt-0.5">' . $typeLabel . '</span>';
            $out .= '</div>';
            $out .= '</div>';
            return $out;
        };
        $marqueeItems = function($items) use ($renderCard) {
            $out = '';
            for ($i = 0; $i < 3; $i++) {
                foreach ($items as $item) {
                    $out .= $renderCard($item);
                }
            }
            return $out;
        };
        $mitraIndustri = ($partners ?? collect())->filter(fn($p) => $p->partner_group === 'mitra_industri')->values();
        $partnershipItems = ($partners ?? collect())->filter(fn($p) => $p->partner_group === 'partnership')->values();
    @endphp

    @if(($partners ?? collect())->count() > 0)
    <div class="dhs-sheet-stage bg-white">
        <section class="dhs-arch-sheet bg-dhs-darknavy py-12 sm:py-16 md:py-20 text-white" data-arch-sheet>
            <div class="dhs-scroll-seam dhs-scroll-seam-top" aria-hidden="true"><div class="dhs-scroll-seam-fill"></div></div>
            <div class="dhs-scroll-seam dhs-scroll-seam-bottom" aria-hidden="true"><div class="dhs-scroll-seam-fill"></div></div>
            <div class="dhs-scroll-seam-glow" aria-hidden="true"></div>
            <div class="home-ambient-a absolute -top-24 right-1/4 w-96 h-96 rounded-full bg-white/[0.04] blur-3xl pointer-events-none"></div>

            <div class="max-w-[1280px] mx-auto px-5 md:px-16 text-center mb-6 sm:mb-10 relative z-10">
                <span class="text-[0.7rem] uppercase tracking-[0.15em] font-semibold text-red-400 mb-3 sm:mb-4 block">
                    <span data-id="{{ $partnerLabel }}" data-en="Partnership &amp; Global Network">{{ $partnerLabel }}</span>
                </span>
                <h2 class="text-[26px] sm:text-[40px] md:text-[48px] leading-[1.2] font-semibold font-serif text-white mb-3.5 sm:mb-5" data-reveal="fade-up">
                    <span data-id="{{ $partnerTitle }}" data-en="Partnership Program">{{ $partnerTitle }}</span>
                </h2>
                <p class="text-[13.5px] sm:text-base text-white/75 max-w-3xl mx-auto leading-relaxed" data-reveal="fade-up" data-delay="100">
                    <span data-id="{{ $partnerDesc }}" data-en="DHS is fully committed to integrating vocational education with the global industry.">{{ $partnerDesc }}</span>
                </p>
            </div>

            <div class="space-y-4 sm:space-y-6 select-none relative z-10">
                {{-- Row 1: Mitra Industri — scroll left --}}
                @if($mitraIndustri->count() > 0)
                <div class="marquee-container relative flex overflow-hidden w-full">
                    <div class="marquee-track flex shrink-0 gap-4 sm:gap-8 py-3 sm:py-4 animate-marquee-left" data-direction="left">
                        {!! $marqueeItems($mitraIndustri) !!}
                    </div>
                </div>
                @endif
                {{-- Row 2: Partnership — scroll right --}}
                @if($partnershipItems->count() > 0)
                <div class="marquee-container relative flex overflow-hidden w-full">
                    <div class="marquee-track flex shrink-0 gap-4 sm:gap-8 py-3 sm:py-4 animate-marquee-right" data-direction="right">
                        {!! $marqueeItems($partnershipItems) !!}
                    </div>
                </div>
                @endif
            </div>
        </section>
    </div>
    @endif

    <style>
        @keyframes marquee-left {
            0%   { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        @keyframes marquee-right {
            0%   { transform: translateX(-50%); }
            100% { transform: translateX(0); }
        }
        .animate-marquee-left {
            animation: marquee-left var(--dur, 40s) linear infinite;
            will-change: transform;
            backface-visibility: hidden;
        }
        .animate-marquee-right {
            animation: marquee-right var(--dur, 40s) linear infinite;
            will-change: transform;
            backface-visibility: hidden;
        }
        .marquee-container:hover .animate-marquee-left,
        .marquee-container:hover .animate-marquee-right {
            animation-play-state: paused;
        }
    </style>
    <script>
    (function() {
        var PX_PER_SECOND = 80;
        function initMarquee() {
            document.querySelectorAll('.marquee-track').forEach(function(track) {
                var halfWidth = track.scrollWidth / 2;
                if (halfWidth > 0) {
                    var duration = halfWidth / PX_PER_SECOND;
                    track.style.setProperty('--dur', duration.toFixed(2) + 's');
                }
            });
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initMarquee);
        } else {
            initMarquee();
        }
        var resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(initMarquee, 200);
        });
    })();
    </script>

    <!-- CTA Section -->
    <section class="bg-[#F8FAFC] border-t border-slate-200/80 py-20 md:py-24 px-5 md:px-16">
        <div class="max-w-3xl mx-auto text-center" data-reveal="zoom-in">
            <h2 class="text-3xl sm:text-[40px] md:text-[48px] leading-[1.2] font-semibold font-serif text-dhs-darknavy mb-6">
                <span data-id="{{ $ctaTitle }}" data-en="Become Part of the DHS Family">{{ $ctaTitle }}</span>
            </h2>
            <p class="text-base sm:text-lg text-muted-light mb-10 leading-relaxed">
                <span data-id="{{ $ctaDesc }}" data-en="Join thousands of our alumni who have successfully built brilliant careers in the global hospitality industry.">{{ $ctaDesc }}</span>
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4" data-reveal="fade-up" data-delay="200">
                <a class="px-8 py-4 bg-primary text-white text-[0.7rem] uppercase tracking-[0.15em] font-semibold rounded-xl shadow-md hover:shadow-lg hover:bg-red-700 transition-all" href="{{ $ctaBtn1Url }}"><span data-id="{{ $ctaBtn1 }}" data-en="Explore Programs">{{ $ctaBtn1 }}</span></a>
                <a class="px-8 py-4 bg-white border border-dhs-darknavy/25 text-dhs-darknavy text-[0.7rem] uppercase tracking-[0.15em] font-semibold rounded-xl hover:bg-dhs-darknavy hover:text-white hover:border-dhs-darknavy transition-all" href="{{ $ctaBtn2Url }}"><span data-id="{{ $ctaBtn2 }}" data-en="Register Now">{{ $ctaBtn2 }}</span></a>
            </div>
        </div>
    </section>
@endsection