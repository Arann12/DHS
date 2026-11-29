@extends('layouts.app')

@section('title', 'FAQ — Denpasar Hotel School')
@section('meta_description', 'Jawaban lengkap seputar syarat pendaftaran, biaya pendidikan, program magang hotel & kapal pesiar, beasiswa, dan sertifikasi di Denpasar Hotel School.')
@section('og_image', '/image/hero_registration.jpg')

@push('styles')
<style>
    /* ════════════════════════════════════════════════════════════════
       INTERACTIVE BENTO KNOWLEDGE HUB — ELEVATED MOTION & UX
       Palette: DHS Navy (#0F2440 / #1A365D), Light Blue (#EBF4FF),
                DHS Red Accent (#C53030), Clean White (#FFFFFF / #F7FAFC)
    ════════════════════════════════════════════════════════════════ */

    /* 1. Bright Split-Canvas FAQ Hero + Crystal-Clear Glass Nav Adaptation */
    #main-nav.nav-transparent:not(.menu-open) {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.34) 0%, rgba(255, 255, 255, 0.14) 100%);
        border-bottom: 1px solid rgba(26, 54, 93, 0.10);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.65), 0 4px 18px rgba(15, 36, 64, 0.04);
    }
    #main-nav.nav-transparent:not(.menu-open) .nav-link,
    #main-nav.nav-transparent:not(.menu-open) .nav-logo {
        color: #0F2440;
        text-shadow: none;
        font-weight: 500;
    }
    #main-nav.nav-transparent:not(.menu-open) .nav-link-active {
        color: #0F2440;
        border-bottom: 2px solid #C53030;
        text-shadow: none;
    }
    #main-nav.nav-transparent:not(.menu-open) #mobile-menu-btn {
        background: rgba(15, 36, 64, 0.06);
        border-color: rgba(15, 36, 64, 0.16);
        color: #0F2440;
    }

    @keyframes faqPhotoFloat {
        0%, 100% { transform: translateY(0px); }
        50%      { transform: translateY(-8px); }
    }
    @keyframes faqBadgeFloatA {
        0%, 100% { transform: translateY(0px); }
        50%      { transform: translateY(-6px); }
    }
    @keyframes faqBadgeFloatB {
        0%, 100% { transform: translateY(0px); }
        50%      { transform: translateY(6px); }
    }
    .faq-hero-photo-frame {
        animation: faqPhotoFloat 9s ease-in-out infinite;
    }
    .faq-float-badge-a {
        animation: faqBadgeFloatA 6.5s ease-in-out infinite;
    }
    .faq-float-badge-b {
        animation: faqBadgeFloatB 7.5s ease-in-out infinite;
    }

    /* Subtle architectural dot matrix for light hero */
    .faq-hero-dots {
        background-image: radial-gradient(rgba(26, 54, 93, 0.12) 1px, transparent 1px);
        background-size: 24px 24px;
    }

    /* Hero Kinetic Masked Text Entrance */
    @keyframes heroRevealUp {
        0%   { opacity: 0; transform: translateY(24px); filter: blur(4px); }
        100% { opacity: 1; transform: translateY(0); filter: blur(0); }
    }
    .hero-stagger-1 { animation: heroRevealUp 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.06s both; }
    .hero-stagger-2 { animation: heroRevealUp 0.9s cubic-bezier(0.16, 1, 0.3, 1) 0.18s both; }
    .hero-stagger-3 { animation: heroRevealUp 0.9s cubic-bezier(0.16, 1, 0.3, 1) 0.3s both; }
    .hero-stagger-4 { animation: heroRevealUp 0.95s cubic-bezier(0.16, 1, 0.3, 1) 0.42s both; }
    .hero-stagger-visual { animation: heroRevealUp 1.05s cubic-bezier(0.16, 1, 0.3, 1) 0.25s both; }

    .bento-hero-grid {
        background-image:
            linear-gradient(to right, rgba(255, 255, 255, 0.05) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
        background-size: 48px 48px;
    }

    /* 2. Bento Topic Tile — 3D Tilt, Cursor Spotlight & Shimmer Sweep */
    .bento-perspective {
        perspective: 1100px;
    }
    .bento-tile {
        position: relative;
        overflow: hidden;
        --mx: 50%;
        --my: 50%;
        --rx: 0deg;
        --ry: 0deg;
        transform: rotateX(var(--rx)) rotateY(var(--ry)) translateZ(0);
        transform-style: preserve-3d;
        transition: transform 0.45s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.5s cubic-bezier(0.16, 1, 0.3, 1),
                    border-color 0.4s ease,
                    background-color 0.4s ease;
        will-change: transform;
    }
    .bento-tile.is-tilting {
        transition: transform 0.14s ease-out,
                    box-shadow 0.4s ease,
                    border-color 0.4s ease,
                    background-color 0.4s ease;
    }
    .bento-tile::before {
        content: '';
        position: absolute;
        inset: 0;
        pointer-events: none;
        opacity: 0;
        background: radial-gradient(380px circle at var(--mx) var(--my), rgba(26, 54, 93, 0.10), transparent 62%);
        transition: opacity 0.45s ease;
    }
    .bento-tile.bento-tile-navy::before {
        background: radial-gradient(400px circle at var(--mx) var(--my), rgba(255, 255, 255, 0.15), transparent 62%);
    }
    .bento-tile::after {
        content: '';
        position: absolute;
        top: 0;
        left: -120%;
        width: 70%;
        height: 100%;
        background: linear-gradient(105deg, transparent 20%, rgba(255, 255, 255, 0.22) 50%, transparent 80%);
        transform: skewX(-18deg);
        pointer-events: none;
        transition: left 0.85s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .bento-tile:hover {
        box-shadow: 0 24px 48px -18px rgba(15, 36, 64, 0.20);
        border-color: rgba(26, 54, 93, 0.28);
    }
    .bento-tile:hover::before { opacity: 1; }
    .bento-tile:hover::after  { left: 145%; }

    .bento-tile:hover .bento-icon-box {
        transform: translateY(-3px) scale(1.06);
    }
    .bento-tile:hover .bento-arrow {
        transform: translateX(5px);
    }

    /* Active Bento Tile state */
    .bento-tile.is-active {
        border-color: #1A365D;
        box-shadow: 0 20px 42px -16px rgba(15, 36, 64, 0.26);
    }
    .bento-tile:not(.bento-tile-navy).is-active {
        background-color: #1A365D;
        color: #ffffff;
    }
    .bento-tile:not(.bento-tile-navy).is-active .bento-title { color: #ffffff; }
    .bento-tile:not(.bento-tile-navy).is-active .bento-sub,
    .bento-tile:not(.bento-tile-navy).is-active .bento-preview { color: rgba(255, 255, 255, 0.8); }
    .bento-tile:not(.bento-tile-navy).is-active .bento-icon-box {
        background-color: #C53030;
        color: #ffffff;
        border-color: transparent;
    }
    .bento-tile:not(.bento-tile-navy).is-active .bento-count-pill {
        background-color: rgba(255, 255, 255, 0.16);
        color: #ffffff;
    }
    .bento-tile.bento-tile-navy.is-active {
        box-shadow: 0 22px 46px -16px rgba(15, 36, 64, 0.45), 0 0 0 2px #C53030;
    }

    /* 3. Magic Sliding Active Pill on Full-Width Category Bar (zero clipping!) */
    .deck-pills-wrap {
        position: relative;
    }
    #deck-magic-pill {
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
    .deck-cat-pill {
        position: relative;
        z-index: 1;
        transition: color 0.35s ease, border-color 0.35s ease, background-color 0.35s ease;
    }
    .deck-cat-pill.is-active {
        color: #ffffff;
        border-color: transparent;
        background-color: transparent;
    }
    .deck-cat-pill.is-active .pill-dot {
        background-color: #C53030;
        transform: scale(1);
        opacity: 1;
    }
    .deck-cat-pill .pill-dot {
        transform: scale(0);
        opacity: 0;
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.3s ease;
    }

    /* 4. Bento Q&A Cards — Sweeping Accent, Smooth Grid Morph & Inner Stagger */
    .bento-faq-card {
        position: relative;
        transition: translate 0.55s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.55s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.55s cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 0.45s ease;
    }
    .bento-faq-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 20px;
        right: 20px;
        height: 3px;
        border-radius: 0 0 4px 4px;
        background: linear-gradient(90deg, #1A365D 0%, #C53030 100%);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .bento-faq-card:hover {
        translate: 0 -4px;
        box-shadow: 0 20px 40px -16px rgba(15, 36, 64, 0.15);
        border-color: rgba(26, 54, 93, 0.25);
    }
    .bento-faq-card.is-open {
        border-color: rgba(26, 54, 93, 0.32);
        box-shadow: 0 24px 48px -18px rgba(15, 36, 64, 0.19);
    }
    .bento-faq-card.is-open::before {
        transform: scaleX(1);
    }

    .bento-accordion-body {
        display: grid;
        grid-template-rows: 0fr;
        opacity: 0;
        transition: grid-template-rows 0.58s cubic-bezier(0.16, 1, 0.3, 1),
                    opacity 0.45s ease;
    }
    .bento-faq-card.is-open .bento-accordion-body {
        grid-template-rows: 1fr;
        opacity: 1;
    }
    .bento-accordion-inner {
        overflow: hidden;
    }

    /* Inner content rises softly when card opens */
    .bento-answer-reveal {
        transform: translateY(12px);
        opacity: 0;
        transition: transform 0.55s cubic-bezier(0.16, 1, 0.3, 1) 0.08s,
                    opacity 0.5s ease 0.08s;
    }
    .bento-faq-card.is-open .bento-answer-reveal {
        transform: translateY(0);
        opacity: 1;
    }

    /* Smooth + -> x morph with ring pulse */
    .bento-plus-icon {
        transition: transform 0.52s cubic-bezier(0.22, 1, 0.36, 1),
                    background-color 0.35s ease,
                    color 0.35s ease,
                    box-shadow 0.35s ease;
    }
    .bento-faq-card:hover .bento-plus-icon {
        background-color: #EBF4FF;
    }
    .bento-faq-card.is-open .bento-plus-icon {
        transform: rotate(45deg) scale(1.06);
        background-color: #C53030;
        color: #ffffff;
        box-shadow: 0 6px 16px -4px rgba(197, 48, 48, 0.45);
    }

    /* Cascade Wave Entrance on Filter/Category Switch */
    @keyframes bentoWaveIn {
        0%   { opacity: 0; transform: translateY(22px) scale(0.975); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }
    .bento-faq-card.bento-pop {
        animation: bentoWaveIn 0.65s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    /* Spotlight Pulse when jumping from Popular Questions */
    @keyframes faqSpotlightPulse {
        0%   { box-shadow: 0 0 0 0 rgba(197, 48, 48, 0.45); }
        70%  { box-shadow: 0 0 0 14px rgba(197, 48, 48, 0); }
        100% { box-shadow: 0 0 0 0 rgba(197, 48, 48, 0); }
    }
    .bento-faq-card.is-spotlight {
        animation: faqSpotlightPulse 1.15s ease-out 2;
        border-color: rgba(197, 48, 48, 0.6);
    }

    /* Floating Toast Notification */
    #faq-toast {
        transform: translate(-50%, 24px) scale(0.95);
        opacity: 0;
        pointer-events: none;
        transition: transform 0.45s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.35s ease;
    }
    #faq-toast.is-shown {
        transform: translate(-50%, 0) scale(1);
        opacity: 1;
    }

    /* Floating Back-to-Topics Pill */
    #faq-back-hub {
        transform: translateY(20px);
        opacity: 0;
        pointer-events: none;
        transition: transform 0.45s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.35s ease, background-color 0.3s ease;
    }
    #faq-back-hub.is-shown {
        transform: translateY(0);
        opacity: 1;
        pointer-events: auto;
    }

    /* Live search highlight */
    .faq-mark {
        background-color: rgba(197, 48, 48, 0.14);
        color: #9B2C2C;
        padding: 0 3px;
        border-radius: 4px;
        font-weight: 600;
    }

    /* Rich answer typography */
    .faq-answer-prose p { margin-bottom: 0.7rem; }
    .faq-answer-prose p:last-child { margin-bottom: 0; }
    .faq-answer-prose ul, .faq-answer-prose ol { padding-left: 1.25rem; margin-bottom: 0.7rem; }
    .faq-answer-prose ul { list-style-type: disc; }
    .faq-answer-prose ol { list-style-type: decimal; }
    .faq-answer-prose li { margin-bottom: 0.3rem; }

    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    @media (prefers-reduced-motion: reduce) {
        .faq-hero-photo-frame, .faq-float-badge-a, .faq-float-badge-b,
        .hero-stagger-1, .hero-stagger-2, .hero-stagger-3, .hero-stagger-4, .hero-stagger-visual,
        .bento-faq-card.bento-pop, .bento-faq-card.is-spotlight { animation: none !important; }
        .bento-tile, .bento-faq-card, .bento-accordion-body, .bento-plus-icon,
        .bento-answer-reveal, #deck-magic-pill, #faq-toast, #faq-back-hub { transition: none !important; }
    }
</style>
@endpush

@section('content')
    @php
        $faqHeroImage = \App\Models\FooterSetting::where('setting_key', 'hero_image_faq')->value('setting_value');
        $faqHeroImage = $faqHeroImage ?: 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?q=80&w=1600&auto=format&fit=crop';

        $categoryLabels = [
            'akademi'     => 'Akademi & Kurikulum',
            'pendaftaran' => 'Pendaftaran & Seleksi',
            'biaya'       => 'Biaya & Pembayaran',
            'kampus'      => 'Kehidupan Kampus',
            'umum'        => 'Informasi Umum',
            'karir'       => 'Karier & Kerja',
        ];
        $categoryIcons = [
            'akademi'     => 'school',
            'pendaftaran' => 'how_to_reg',
            'biaya'       => 'payments',
            'kampus'      => 'apartment',
            'umum'        => 'info',
            'karir'       => 'work_outline',
        ];

        $allFaqs   = $faqs->flatten();
        $totalFaqs = $allFaqs->count();
        $totalCats = $faqs->count();

        $catGridClass = match (true) {
            $totalCats <= 1 => 'grid-cols-1',
            $totalCats === 2 => 'grid-cols-1 sm:grid-cols-2',
            $totalCats === 4 => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
            default => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
        };

        $helpdeskWA    = $footerSettings['helpdesk_wa'] ?? '+62 81 246 319966';
        $helpdeskEmail = $footerSettings['helpdesk_email'] ?? ($footerSettings['email_denpasar'] ?? 'dhsvokasi@gmail.com');
        $waNumber      = preg_replace('/[^0-9]/', '', $helpdeskWA);
        if (str_starts_with($waNumber, '62')) {
            $waNumber = $waNumber;
        } elseif (str_starts_with($waNumber, '0')) {
            $waNumber = '62' . substr($waNumber, 1);
        } else {
            $waNumber = '62' . $waNumber;
        }
    @endphp

    <!-- ════════════════════════════════════════════════════════════════
         HERO SECTION — BRIGHT ARCHITECTURAL SPLIT HERO (SEARCH-FIRST ON MOBILE 4A)
    ═════════════════════════════════════════════════════════════════ -->
    <section class="relative overflow-hidden bg-gradient-to-br from-white via-[#F5F9FF] to-[#EBF4FF] pt-24 sm:pt-32 pb-7 sm:pb-14 lg:pb-20 border-b border-dhs-navy/10">
        <!-- Subtle Dot-Matrix Texture & Soft Ambient Wash -->
        <div class="faq-hero-dots absolute inset-0 pointer-events-none opacity-65"></div>
        <div class="absolute -top-24 right-0 w-[420px] h-[420px] rounded-full bg-dhs-navy/[0.05] blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 left-0 w-[340px] h-[340px] rounded-full bg-primary/[0.05] blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-[1280px] mx-auto px-5 md:px-12 lg:px-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

                <!-- ── LEFT COLUMN (7 cols): Editorial Copy + Command Search ── -->
                <div class="lg:col-span-7 text-left">
                    <!-- Breadcrumb & Pill -->
                    <div class="hero-stagger-1 flex flex-wrap items-center gap-2.5 sm:gap-3 mb-3.5 sm:mb-5">
                        <div class="inline-flex items-center gap-1.5 text-slate-500 text-xs font-semibold uppercase tracking-[0.15em]">
                            <a class="hover:text-dhs-navy transition-colors" href="/"><span data-id="Beranda" data-en="Home">Beranda</span></a>
                            <span class="material-icons text-sm text-primary">chevron_right</span>
                            <span class="text-dhs-darknavy font-bold"><span data-id="FAQ" data-en="FAQ">FAQ</span></span>
                        </div>
                        <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white border border-dhs-navy/15 shadow-2xs text-[10px] sm:text-[10.5px] uppercase tracking-[0.16em] font-bold text-dhs-navy">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                            <span data-id="DHS Knowledge Hub" data-en="DHS Knowledge Hub">DHS Knowledge Hub</span>
                        </span>
                    </div>

                    <!-- Headline in Crisp DHS Navy with Red Accent -->
                    <h1 class="hero-stagger-2 text-[28px] sm:text-5xl lg:text-[52px] font-serif font-bold text-dhs-darknavy mb-3 sm:mb-5 leading-[1.15] sm:leading-[1.12]">
                        <span data-id="Pertanyaan yang" data-en="Frequently Asked">Pertanyaan yang</span>
                        <span class="relative inline-block text-primary">
                            <span data-id="Sering Diajukan" data-en="Questions">Sering Diajukan</span>
                            <span class="absolute left-0 -bottom-1 w-full h-[3px] rounded-full bg-primary/25"></span>
                        </span>
                    </h1>

                    <p class="hero-stagger-3 text-[13.5px] sm:text-base text-slate-600 max-w-xl mb-5 sm:mb-8 leading-relaxed">
                        <span data-id="Cari cepat jawaban resmi seputar pendaftaran, kurikulum, biaya pendidikan, hingga peluang karier perhotelan & kapal pesiar di Denpasar Hotel School."
                              data-en="Quickly find official answers about admissions, curriculum, tuition fees, and international hospitality & cruise ship careers at Denpasar Hotel School.">
                            Cari cepat jawaban resmi seputar pendaftaran, kurikulum, biaya pendidikan, hingga peluang karier perhotelan &amp; kapal pesiar di Denpasar Hotel School.
                        </span>
                    </p>

                    <!-- Command Search Bar -->
                    <div class="hero-stagger-4 max-w-xl">
                        <div class="relative flex items-center bg-white rounded-2xl shadow-[0_16px_40px_-14px_rgba(15,36,64,0.18)] border border-dhs-navy/15 focus-within:border-primary focus-within:ring-4 focus-within:ring-primary/10 transition-all duration-300">
                            <span class="material-icons text-dhs-navy/60 text-xl sm:text-2xl pl-3.5 sm:pl-4 pr-2 pointer-events-none">search</span>
                            <input id="faq-search"
                                   type="text"
                                   autocomplete="off"
                                   class="w-full py-3.5 sm:py-4 pr-24 sm:pr-28 bg-transparent text-sm sm:text-base text-dhs-darknavy placeholder:text-slate-400 focus:outline-none"
                                   placeholder="Cari pertanyaan (misal: biaya, pendaftaran, program)...">
                            <kbd id="faq-search-kbd" class="hidden sm:inline-flex items-center px-2 py-1 mr-3 text-[11px] font-semibold text-slate-400 bg-slate-100 border border-slate-200 rounded-md pointer-events-none">
                                /
                            </kbd>
                            <button id="faq-search-clear"
                                    type="button"
                                    class="hidden absolute right-2.5 sm:right-3 items-center gap-1 px-2.5 sm:px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-primary hover:text-white text-slate-600 text-xs font-semibold transition-colors cursor-pointer">
                                <span class="material-icons text-sm">close</span>
                                <span>Reset</span>
                            </button>
                        </div>

                        <!-- Quick Search Chips (Tablet/Desktop only so Mobile goes straight to Sticky Category Bar) -->
                        <div class="mt-4 hidden sm:flex flex-wrap items-center gap-2 text-xs">
                            <span class="text-slate-500 font-medium mr-1" data-id="Sering dicari:" data-en="Popular:">Sering dicari:</span>
                            @foreach(['Pendaftaran', 'Biaya', 'Program', 'Karier'] as $chip)
                            <button type="button"
                                    class="faq-quick-chip px-3.5 py-1.5 rounded-full bg-white hover:bg-dhs-navy text-dhs-navy hover:text-white border border-dhs-navy/15 hover:border-dhs-navy shadow-2xs transition-all duration-300 hover:-translate-y-0.5 font-semibold cursor-pointer"
                                    data-query="{{ strtolower($chip) }}">
                                {{ $chip }}
                            </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- ── RIGHT COLUMN (5 cols): Framed Hospitality Visual (Desktop Only for Search-First Mobile 4A) ── -->
                <div class="hidden lg:block lg:col-span-5 hero-stagger-visual">
                    <div class="relative mx-auto max-w-[440px] lg:max-w-none pt-3 pb-4 px-2 sm:px-4">
                        <!-- Subtle Decorative Offset Frame (Navy + Red Accent) -->
                        <div class="absolute inset-x-6 top-6 bottom-0 rounded-3xl bg-dhs-navy/[0.07] border border-dhs-navy/10 -rotate-2 pointer-events-none"></div>

                        <!-- Main Framed Photo -->
                        <div class="faq-hero-photo-frame relative rounded-3xl overflow-hidden bg-white p-2 shadow-[0_24px_56px_-18px_rgba(15,36,64,0.28)] border border-white">
                            <div class="relative aspect-[4/3] sm:aspect-[16/11] lg:aspect-[4/3] rounded-2xl overflow-hidden bg-dhs-darknavy">
                                <img alt="Hospitality Support DHS"
                                     class="w-full h-full object-cover"
                                     src="{{ $faqHeroImage }}">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0F2440]/60 via-transparent to-transparent"></div>

                                <!-- Bottom Caption inside Photo -->
                                <div class="absolute bottom-3.5 left-4 right-4 flex items-center justify-between text-white text-xs">
                                    <span class="inline-flex items-center gap-1.5 font-semibold">
                                        <span class="w-2 h-2 rounded-full bg-primary"></span>
                                        <span>Tim Concierge Admisi DHS</span>
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-white/15 backdrop-blur-sm border border-white/20 text-[10.5px] font-semibold">
                                        Siap Membantu
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Micro-Card Top-Left (White + Red Icon) -->
                        <div class="faq-float-badge-a hidden sm:flex items-center gap-3 absolute -top-2 -left-2 z-20 bg-white rounded-2xl px-4 py-3 shadow-[0_14px_34px_-10px_rgba(15,36,64,0.22)] border border-slate-200/80">
                            <div class="w-9 h-9 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                                <span class="material-icons text-xl">verified</span>
                            </div>
                            <div class="leading-tight">
                                <div class="text-sm font-bold text-dhs-darknavy">
                                    <span class="faq-count-up" data-target="{{ $totalFaqs }}">{{ $totalFaqs }}</span> Pertanyaan
                                </div>
                                <div class="text-[11px] text-slate-500 font-medium">Panduan Resmi DHS</div>
                            </div>
                        </div>

                        <!-- Floating Micro-Card Bottom-Right (DHS Navy + White) -->
                        <div class="faq-float-badge-b hidden sm:flex items-center gap-3 absolute -bottom-2 -right-1 z-20 bg-dhs-darknavy text-white rounded-2xl px-4 py-3 shadow-[0_16px_36px_-10px_rgba(15,36,64,0.45)] border border-white/15">
                            <div class="w-9 h-9 rounded-xl bg-primary text-white flex items-center justify-center shrink-0">
                                <span class="material-icons text-xl">category</span>
                            </div>
                            <div class="leading-tight">
                                <div class="text-sm font-bold text-white">
                                    <span class="faq-count-up" data-target="{{ $totalCats }}">{{ $totalCats }}</span> Kategori Topik
                                </div>
                                <div class="text-[11px] text-white/75 font-medium">Terstruktur &amp; Cepat</div>
                            </div>
                        </div>

                        <!-- Compact Inline Stat Row for Mobile (< sm) -->
                        <div class="mt-4 flex sm:hidden items-center justify-center gap-2.5 text-xs">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-slate-200/80 text-dhs-darknavy font-bold shadow-2xs">
                                <span class="material-icons text-sm text-primary">verified</span>
                                <span>{{ $totalFaqs }} Pertanyaan</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-dhs-darknavy text-white font-bold shadow-2xs">
                                <span class="material-icons text-sm text-primary">category</span>
                                <span>{{ $totalCats }} Kategori</span>
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ════════════════════════════════════════════════════════════════
         SECTION 1: BALANCED INTERACTIVE BENTO TOPIC HUB (TABLET & DESKTOP — HIDDEN ON MOBILE 4A)
    ═════════════════════════════════════════════════════════════════ -->
    <section id="faq-bento-hub" class="hidden md:block relative bg-[#F7FAFC] pt-12 pb-8">
        <div class="max-w-[1280px] mx-auto px-5 md:px-12 lg:px-16">
            <!-- Section Header -->
            <div class="flex flex-wrap items-end justify-between gap-4 mb-7" data-reveal="fade-up">
                <div>
                    <div class="flex items-center gap-2 text-[0.68rem] uppercase tracking-[0.18em] font-bold text-primary mb-1">
                        <span class="w-5 h-[2px] bg-primary"></span>
                        <span data-id="Jelajahi Topik" data-en="Explore Topics">Jelajahi Topik</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dhs-darknavy">
                        <span data-id="Pilih Kategori Pengetahuan" data-en="Choose a Knowledge Category">Pilih Kategori Pengetahuan</span>
                    </h2>
                </div>
                <span class="text-xs font-semibold text-dhs-navy bg-dhs-lightblue px-3.5 py-1.5 rounded-full border border-dhs-navy/10">
                    <strong class="faq-count-up" data-target="{{ $totalCats }}">{{ $totalCats }}</strong> Kategori &bull;
                    <strong class="faq-count-up" data-target="{{ $totalFaqs }}">{{ $totalFaqs }}</strong> Pertanyaan
                </span>
            </div>

            <!-- ROW 1: Perfectly Balanced 2-Card Bento Overview Strip -->
            <div class="bento-perspective grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch mb-5">
                <!-- Left Featured Tile (7 cols): All Topics Overview -->
                <div role="button"
                     tabindex="0"
                     class="bento-tile bento-tile-navy faq-bento-btn is-active lg:col-span-7 rounded-2xl bg-gradient-to-br from-[#0F2440] via-[#1A365D] to-[#0F2440] text-white p-6 sm:p-8 border border-[#1A365D] flex flex-col justify-between cursor-pointer text-left"
                     data-cat="all"
                     data-reveal="fade-up">
                    <div>
                        <div class="flex items-center justify-between gap-3 mb-5">
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary text-white text-[10px] font-bold uppercase tracking-[0.16em]">
                                <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                <span>Semua Topik</span>
                            </span>
                            <span class="text-xs font-bold px-3 py-1 rounded-full bg-white/15 text-white">
                                <span class="faq-count-up" data-target="{{ $totalFaqs }}">{{ $totalFaqs }}</span> Pertanyaan
                            </span>
                        </div>
                        <h3 class="text-2xl sm:text-[26px] font-serif font-bold text-white mb-2.5 leading-snug">
                            Pusat Informasi Lengkap Denpasar Hotel School
                        </h3>
                        <p class="text-sm text-white/75 leading-relaxed max-w-xl">
                            Akses seluruh pertanyaan dan panduan resmi mulai dari alur pendaftaran, program studi, biaya pendidikan, hingga peluang karier hospitality internasional.
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-white/15 flex items-center justify-between text-xs text-white/85 font-semibold">
                        <span>Klik untuk menampilkan seluruh kategori</span>
                        <span class="inline-flex items-center gap-1.5">
                            <span>Lihat Semua</span>
                            <span class="material-icons text-base bento-arrow transition-transform duration-300">apps</span>
                        </span>
                    </div>
                </div>

                <!-- Right Featured Tile (5 cols): Quick Jump Popular Questions -->
                <div class="bento-tile lg:col-span-5 rounded-2xl bg-white p-6 sm:p-7 border border-slate-200/80 shadow-xs flex flex-col justify-between"
                     data-reveal="fade-up"
                     style="transition-delay: 120ms;">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="inline-flex items-center gap-2 text-[11px] uppercase tracking-[0.16em] font-bold text-primary">
                                <span class="material-icons text-base">bolt</span>
                                <span>Akses Cepat Populer</span>
                            </span>
                            <span class="text-[11px] font-semibold text-slate-400">Langsung buka</span>
                        </div>

                        @if($allFaqs->count() > 0)
                        <div class="space-y-2.5">
                            @foreach($allFaqs->take(3) as $pIdx => $topFaq)
                            <button type="button"
                                    class="bento-jump-btn group w-full flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-[#F7FAFC] hover:bg-dhs-lightblue/80 border border-slate-200/70 hover:border-dhs-navy/25 text-left transition-all duration-300 hover:translate-x-1 cursor-pointer"
                                    data-target-id="faq-{{ $topFaq->id }}">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span class="shrink-0 w-6 h-6 rounded-md bg-white border border-slate-200 text-dhs-navy text-[11px] font-bold flex items-center justify-center group-hover:bg-primary group-hover:text-white group-hover:border-primary transition-colors duration-300">
                                        {{ $pIdx + 1 }}
                                    </span>
                                    <span class="truncate text-xs sm:text-[13px] font-semibold text-dhs-darknavy">
                                        {{ $topFaq->question }}
                                    </span>
                                </span>
                                <span class="material-icons text-sm text-dhs-navy/50 group-hover:text-primary shrink-0 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5">north_east</span>
                            </button>
                            @endforeach
                        </div>
                        @else
                        <p class="text-sm text-slate-500">Belum ada pertanyaan populer.</p>
                        @endif
                    </div>

                    <div class="mt-5 pt-3.5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <span>Butuh bantuan cepat?</span>
                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener" class="font-bold text-primary hover:text-dhs-navy transition-colors inline-flex items-center gap-1">
                            <span>Chat Admisi</span>
                            <span class="material-icons text-sm">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- ROW 2+: Symmetric Category Bento Grid -->
            @if($totalCats > 0)
            <div class="bento-perspective grid {{ $catGridClass }} gap-4 md:gap-5 items-stretch">
                @foreach($faqs as $cat => $items)
                @php $previewQ = $items->first()?->question; @endphp
                <button type="button"
                        class="bento-tile faq-bento-btn h-full rounded-2xl bg-white p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between text-left cursor-pointer"
                        data-cat="{{ $cat }}"
                        data-reveal="fade-up"
                        style="transition-delay: {{ ($loop->index % 4) * 100 }}ms;">
                    <div class="w-full">
                        <div class="flex items-center justify-between gap-3 mb-4">
                            <span class="bento-icon-box w-11 h-11 rounded-xl bg-dhs-lightblue text-dhs-navy border border-dhs-navy/10 flex items-center justify-center transition-all duration-400">
                                <span class="material-icons text-[22px]">{{ $categoryIcons[$cat] ?? 'help_outline' }}</span>
                            </span>
                            <span class="bento-count-pill text-[11px] font-bold px-3 py-1 rounded-full bg-slate-100 text-dhs-navy transition-colors duration-300">
                                {{ $items->count() }} Pertanyaan
                            </span>
                        </div>

                        <h3 class="bento-title text-lg font-serif font-bold text-dhs-darknavy mb-2 leading-snug transition-colors duration-300">
                            {{ $categoryLabels[$cat] ?? ucfirst($cat) }}
                        </h3>

                        @if($previewQ)
                        <p class="bento-preview text-xs text-slate-500 line-clamp-2 leading-relaxed transition-colors duration-300">
                            "{{ $previewQ }}"
                        </p>
                        @endif
                    </div>

                    <div class="bento-sub mt-5 pt-3.5 border-t border-slate-100/80 w-full flex items-center justify-between text-[11px] uppercase tracking-[0.14em] font-bold text-dhs-navy/75 transition-colors duration-300">
                        <span>Lihat Topik</span>
                        <span class="material-icons text-sm bento-arrow transition-transform duration-300">arrow_forward</span>
                    </div>
                </button>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    <!-- ════════════════════════════════════════════════════════════════
         SECTION 2: STICKY CONTROL BAR (MOBILE SINGLE-ROW STICKY CHIPS 4A) & DECK
    ═════════════════════════════════════════════════════════════════ -->
    <section id="faq-knowledge-deck" class="bg-[#F7FAFC] pt-4 sm:pt-6 pb-16 sm:pb-20">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-5 md:px-12 lg:px-16">
            <!-- Sticky Smart Deck Control Bar (Sticky on All Screens including Mobile 4A) -->
            <div class="sticky top-[60px] sm:top-[64px] md:top-[68px] z-30 mb-5 sm:mb-7 bg-white/95 backdrop-blur-md rounded-2xl border border-slate-200/80 px-3.5 sm:px-6 py-3 sm:py-4 shadow-sm">
                <!-- Row 1: Crisp Title + Count Badge (Left) & Reset + Single Smart Toggle (Right) -->
                <div class="flex flex-wrap items-center justify-between gap-2.5 sm:gap-3">
                    <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                        <span class="w-2 sm:w-2.5 h-2 sm:h-2.5 rounded-full bg-primary shrink-0"></span>
                        <div class="flex flex-wrap items-center gap-2 sm:gap-2.5 min-w-0">
                            <span id="faq-active-label" class="text-sm sm:text-lg font-serif font-bold text-dhs-darknavy">
                                Semua Pertanyaan
                            </span>
                            <span id="faq-count-chip" class="text-[10.5px] sm:text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-dhs-lightblue text-dhs-navy border border-dhs-navy/10">
                                {{ $totalFaqs }} Pertanyaan
                            </span>
                            <span id="faq-search-tag" class="hidden text-xs text-slate-500"></span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button"
                                id="faq-show-all-btn"
                                class="hidden items-center gap-1 px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-xl text-xs font-semibold bg-primary/10 text-primary hover:bg-primary hover:text-white transition-colors duration-300 cursor-pointer">
                            <span class="material-icons text-sm">restart_alt</span>
                            <span>Reset</span>
                        </button>

                        <!-- SINGLE Smart Toggle Button (Tablet/Desktop; Mobile uses automatic Single-Open Accordion) -->
                        <button type="button"
                                id="faq-toggle-all-btn"
                                data-state="closed"
                                class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-dhs-lightblue hover:bg-dhs-navy text-dhs-navy hover:text-white border border-dhs-navy/15 transition-all duration-300 cursor-pointer">
                            <span id="faq-toggle-all-icon" class="material-icons text-[16px] transition-transform duration-300">unfold_more</span>
                            <span id="faq-toggle-all-text">Buka Semua</span>
                        </button>
                    </div>
                </div>

                <!-- Row 2: Single Horizontal Scrollable Chip Strip on Mobile (<640px), Wrapping on Tablet/Desktop -->
                @if($totalCats > 0)
                <div class="mt-2.5 sm:mt-3.5 pt-2.5 sm:pt-3.5 border-t border-slate-100">
                    <div id="deck-pills-container" class="deck-pills-wrap flex flex-nowrap sm:flex-wrap items-center gap-2 overflow-x-auto sm:overflow-visible no-scrollbar snap-x py-0.5" style="-webkit-overflow-scrolling: touch;">
                        <div id="deck-magic-pill" aria-hidden="true"></div>
                        <button type="button"
                                class="deck-cat-pill is-active shrink-0 whitespace-nowrap snap-start inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-1.5 rounded-full text-xs font-semibold border border-slate-200/90 text-dhs-darknavy hover:border-dhs-navy/40 cursor-pointer"
                                data-cat="all">
                            <span class="pill-dot w-1.5 h-1.5 rounded-full"></span>
                            <span>Semua</span>
                        </button>
                        @foreach($faqs as $cat => $items)
                        <button type="button"
                                class="deck-cat-pill shrink-0 whitespace-nowrap snap-start inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-1.5 rounded-full text-xs font-semibold border border-slate-200/90 text-dhs-darknavy hover:border-dhs-navy/40 cursor-pointer"
                                data-cat="{{ $cat }}">
                            <span class="pill-dot w-1.5 h-1.5 rounded-full"></span>
                            <span>{{ $categoryLabels[$cat] ?? ucfirst($cat) }}</span>
                        </button>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- 2-Column Balanced Bento Q&A Cards -->
            @if($allFaqs->count() > 0)
            <div id="faq-cards-grid" class="grid grid-cols-1 md:grid-cols-2 gap-5 items-start">
                @php $globalNum = 0; @endphp
                @foreach($faqs as $category => $items)
                    @foreach($items as $faq)
                    @php
                        $globalNum++;
                        $numLabel = str_pad($globalNum, 2, '0', STR_PAD_LEFT);
                        $catLabel = $categoryLabels[$category] ?? ucfirst($category);
                        $plainAnswer = trim(preg_replace('/\s+/', ' ', strip_tags($faq->answer)));
                        $waQuestionText = rawurlencode('Halo Tim Admisi DHS, saya ingin bertanya lebih lanjut mengenai: "' . $faq->question . '"');
                    @endphp
                    <div id="faq-{{ $faq->id }}"
                         class="bento-faq-card faq-item bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden"
                         data-category="{{ $category }}"
                         data-question="{{ strtolower($faq->question) }}"
                         data-answer="{{ strtolower($plainAnswer) }}"
                         data-original-question="{{ e($faq->question) }}"
                         data-reveal="fade-up"
                         style="transition-delay: {{ ($globalNum % 2) * 90 }}ms;">
                        <button type="button"
                                class="accordion-toggle w-full p-5 sm:p-6 text-left focus:outline-none cursor-pointer"
                                aria-expanded="false">
                            <div class="flex items-center justify-between gap-3 mb-3">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-dhs-lightblue text-dhs-navy text-[10px] font-bold uppercase tracking-[0.12em]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                        <span>{{ $catLabel }}</span>
                                    </span>
                                    <span class="text-[11px] font-bold text-slate-400">#{{ $numLabel }}</span>
                                </div>
                                <span class="bento-plus-icon shrink-0 w-8 h-8 rounded-full bg-slate-100 text-dhs-navy flex items-center justify-center">
                                    <span class="material-icons text-[18px]">add</span>
                                </span>
                            </div>

                            <h3 class="faq-question-text text-base sm:text-[17px] font-semibold text-dhs-darknavy leading-snug pr-2">
                                {{ $faq->question }}
                            </h3>
                        </button>

                        <!-- Expandable Spotlight Body with Inner Rise Motion -->
                        <div class="bento-accordion-body">
                            <div class="bento-accordion-inner">
                                <div class="bento-answer-reveal px-5 sm:px-6 pb-5">
                                    <div class="pt-4 border-t border-slate-100 faq-answer-prose text-slate-600 text-[14.5px] leading-relaxed">
                                        {!! strip_tags($faq->answer, '<p><b><i><u><strong><em><ul><ol><li><br><h3><h4>') !!}
                                    </div>

                                    <!-- Helpful Feedback + Action Footer -->
                                    <div class="mt-5 pt-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                                        <div class="faq-feedback-wrap flex items-center gap-2 text-slate-500">
                                            <span class="faq-feedback-prompt">Membantu?</span>
                                            <button type="button"
                                                    class="faq-fb-btn px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-dhs-navy hover:text-white text-slate-600 font-semibold transition-colors cursor-pointer"
                                                    data-helpful="yes">
                                                Ya
                                            </button>
                                            <button type="button"
                                                    class="faq-fb-btn px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-primary hover:text-white text-slate-600 font-semibold transition-colors cursor-pointer"
                                                    data-helpful="no">
                                                Belum
                                            </button>
                                        </div>

                                        <div class="flex items-center gap-3.5">
                                            <button type="button"
                                                    class="faq-copy-link inline-flex items-center gap-1 text-slate-500 hover:text-dhs-navy font-medium transition-colors cursor-pointer"
                                                    data-anchor="faq-{{ $faq->id }}">
                                                <span class="material-icons text-[15px]">link</span>
                                                <span class="faq-copy-label">Salin</span>
                                            </button>
                                            <a href="https://wa.me/{{ $waNumber }}?text={{ $waQuestionText }}"
                                               target="_blank"
                                               rel="noopener"
                                               class="faq-wa-cta inline-flex items-center gap-1 text-primary hover:text-dhs-navy font-semibold transition-all">
                                                <span>Tanya WA</span>
                                                <span class="material-icons text-[15px]">arrow_forward</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endforeach
            </div>
            @else
            <div class="text-center py-20 bg-white rounded-2xl border border-slate-200/80 text-slate-500">
                <span class="material-icons text-5xl text-slate-300 block mb-3">help_outline</span>
                <p class="text-lg font-serif text-dhs-darknavy mb-1">Belum ada FAQ yang tersedia.</p>
                <p class="text-sm text-slate-500">Silakan hubungi tim admisi kami untuk informasi lebih lanjut.</p>
            </div>
            @endif

            <!-- Empty Search State -->
            <div id="faq-empty-search" class="hidden text-center py-16 px-6 bg-white rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-dhs-lightblue text-dhs-navy flex items-center justify-center">
                    <span class="material-icons text-3xl">search_off</span>
                </div>
                <h3 class="text-xl font-serif font-bold text-dhs-darknavy mb-2">Pertanyaan Tidak Ditemukan</h3>
                <p class="text-sm text-slate-500 max-w-md mx-auto mb-6">
                    Tidak ada pertanyaan yang cocok dengan kata kunci <strong id="faq-empty-query" class="text-dhs-darknavy"></strong>. Coba kata kunci lain atau hubungi tim admisi kami.
                </p>
                <div class="flex flex-wrap justify-center gap-3">
                    <button type="button"
                            id="faq-empty-reset"
                            class="px-5 py-2.5 rounded-xl bg-dhs-navy hover:bg-dhs-darknavy text-white text-xs font-bold uppercase tracking-[0.12em] transition-colors cursor-pointer">
                        Reset Pencarian
                    </button>
                    <a href="https://wa.me/{{ $waNumber }}"
                       target="_blank"
                       rel="noopener"
                       class="px-5 py-2.5 rounded-xl bg-primary hover:bg-red-700 text-white text-xs font-bold uppercase tracking-[0.12em] transition-colors">
                        Tanya via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ════════════════════════════════════════════════════════════════
         BOTTOM BENTO CTA STRIP (NAVY / WHITE / RED ACCENT)
    ═════════════════════════════════════════════════════════════════ -->
    <section class="py-16 md:py-20 bg-white border-t border-slate-200/80">
        <div class="max-w-[1280px] mx-auto px-5 md:px-12 lg:px-16" data-reveal="zoom-up">
            <div class="relative rounded-2xl bg-gradient-to-br from-[#0F2440] via-[#1A365D] to-[#0F2440] px-6 sm:px-12 py-12 md:py-14 text-white overflow-hidden shadow-xl">
                <div class="absolute top-0 left-0 w-full h-1 bg-dhs-navy flex">
                    <span class="w-1/3 h-full bg-primary"></span>
                </div>
                <div class="bento-hero-grid absolute inset-0 opacity-35 pointer-events-none"></div>

                <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                    <div class="max-w-xl">
                        <div class="inline-flex items-center gap-2 text-[11px] uppercase tracking-[0.18em] font-bold text-white/80 mb-3">
                            <span class="w-2 h-2 rounded-full bg-primary"></span>
                            <span>Layanan Admisi Langsung</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl md:text-4xl font-serif font-bold text-white mb-3 leading-tight">
                            <span data-id="Tidak Menemukan Jawaban yang Kamu Cari?" data-en="Didn't Find the Answer You Were Looking For?">Tidak Menemukan Jawaban yang Kamu Cari?</span>
                        </h2>
                        <p class="text-sm sm:text-base text-white/80 leading-relaxed">
                            <span data-id="Tim admisi Denpasar Hotel School siap membantu Anda secara langsung." data-en="Our admissions team is ready to assist you directly.">
                                Tim admisi Denpasar Hotel School siap membantu Anda secara langsung.
                            </span>
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row lg:flex-col gap-3 shrink-0">
                        <a class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-primary hover:bg-red-700 text-white text-xs uppercase tracking-[0.14em] font-bold shadow-lg shadow-red-900/30 transition-all duration-300 hover:-translate-y-0.5"
                           href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener">
                            <span class="material-icons text-base">chat</span>
                            <span>WhatsApp ({{ $helpdeskWA }})</span>
                        </a>
                        <a class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-white/10 hover:bg-white text-white hover:text-dhs-darknavy border border-white/30 text-xs uppercase tracking-[0.14em] font-bold transition-all duration-300 hover:-translate-y-0.5"
                           href="mailto:{{ $helpdeskEmail }}">
                            <span class="material-icons text-base">mail_outline</span>
                            <span>Email ({{ $helpdeskEmail }})</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Floating Toast for Copy Link -->
    <div id="faq-toast" role="status" aria-live="polite"
         class="fixed bottom-6 left-1/2 z-50 inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-dhs-darknavy text-white text-xs font-semibold shadow-xl border border-white/15">
        <span class="material-icons text-base text-primary">check_circle</span>
        <span id="faq-toast-msg">Tautan pertanyaan berhasil disalin!</span>
    </div>

    <!-- Floating Back-to-Bento Hub Pill (Tablet & Desktop only since Mobile uses Sticky Chips) -->
    <button type="button"
            id="faq-back-hub"
            title="Kembali ke Kategori Bento"
            class="hidden md:inline-flex fixed bottom-6 right-5 z-40 items-center gap-1.5 px-4 py-2.5 rounded-full bg-white/95 hover:bg-dhs-navy text-dhs-navy hover:text-white text-xs font-bold shadow-lg border border-slate-200/90 backdrop-blur-md cursor-pointer">
        <span class="material-icons text-base text-primary">grid_view</span>
        <span class="hidden sm:inline">Topik Bento</span>
    </button>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tiles         = Array.from(document.querySelectorAll('.faq-bento-btn'));
    const deckPills     = Array.from(document.querySelectorAll('.deck-cat-pill'));
    const magicPill     = document.getElementById('deck-magic-pill');
    const cards         = Array.from(document.querySelectorAll('.bento-faq-card'));
    const searchInput   = document.getElementById('faq-search');
    const searchKbd     = document.getElementById('faq-search-kbd');
    const clearBtn      = document.getElementById('faq-search-clear');
    const quickChips    = Array.from(document.querySelectorAll('.faq-quick-chip'));
    const activeLabelEl = document.getElementById('faq-active-label');
    const countChipEl   = document.getElementById('faq-count-chip');
    const searchTagEl   = document.getElementById('faq-search-tag');
    const showAllBtn    = document.getElementById('faq-show-all-btn');
    const emptyState    = document.getElementById('faq-empty-search');
    const emptyQueryEl  = document.getElementById('faq-empty-query');
    const emptyResetBtn = document.getElementById('faq-empty-reset');
    const deckSection   = document.getElementById('faq-knowledge-deck');
    const bentoHubEl    = document.getElementById('faq-bento-hub');
    const toggleAllBtn  = document.getElementById('faq-toggle-all-btn');
    const toggleAllIcon = document.getElementById('faq-toggle-all-icon');
    const toggleAllText = document.getElementById('faq-toggle-all-text');
    const toastEl       = document.getElementById('faq-toast');
    const toastMsgEl    = document.getElementById('faq-toast-msg');
    const backHubBtn    = document.getElementById('faq-back-hub');

    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let activeCat = 'all';
    let toastTimer = null;

    function escapeHtml(str) {
        return str.replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m]));
    }

    function escapeRegex(str) {
        return str.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    function showToast(msg) {
        if (!toastEl) return;
        if (toastMsgEl) toastMsgEl.textContent = msg;
        toastEl.classList.add('is-shown');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-shown'), 2400);
    }

    // ── 1. Animated Typing Placeholder Hints in Search Bar ──
    if (searchInput && !prefersReducedMotion) {
        const hints = [
            'Cari pertanyaan: "biaya pendidikan"...',
            'Cari pertanyaan: "cara pendaftaran"...',
            'Cari pertanyaan: "program kapal pesiar"...',
            'Cari pertanyaan: "peluang karier"...'
        ];
        let hintIdx = 0, charIdx = 0, deleting = false, paused = false;
        searchInput.addEventListener('focus', () => { paused = true; });
        searchInput.addEventListener('blur', () => { paused = searchInput.value.length > 0; });

        function stepPlaceholder() {
            if (!paused && document.activeElement !== searchInput && !searchInput.value) {
                const current = hints[hintIdx];
                if (!deleting) {
                    charIdx++;
                    searchInput.placeholder = current.slice(0, charIdx);
                    if (charIdx === current.length) {
                        deleting = true;
                        setTimeout(stepPlaceholder, 2200);
                        return;
                    }
                } else {
                    charIdx--;
                    searchInput.placeholder = current.slice(0, charIdx);
                    if (charIdx === 0) {
                        deleting = false;
                        hintIdx = (hintIdx + 1) % hints.length;
                        setTimeout(stepPlaceholder, 450);
                        return;
                    }
                }
            }
            setTimeout(stepPlaceholder, deleting ? 32 : 62);
        }
        setTimeout(stepPlaceholder, 1400);
    }

    // ── 2. Smooth Count-Up Animation on Bento Stat Numbers ──
    if (!prefersReducedMotion) {
        const countEls = document.querySelectorAll('.faq-count-up');
        const countObs = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseInt(el.dataset.target || '0', 10);
                if (isNaN(target) || target <= 0) { countObs.unobserve(el); return; }
                const duration = 900;
                const start = performance.now();
                function tick(now) {
                    const p = Math.min(1, (now - start) / duration);
                    const eased = 1 - Math.pow(1 - p, 3);
                    el.textContent = Math.round(eased * target);
                    if (p < 1) requestAnimationFrame(tick);
                }
                requestAnimationFrame(tick);
                countObs.unobserve(el);
            });
        }, { threshold: 0.3 });
        countEls.forEach(el => countObs.observe(el));
    }

    // ── 3. Interactive 3D Magnetic Tilt + Cursor Spotlight on Bento Tiles ──
    document.querySelectorAll('.bento-tile').forEach(tile => {
        tile.addEventListener('mouseenter', () => {
            if (!prefersReducedMotion) tile.classList.add('is-tilting');
        });
        tile.addEventListener('mousemove', (e) => {
            const rect = tile.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            tile.style.setProperty('--mx', x + 'px');
            tile.style.setProperty('--my', y + 'px');
            if (!prefersReducedMotion && window.innerWidth >= 768) {
                const px = (x / rect.width) - 0.5;
                const py = (y / rect.height) - 0.5;
                tile.style.setProperty('--ry', (px * 6).toFixed(2) + 'deg');
                tile.style.setProperty('--rx', (-py * 5).toFixed(2) + 'deg');
            }
        });
        tile.addEventListener('mouseleave', () => {
            tile.classList.remove('is-tilting');
            tile.style.setProperty('--rx', '0deg');
            tile.style.setProperty('--ry', '0deg');
        });
    });

    // ── 4. Smooth Magic Sliding Active Pill on Full-Width Category Bar ──
    function moveMagicPill(instant = false) {
        if (!magicPill) return;
        const activeBtn = deckPills.find(p => p.classList.contains('is-active'));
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

    // ── 5. Accordion & Single Smart Toggle (Buka Semua <-> Tutup Semua) ──
    function getVisibleCards() {
        return cards.filter(c => c.style.display !== 'none');
    }

    function syncToggleAllButton() {
        if (!toggleAllBtn) return;
        const visible = getVisibleCards();
        const allOpen = visible.length > 0 && visible.every(c => c.classList.contains('is-open'));
        toggleAllBtn.dataset.state = allOpen ? 'open' : 'closed';
        if (toggleAllIcon) toggleAllIcon.textContent = allOpen ? 'unfold_less' : 'unfold_more';
        if (toggleAllText) toggleAllText.textContent = allOpen ? 'Tutup Semua' : 'Buka Semua';
        toggleAllBtn.classList.toggle('bg-dhs-navy', allOpen);
        toggleAllBtn.classList.toggle('text-white', allOpen);
        toggleAllBtn.classList.toggle('bg-dhs-lightblue', !allOpen);
        toggleAllBtn.classList.toggle('text-dhs-navy', !allOpen);
    }

    function setCardOpen(card, open) {
        const btn = card.querySelector('.accordion-toggle');
        card.classList.toggle('is-open', open);
        if (btn) btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    cards.forEach(card => {
        const btn = card.querySelector('.accordion-toggle');
        if (!btn) return;
        btn.addEventListener('click', () => {
            const willOpen = !card.classList.contains('is-open');
            // Mobile Single-Open Accordion (Opsi 4A): close other open cards automatically
            if (willOpen && window.innerWidth < 768) {
                cards.forEach(other => {
                    if (other !== card && other.classList.contains('is-open')) {
                        setCardOpen(other, false);
                    }
                });
            }
            setCardOpen(card, willOpen);
            syncToggleAllButton();
        });
    });

    if (toggleAllBtn) {
        toggleAllBtn.addEventListener('click', () => {
            const shouldOpen = toggleAllBtn.dataset.state !== 'open';
            getVisibleCards().forEach((c, idx) => {
                setTimeout(() => setCardOpen(c, shouldOpen), Math.min(idx * 30, 220));
            });
            setTimeout(syncToggleAllButton, 260);
        });
    }

    // ── 6. Filtering + Cascade Wave Animation + Live Highlight ──
    function applyFilters(animatePop = false) {
        const rawQuery = (searchInput ? searchInput.value : '').trim();
        const q = rawQuery.toLowerCase();

        if (clearBtn) {
            clearBtn.classList.toggle('hidden', rawQuery.length === 0);
            clearBtn.classList.toggle('inline-flex', rawQuery.length > 0);
        }
        if (searchKbd) {
            searchKbd.classList.toggle('sm:inline-flex', rawQuery.length === 0);
            searchKbd.classList.toggle('hidden', rawQuery.length > 0);
        }
        if (showAllBtn) {
            const filtered = activeCat !== 'all' || rawQuery.length > 0;
            showAllBtn.classList.toggle('hidden', !filtered);
            showAllBtn.classList.toggle('inline-flex', filtered);
        }

        let visibleCount = 0;
        let popDelay = 0;

        cards.forEach(card => {
            const cardCat = card.dataset.category || '';
            const qText   = card.dataset.question || '';
            const aText   = card.dataset.answer || '';
            const origQ   = card.dataset.originalQuestion || '';
            const qEl     = card.querySelector('.faq-question-text');

            const catMatch   = (activeCat === 'all' || activeCat === cardCat);
            const queryMatch = !q || qText.includes(q) || aText.includes(q);
            const show       = catMatch && queryMatch;

            card.style.display = show ? 'block' : 'none';

            if (qEl) {
                if (show && rawQuery.length > 0) {
                    const safeOrig = escapeHtml(origQ);
                    const rx = new RegExp('(' + escapeRegex(escapeHtml(rawQuery)) + ')', 'gi');
                    qEl.innerHTML = safeOrig.replace(rx, '<mark class="faq-mark">$1</mark>');
                } else {
                    qEl.textContent = origQ;
                }
            }

            if (show) {
                visibleCount++;
                if (animatePop) {
                    card.classList.remove('bento-pop');
                    void card.offsetWidth;
                    card.style.animationDelay = Math.min(popDelay, 420) + 'ms';
                    card.classList.add('bento-pop');
                    popDelay += 60;
                }
            }
        });

        if (countChipEl) countChipEl.textContent = visibleCount + ' Pertanyaan';
        if (searchTagEl) {
            if (rawQuery) {
                searchTagEl.innerHTML = 'untuk "<strong>' + escapeHtml(rawQuery) + '</strong>"';
                searchTagEl.classList.remove('hidden');
            } else {
                searchTagEl.textContent = '';
                searchTagEl.classList.add('hidden');
            }
        }
        if (emptyState) {
            const isEmpty = visibleCount === 0 && cards.length > 0;
            emptyState.classList.toggle('hidden', !isEmpty);
            if (emptyQueryEl) emptyQueryEl.textContent = '"' + rawQuery + '"';
        }

        syncToggleAllButton();
    }

    function selectCategory(cat, labelText, shouldScroll = false) {
        activeCat = cat || 'all';
        tiles.forEach(t => t.classList.toggle('is-active', t.dataset.cat === activeCat));
        deckPills.forEach(p => p.classList.toggle('is-active', p.dataset.cat === activeCat));
        moveMagicPill(false);

        if (activeLabelEl) {
            activeLabelEl.textContent = activeCat === 'all' ? 'Semua Pertanyaan' : labelText;
        }
        applyFilters(true);
        if (shouldScroll && deckSection) {
            deckSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    // Bento tile clicks & keyboard support
    tiles.forEach(tile => {
        const handleSelect = () => {
            const titleEl = tile.querySelector('.bento-title');
            const label = tile.dataset.cat === 'all'
                ? 'Semua Pertanyaan'
                : (titleEl ? titleEl.textContent.trim() : tile.dataset.cat);
            selectCategory(tile.dataset.cat, label, true);
        };
        tile.addEventListener('click', handleSelect);
        tile.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                handleSelect();
            }
        });
    });

    // Sticky deck category pills
    deckPills.forEach(pill => {
        pill.addEventListener('click', () => {
            const cat = pill.dataset.cat || 'all';
            const label = cat === 'all' ? 'Semua Pertanyaan' : pill.textContent.trim();
            selectCategory(cat, label, false);
        });
    });

    // Spotlight jump to specific FAQ card
    function jumpToCard(targetId) {
        if (activeCat !== 'all') selectCategory('all', 'Semua Pertanyaan', false);
        if (searchInput && searchInput.value) {
            searchInput.value = '';
            applyFilters(false);
        }
        const targetCard = document.getElementById(targetId);
        if (!targetCard) return;
        setCardOpen(targetCard, true);
        syncToggleAllButton();
        targetCard.classList.remove('is-spotlight');
        void targetCard.offsetWidth;
        targetCard.classList.add('is-spotlight');
        targetCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
        setTimeout(() => targetCard.classList.remove('is-spotlight'), 2400);
    }

    document.querySelectorAll('.bento-jump-btn').forEach(btn => {
        btn.addEventListener('click', () => jumpToCard(btn.dataset.targetId));
    });

    // Live search + keyboard shortcuts ('/' & 'Escape')
    if (searchInput) {
        searchInput.addEventListener('input', () => applyFilters(false));
        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && searchInput.value) {
                resetAll();
                searchInput.blur();
            }
        });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === '/' && document.activeElement !== searchInput && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) {
            e.preventDefault();
            if (searchInput) {
                searchInput.focus();
                searchInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });

    function resetAll() {
        if (searchInput) searchInput.value = '';
        selectCategory('all', 'Semua Pertanyaan', false);
    }

    if (clearBtn) clearBtn.addEventListener('click', resetAll);
    if (emptyResetBtn) emptyResetBtn.addEventListener('click', resetAll);
    if (showAllBtn) showAllBtn.addEventListener('click', resetAll);

    // Quick search chips
    quickChips.forEach(chip => {
        chip.addEventListener('click', () => {
            if (!searchInput) return;
            searchInput.value = chip.dataset.query || '';
            activeCat = 'all';
            tiles.forEach(t => t.classList.toggle('is-active', t.dataset.cat === 'all'));
            deckPills.forEach(p => p.classList.toggle('is-active', p.dataset.cat === 'all'));
            moveMagicPill(false);
            if (activeLabelEl) activeLabelEl.textContent = 'Hasil Pencarian';
            applyFilters(true);
            if (deckSection) deckSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    // Helpful feedback micro-UX
    document.querySelectorAll('.faq-fb-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const wrap = btn.closest('.faq-feedback-wrap');
            const card = btn.closest('.bento-faq-card');
            if (!wrap) return;
            if (btn.dataset.helpful === 'yes') {
                wrap.innerHTML = '<span class="inline-flex items-center gap-1 text-dhs-navy font-semibold"><span class="material-icons text-sm text-primary">check_circle</span> Terima kasih atas masukannya!</span>';
            } else {
                wrap.innerHTML = '<span class="inline-flex items-center gap-1 text-slate-600 font-medium">Masih bingung? Klik <strong>Tanya WA</strong> &rarr;</span>';
                const waCta = card ? card.querySelector('.faq-wa-cta') : null;
                if (waCta) {
                    waCta.classList.add('px-2.5', 'py-1', 'rounded-lg', 'bg-primary', 'text-white');
                    waCta.classList.remove('text-primary');
                }
            }
        });
    });

    // Copy question deep-link with floating toast
    document.querySelectorAll('.faq-copy-link').forEach(btn => {
        btn.addEventListener('click', () => {
            const anchor = btn.dataset.anchor;
            const url = window.location.origin + window.location.pathname + '#' + anchor;
            const label = btn.querySelector('.faq-copy-label');
            const done = () => {
                showToast('Tautan pertanyaan berhasil disalin!');
                if (!label) return;
                const prev = label.textContent;
                label.textContent = 'Tersalin!';
                btn.classList.add('text-primary');
                setTimeout(() => {
                    label.textContent = prev;
                    btn.classList.remove('text-primary');
                }, 2000);
            };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(url).then(done).catch(() => {});
            } else {
                const ta = document.createElement('textarea');
                ta.value = url;
                ta.style.position = 'fixed';
                ta.style.left = '-9999px';
                document.body.appendChild(ta);
                ta.select();
                try { document.execCommand('copy'); done(); } catch (e) {}
                document.body.removeChild(ta);
            }
        });
    });

    // Floating Back-to-Bento Hub Pill
    if (backHubBtn && bentoHubEl && deckSection) {
        window.addEventListener('scroll', () => {
            const deckTop = deckSection.getBoundingClientRect().top;
            backHubBtn.classList.toggle('is-shown', deckTop < -120);
        }, { passive: true });
        backHubBtn.addEventListener('click', () => {
            bentoHubEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    }

    // Deep-link hash support (#faq-{id})
    if (window.location.hash && window.location.hash.startsWith('#faq-')) {
        setTimeout(() => jumpToCard(window.location.hash.slice(1)), 420);
    }
});
</script>
@endpush
