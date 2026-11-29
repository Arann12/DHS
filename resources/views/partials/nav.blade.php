<nav id="main-nav"
    class="fixed top-0 left-0 right-0 w-full z-50 py-2.5 sm:py-3.5 min-h-[60px] md:min-h-[64px] px-4 sm:px-6 md:px-8 lg:px-14 xl:px-16 flex justify-between items-center nav-transparent">

    <!-- ── Soft Moving White Ambient Glow Layer (overflow clipped safely without clipping dropdowns) ── -->
    <div class="nav-ambient-glow" aria-hidden="true">
        <span class="nav-glow-orb nav-glow-orb-1"></span>
        <span class="nav-glow-orb nav-glow-orb-2"></span>
    </div>

    <!-- ── Left Menu: Beranda, Tentang Kami, Akademi, Layanan ── -->
    <div class="relative z-10 hidden lg:flex items-center justify-start lg:space-x-5 xl:space-x-8 text-[11px] xl:text-xs font-light tracking-wide flex-1">
        <a class="nav-link whitespace-nowrap hover:opacity-70 transition-opacity {{ Request::is('/') ? 'nav-link-active' : '' }}"
            href="/"><span data-id="Beranda" data-en="Home">Beranda</span></a>
        <a class="nav-link whitespace-nowrap hover:opacity-70 transition-opacity {{ Request::is('tentang-kami') ? 'nav-link-active' : '' }}"
            href="/tentang-kami"><span data-id="Tentang Kami" data-en="About Us">Tentang Kami</span></a>
        <a class="nav-link whitespace-nowrap hover:opacity-70 transition-opacity {{ Request::is('akademi') ? 'nav-link-active' : '' }}"
            href="/akademi"><span data-id="Akademi" data-en="Academy">Akademi</span></a>
        <a class="nav-link whitespace-nowrap hover:opacity-70 transition-opacity {{ Request::is('layanan*') || Request::is('pengajuan*') ? 'nav-link-active' : '' }}"
            href="/layanan"><span data-id="Layanan" data-en="Services">Layanan</span></a>
    </div>

    <!-- ── Centered Logo (Absolute 50% Centered) ── -->
    <a class="nav-logo z-10 absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 flex items-center justify-center focus:outline-none transition-transform hover:scale-105"
        href="/">
        <img src="{{ isset($navLogo) ? asset(ltrim($navLogo, '/')) : asset('image/LogoDHS.png') }}" alt="Logo DHS"
            class="h-8 sm:h-9 md:h-10 lg:h-11 w-auto object-contain shrink-0"
            style="max-height: 44px; width: auto; aspect-ratio: auto; image-rendering: -webkit-optimize-contrast;">
    </a>

    <!-- ── Right Menu: Berita, FAQ, Formulir Pendaftaran, Language ── -->
    <div class="relative z-10 hidden lg:flex items-center justify-end lg:space-x-5 xl:space-x-8 text-[11px] xl:text-xs font-light tracking-wide flex-1">
        <a class="nav-link whitespace-nowrap hover:opacity-70 transition-opacity {{ Request::is('berita') ? 'nav-link-active' : '' }}"
            href="/berita"><span data-id="Berita" data-en="News">Berita</span></a>
        <a class="nav-link whitespace-nowrap hover:opacity-70 transition-opacity {{ Request::is('faq') ? 'nav-link-active' : '' }}"
            href="/faq"><span data-id="FAQ" data-en="FAQ">FAQ</span></a>
        <a class="nav-link whitespace-nowrap hover:opacity-70 transition-opacity {{ Request::is('formulir-pendaftaran') ? 'nav-link-active' : '' }}"
            href="/formulir-pendaftaran"><span data-id="Formulir Pendaftaran" data-en="Registration Form">Formulir
                Pendaftaran</span></a>

        <!-- Language Dropdown -->
        <div class="relative" id="nav-lang-switcher">
            <button class="nav-link hover:opacity-70 transition-opacity flex items-center gap-1" onclick="toggleNavLangMenu(event)">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12.87 15.07l-2.54-2.51.03-.03A17.52 17.52 0 0014.07 6H17V4h-7V2H8v2H1v2h11.17C11.5 7.92 10.44 9.75 9 11.35 8.07 10.32 7.3 9.19 6.69 8h-2c.73 1.63 1.73 3.17 2.98 4.56l-5.09 5.02L4 19l5-5 3.11 3.11.76-2.04M18.5 10h-2L12 22h2l1.12-3h4.75L21 22h2l-4.5-12m-2.62 7l1.62-4.33L19.12 17h-3.24z"/>
                </svg>
                <span>ID</span>
            </button>
            <div id="nav-lang-menu" class="nav-lang-menu">
                <button onclick="switchLang('id')"><img src="https://flagcdn.com/w20/id.png" alt="ID" class="nav-lang-flag"> Indonesia</button>
                <button onclick="switchLang('en')"><img src="https://flagcdn.com/w20/gb.png" alt="EN" class="nav-lang-flag"> English</button>
                <button onclick="switchLang('ja')"><img src="https://flagcdn.com/w20/jp.png" alt="JA" class="nav-lang-flag"> 日本語</button>
                <button onclick="switchLang('ko')"><img src="https://flagcdn.com/w20/kr.png" alt="KO" class="nav-lang-flag"> 한국어</button>
                <button onclick="switchLang('zh-CN')"><img src="https://flagcdn.com/w20/cn.png" alt="ZH" class="nav-lang-flag"> 中文</button>
                <button onclick="switchLang('ar')"><img src="https://flagcdn.com/w20/sa.png" alt="AR" class="nav-lang-flag"> العربية</button>
                <button onclick="switchLang('fr')"><img src="https://flagcdn.com/w20/fr.png" alt="FR" class="nav-lang-flag"> Français</button>
                <button onclick="switchLang('de')"><img src="https://flagcdn.com/w20/de.png" alt="DE" class="nav-lang-flag"> Deutsch</button>
                <button onclick="switchLang('es')"><img src="https://flagcdn.com/w20/es.png" alt="ES" class="nav-lang-flag"> Español</button>
                <button onclick="switchLang('it')"><img src="https://flagcdn.com/w20/it.png" alt="IT" class="nav-lang-flag"> Italiano</button>
                <button onclick="switchLang('pt')"><img src="https://flagcdn.com/w20/pt.png" alt="PT" class="nav-lang-flag"> Português</button>
                <button onclick="switchLang('ru')"><img src="https://flagcdn.com/w20/ru.png" alt="RU" class="nav-lang-flag"> Русский</button>
                <button onclick="switchLang('th')"><img src="https://flagcdn.com/w20/th.png" alt="TH" class="nav-lang-flag"> ไทย</button>
                <button onclick="switchLang('vi')"><img src="https://flagcdn.com/w20/vn.png" alt="VI" class="nav-lang-flag"> Tiếng Việt</button>
                <button onclick="switchLang('ms')"><img src="https://flagcdn.com/w20/my.png" alt="MS" class="nav-lang-flag"> Bahasa Melayu</button>
                <button onclick="switchLang('tl')"><img src="https://flagcdn.com/w20/ph.png" alt="TL" class="nav-lang-flag"> Filipino</button>
                <button onclick="switchLang('hi')"><img src="https://flagcdn.com/w20/in.png" alt="HI" class="nav-lang-flag"> हिन्दी</button>
                <button onclick="switchLang('nl')"><img src="https://flagcdn.com/w20/nl.png" alt="NL" class="nav-lang-flag"> Nederlands</button>
            </div>
        </div>
    </div>

    <!-- ── Mobile & Tablet Portrait Menu Toggle Button (< 1024px) — Opsi 1A 2-Line Architectural Morph ── -->
    <button id="mobile-menu-btn" type="button"
        class="relative z-10 lg:hidden focus:outline-none ml-auto w-10 h-10 rounded-xl flex items-center justify-center border transition-all duration-300 cursor-pointer"
        onclick="toggleMobileMenu()" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-menu">
        <span class="dhs-hb-wrap" aria-hidden="true">
            <span class="dhs-hb-line dhs-hb-line-1"></span>
            <span class="dhs-hb-line dhs-hb-line-2"></span>
        </span>
    </button>

</nav>

<!-- ── FLOATING FROSTED NAVY-GLASS MOBILE & TABLET NAVIGATION SHEET (OPSI 1A) ── -->
<div id="mobile-menu" class="lg:hidden" aria-hidden="true" onclick="if(event.target === this) closeMobileMenu()">
    <div class="dhs-mobile-glass-sheet">
        {{-- Top Specular Glass Edge & Ambient Soft White Glow (Matches Desktop Glass Navbar) --}}
        <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/45 to-transparent"></div>
        <div class="pointer-events-none absolute -top-16 left-1/2 -translate-x-1/2 w-72 h-32 rounded-full bg-white/[0.12] blur-2xl"></div>

        {{-- Navigation Links --}}
        <div class="relative z-10 space-y-1">
            {{-- 1. Beranda --}}
            <a href="/" onclick="closeMobileMenu()"
               class="dhs-mobile-nav-card dhs-mobile-item group {{ Request::is('/') ? 'active' : '' }}">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="dhs-nav-icon-box">
                        <span class="material-icons text-[18px]">home</span>
                    </span>
                    <span class="dhs-nav-title" data-id="Beranda" data-en="Home">Beranda</span>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    @if(Request::is('/'))
                        <span class="w-2 h-2 rounded-full bg-red-400 shadow-[0_0_8px_rgba(248,113,113,0.8)]"></span>
                    @endif
                    <span class="material-icons dhs-nav-arrow">chevron_right</span>
                </div>
            </a>

            {{-- 2. Tentang Kami --}}
            <a href="/tentang-kami" onclick="closeMobileMenu()"
               class="dhs-mobile-nav-card dhs-mobile-item group {{ Request::is('tentang*') ? 'active' : '' }}">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="dhs-nav-icon-box">
                        <span class="material-icons text-[18px]">corporate_fare</span>
                    </span>
                    <span class="dhs-nav-title" data-id="Tentang Kami" data-en="About Us">Tentang Kami</span>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    @if(Request::is('tentang*'))
                        <span class="w-2 h-2 rounded-full bg-red-400 shadow-[0_0_8px_rgba(248,113,113,0.8)]"></span>
                    @endif
                    <span class="material-icons dhs-nav-arrow">chevron_right</span>
                </div>
            </a>

            {{-- 3. Akademi --}}
            <a href="/akademi" onclick="closeMobileMenu()"
               class="dhs-mobile-nav-card dhs-mobile-item group {{ Request::is('akademi*') || Request::is('program*') ? 'active' : '' }}">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="dhs-nav-icon-box">
                        <span class="material-icons text-[18px]">school</span>
                    </span>
                    <span class="dhs-nav-title" data-id="Akademi" data-en="Academy">Akademi</span>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    @if(Request::is('akademi*') || Request::is('program*'))
                        <span class="w-2 h-2 rounded-full bg-red-400 shadow-[0_0_8px_rgba(248,113,113,0.8)]"></span>
                    @endif
                    <span class="material-icons dhs-nav-arrow">chevron_right</span>
                </div>
            </a>

            {{-- 4. Layanan --}}
            <a href="/layanan" onclick="closeMobileMenu()"
               class="dhs-mobile-nav-card dhs-mobile-item group {{ Request::is('layanan*') || Request::is('pengajuan*') ? 'active' : '' }}">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="dhs-nav-icon-box">
                        <span class="material-icons text-[18px]">verified_user</span>
                    </span>
                    <span class="dhs-nav-title" data-id="Layanan" data-en="Services">Layanan</span>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    @if(Request::is('layanan*') || Request::is('pengajuan*'))
                        <span class="w-2 h-2 rounded-full bg-red-400 shadow-[0_0_8px_rgba(248,113,113,0.8)]"></span>
                    @endif
                    <span class="material-icons dhs-nav-arrow">chevron_right</span>
                </div>
            </a>

            {{-- 5. Berita --}}
            <a href="/berita" onclick="closeMobileMenu()"
               class="dhs-mobile-nav-card dhs-mobile-item group {{ Request::is('berita*') ? 'active' : '' }}">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="dhs-nav-icon-box">
                        <span class="material-icons text-[18px]">newspaper</span>
                    </span>
                    <span class="dhs-nav-title" data-id="Berita" data-en="News">Berita</span>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    @if(Request::is('berita*'))
                        <span class="w-2 h-2 rounded-full bg-red-400 shadow-[0_0_8px_rgba(248,113,113,0.8)]"></span>
                    @endif
                    <span class="material-icons dhs-nav-arrow">chevron_right</span>
                </div>
            </a>

            {{-- 6. FAQ --}}
            <a href="/faq" onclick="closeMobileMenu()"
               class="dhs-mobile-nav-card dhs-mobile-item group {{ Request::is('faq*') ? 'active' : '' }}">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="dhs-nav-icon-box">
                        <span class="material-icons text-[18px]">help_outline</span>
                    </span>
                    <span class="dhs-nav-title" data-id="FAQ" data-en="FAQ">FAQ</span>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    @if(Request::is('faq*'))
                        <span class="w-2 h-2 rounded-full bg-red-400 shadow-[0_0_8px_rgba(248,113,113,0.8)]"></span>
                    @endif
                    <span class="material-icons dhs-nav-arrow">chevron_right</span>
                </div>
            </a>
        </div>

        {{-- Primary Registration CTA + Compact Language & WhatsApp Strip --}}
        <div class="relative z-10 mt-3 pt-3 border-t border-white/15 space-y-2.5 dhs-mobile-item">
            <a href="/formulir-pendaftaran" onclick="closeMobileMenu()"
               class="dhs-mobile-cta-btn group flex items-center justify-between gap-3 px-4 py-3 rounded-xl text-white transition-all duration-300 {{ Request::is('formulir-pendaftaran*') ? 'ring-2 ring-white/60' : '' }}">
                <span class="flex items-center gap-2.5 min-w-0">
                    <span class="w-2 h-2 rounded-full bg-white animate-pulse shrink-0"></span>
                    <span class="text-xs sm:text-[13px] font-bold tracking-[0.1em] uppercase truncate" data-id="Formulir Pendaftaran" data-en="Registration Form">Formulir Pendaftaran</span>
                </span>
                <span class="material-icons text-lg transition-transform duration-300 group-hover:translate-x-1">arrow_forward</span>
            </a>

            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-1.5">
                    <button type="button" onclick="switchLang('id'); closeMobileMenu();" class="dhs-lang-pill" title="Bahasa Indonesia">
                        <img src="https://flagcdn.com/w20/id.png" alt="ID" class="w-3.5 h-2.5 rounded-2xs object-cover" />
                        <span>ID</span>
                    </button>
                    <button type="button" onclick="switchLang('en'); closeMobileMenu();" class="dhs-lang-pill" title="English">
                        <img src="https://flagcdn.com/w20/gb.png" alt="EN" class="w-3.5 h-2.5 rounded-2xs object-cover" />
                        <span>EN</span>
                    </button>
                    <button type="button" onclick="switchLang('ja'); closeMobileMenu();" class="dhs-lang-pill" title="日本語">
                        <img src="https://flagcdn.com/w20/jp.png" alt="JA" class="w-3.5 h-2.5 rounded-2xs object-cover" />
                        <span>JA</span>
                    </button>
                    <button type="button" onclick="switchLang('ko'); closeMobileMenu();" class="dhs-lang-pill" title="한국어">
                        <img src="https://flagcdn.com/w20/kr.png" alt="KO" class="w-3.5 h-2.5 rounded-2xs object-cover" />
                        <span>KO</span>
                    </button>
                </div>

                <a href="https://wa.me/6281246319966?text=Halo%20Denpasar%20Hotel%20School%2C%20saya%20ingin%20konsultasi%20pendaftaran"
                   target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 border border-white/18 text-white text-[11px] font-semibold transition-all active:scale-95 shrink-0">
                    <svg class="w-3.5 h-3.5 text-emerald-300 shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    <span>WhatsApp</span>
                </a>
            </div>
        </div>
    </div>
</div>


<style>
    /* Base style for sticky nav (includes smooth slow top-to-bottom reveal transition) */
    #main-nav {
        position: fixed !important;
        width: 100%;
        left: 0;
        top: 0;
        z-index: 50;
        transition: transform 1.05s cubic-bezier(0.16, 1, 0.3, 1),
            opacity 0.9s cubic-bezier(0.16, 1, 0.3, 1),
            filter 0.85s cubic-bezier(0.16, 1, 0.3, 1),
            background 0.45s cubic-bezier(0.25, 1, 0.5, 1),
            backdrop-filter 0.45s cubic-bezier(0.25, 1, 0.5, 1),
            -webkit-backdrop-filter 0.45s cubic-bezier(0.25, 1, 0.5, 1),
            border-color 0.45s cubic-bezier(0.25, 1, 0.5, 1),
            box-shadow 0.45s cubic-bezier(0.25, 1, 0.5, 1),
            padding 0.4s cubic-bezier(0.25, 1, 0.5, 1) !important;
    }

    /* ── Soft Auto-Moving Patterned White Spotlight Glow inside Navbar ── */
    .nav-ambient-glow {
        position: absolute;
        inset: 0;
        overflow: hidden;
        pointer-events: none;
        z-index: 0;
        transition: opacity 0.6s ease;
    }
    .nav-transparent .nav-ambient-glow {
        opacity: 0.55;
    }
    .nav-glass .nav-ambient-glow {
        opacity: 1;
    }
    #main-nav.menu-open .nav-ambient-glow {
        opacity: 0.25;
    }

    .nav-glow-orb {
        position: absolute;
        top: 50%;
        left: 0;
        border-radius: 9999px;
        pointer-events: none;
        will-change: transform, opacity;
    }

    /* Primary soft white spotlight gliding in rhythmic figure-8 wave */
    .nav-glow-orb-1 {
        width: 440px;
        height: 150px;
        margin-top: -75px;
        background: radial-gradient(ellipse at center,
            rgba(255, 255, 255, 0.19) 0%,
            rgba(235, 244, 255, 0.09) 42%,
            rgba(255, 255, 255, 0) 72%);
        animation: navOrbPatternA 16s cubic-bezier(0.45, 0.05, 0.55, 0.95) infinite;
    }

    /* Secondary counter-phase soft white glow */
    .nav-glow-orb-2 {
        width: 340px;
        height: 130px;
        margin-top: -65px;
        background: radial-gradient(ellipse at center,
            rgba(255, 255, 255, 0.14) 0%,
            rgba(235, 244, 255, 0.06) 45%,
            rgba(255, 255, 255, 0) 74%);
        animation: navOrbPatternB 21s cubic-bezier(0.45, 0.05, 0.55, 0.95) infinite;
    }

    @keyframes navOrbPatternA {
        0%   { transform: translate3d(-12vw, -10px, 0) scale(0.95); opacity: 0.65; }
        25%  { transform: translate3d(26vw, 12px, 0) scale(1.1);   opacity: 1; }
        50%  { transform: translate3d(68vw, -10px, 0) scale(0.96); opacity: 0.85; }
        75%  { transform: translate3d(34vw, 10px, 0) scale(1.08);  opacity: 0.95; }
        100% { transform: translate3d(-12vw, -10px, 0) scale(0.95); opacity: 0.65; }
    }

    @keyframes navOrbPatternB {
        0%   { transform: translate3d(82vw, 10px, 0) scale(1.05);  opacity: 0.7; }
        30%  { transform: translate3d(44vw, -12px, 0) scale(0.94); opacity: 0.95; }
        60%  { transform: translate3d(8vw, 12px, 0) scale(1.08);   opacity: 0.85; }
        85%  { transform: translate3d(52vw, -8px, 0) scale(0.98);  opacity: 0.9; }
        100% { transform: translate3d(82vw, 10px, 0) scale(1.05);  opacity: 0.7; }
    }

    @media (prefers-reduced-motion: reduce) {
        .nav-glow-orb-1, .nav-glow-orb-2 { animation: none !important; }
    }

    /* ── Top state: Crystal-Clear Transparent Glass (kaca bening di paling atas) ── */
    .nav-transparent {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.14) 0%, rgba(255, 255, 255, 0.04) 100%);
        backdrop-filter: blur(10px) saturate(145%);
        -webkit-backdrop-filter: blur(10px) saturate(145%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.22);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.22), 0 4px 20px rgba(15, 36, 64, 0.08);
    }

    /* When mobile menu is open, keep top navbar Frosted Navy Glass (matching desktop .nav-glass!) */
    #main-nav.menu-open {
        background: rgba(15, 36, 64, 0.84) !important;
        backdrop-filter: blur(22px) saturate(155%) !important;
        -webkit-backdrop-filter: blur(22px) saturate(155%) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.18) !important;
        box-shadow: 0 10px 30px rgba(15, 36, 64, 0.24) !important;
    }

    .nav-transparent .nav-logo,
    .nav-transparent .nav-link {
        color: #ffffff;
        text-shadow: 0 1px 4px rgba(0, 0, 0, 0.45);
    }

    .nav-transparent .nav-link-active {
        border-bottom: 2px solid #C53030;
        padding-bottom: 4px;
        color: #ffffff;
        text-shadow: 0 1px 4px rgba(0, 0, 0, 0.5);
    }


    /* ── Scrolled state: Deeper Solid Navy Glass ── */
    .nav-glass {
        background: rgba(15, 36, 64, 0.94);
        backdrop-filter: blur(20px) saturate(140%);
        -webkit-backdrop-filter: blur(20px) saturate(140%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.10);
        box-shadow: 0 10px 30px rgba(15, 36, 64, 0.28);
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
    }

    .nav-glass .nav-logo,
    .nav-glass .nav-link {
        color: #ffffff;
    }

    .nav-glass .nav-link-active {
        border-bottom: 2px solid #C53030;
        padding-bottom: 4px;
        color: #ffffff;
    }

    @media (max-height: 500px) and (orientation: landscape) {
        #main-nav { padding-top: 0.4rem; padding-bottom: 0.4rem; min-height: 56px; }
        .nav-logo img { height: 28px !important; }
    }

    /* ─── Mobile Toggle Button (Opsi 1A: Frosted Glass Squircle + 2-Line Architectural Morph) ─── */
    #mobile-menu-btn {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.26);
        color: #ffffff;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.22);
    }
    .nav-glass #mobile-menu-btn {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.24);
        color: #ffffff;
    }
    #main-nav.menu-open #mobile-menu-btn {
        background: rgba(255, 255, 255, 0.20) !important;
        border-color: rgba(255, 255, 255, 0.44) !important;
        color: #ffffff !important;
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.12) !important;
    }

    .dhs-hb-wrap {
        position: relative;
        width: 18px;
        height: 14px;
        display: block;
    }
    .dhs-hb-line {
        position: absolute;
        right: 0;
        top: 50%;
        height: 2px;
        margin-top: -1px;
        border-radius: 9999px;
        background-color: currentColor;
        transform-origin: center center;
        transition:
            transform 0.42s cubic-bezier(0.22, 1, 0.36, 1),
            width 0.36s cubic-bezier(0.22, 1, 0.36, 1),
            background-color 0.3s ease;
    }
    .dhs-hb-line-1 {
        width: 18px;
        transform: translateY(-4px) rotate(0deg);
    }
    .dhs-hb-line-2 {
        width: 12px;
        transform: translateY(4px) rotate(0deg);
    }
    #mobile-menu-btn:hover .dhs-hb-line-2 {
        width: 15px;
    }
    #mobile-menu-btn.active .dhs-hb-line-1 {
        width: 18px;
        transform: translateY(0) rotate(45deg);
    }
    #mobile-menu-btn.active .dhs-hb-line-2 {
        width: 18px;
        transform: translateY(0) rotate(-45deg);
    }

    /* ─── Floating Frosted Navy-Glass Mobile Navigation Sheet (Opsi 1A) ─── */
    #mobile-menu {
        position: fixed;
        top: 60px;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 60;
        padding: 10px 12px 16px;
        background: rgba(8, 18, 34, 0.24);
        backdrop-filter: blur(2px);
        -webkit-backdrop-filter: blur(2px);
        visibility: hidden;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                    visibility 0.32s ease;
    }

    #mobile-menu.is-open {
        visibility: visible;
        opacity: 1;
        pointer-events: auto;
    }

    .dhs-mobile-glass-sheet {
        position: relative;
        overflow-x: hidden;
        overflow-y: auto;
        max-height: calc(100dvh - 84px);
        -webkit-overflow-scrolling: touch;
        border-radius: 22px;
        padding: 14px;
        background: linear-gradient(165deg, rgba(24, 56, 98, 0.82) 0%, rgba(15, 36, 64, 0.88) 100%);
        backdrop-filter: blur(26px) saturate(165%);
        -webkit-backdrop-filter: blur(26px) saturate(165%);
        border: 1px solid rgba(255, 255, 255, 0.24);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.30),
            0 28px 64px -16px rgba(8, 18, 34, 0.58);
        transform: translateY(-12px) scale(0.985);
        opacity: 0;
        transition:
            transform 0.42s cubic-bezier(0.22, 1, 0.36, 1),
            opacity 0.34s cubic-bezier(0.22, 1, 0.36, 1);
    }

    #mobile-menu.is-open .dhs-mobile-glass-sheet {
        transform: translateY(0) scale(1);
        opacity: 1;
    }

    @media (min-width: 640px) {
        #mobile-menu {
            top: 68px;
            padding: 12px 20px 20px;
        }
        #mobile-menu .dhs-mobile-glass-sheet {
            max-width: 520px;
            max-height: calc(100dvh - 96px);
            margin: 0 auto;
            padding: 16px;
        }
    }

    @media (min-width: 1024px) {
        #mobile-menu,
        #mobile-menu.is-open {
            display: none !important;
        }
    }

    /* Staggered Item Cascading Animation */
    .dhs-mobile-item {
        opacity: 0;
        transform: translateY(8px);
        transition: opacity 0.34s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.38s cubic-bezier(0.22, 1, 0.36, 1);
    }
    #mobile-menu.is-open .dhs-mobile-item { opacity: 1; transform: translateY(0); }
    #mobile-menu.is-open .dhs-mobile-item:nth-child(1) { transition-delay: 25ms; }
    #mobile-menu.is-open .dhs-mobile-item:nth-child(2) { transition-delay: 50ms; }
    #mobile-menu.is-open .dhs-mobile-item:nth-child(3) { transition-delay: 75ms; }
    #mobile-menu.is-open .dhs-mobile-item:nth-child(4) { transition-delay: 100ms; }
    #mobile-menu.is-open .dhs-mobile-item:nth-child(5) { transition-delay: 125ms; }
    #mobile-menu.is-open .dhs-mobile-item:nth-child(6) { transition-delay: 150ms; }
    #mobile-menu.is-open .dhs-mobile-item:nth-child(7) { transition-delay: 175ms; }

    /* Interactive Frosted Glass Nav Row */
    .dhs-mobile-nav-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.6rem 0.8rem;
        border-radius: 0.9rem;
        background: transparent;
        border: 1px solid transparent;
        text-decoration: none;
        transition: background-color 0.25s ease, border-color 0.25s ease, transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .dhs-mobile-nav-card:hover,
    .dhs-mobile-nav-card:active {
        background: rgba(255, 255, 255, 0.10);
        border-color: rgba(255, 255, 255, 0.16);
        transform: translateX(2px);
    }
    .dhs-mobile-nav-card.active {
        background: rgba(255, 255, 255, 0.15);
        border-color: rgba(255, 255, 255, 0.26);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.18), 0 6px 18px -8px rgba(0, 0, 0, 0.28);
    }
    .dhs-nav-icon-box {
        width: 2rem;
        height: 2rem;
        border-radius: 0.65rem;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.10);
        border: 1px solid rgba(255, 255, 255, 0.16);
        color: rgba(255, 255, 255, 0.9);
        transition: all 0.25s ease;
    }
    .dhs-mobile-nav-card.active .dhs-nav-icon-box {
        background: #C53030;
        border-color: rgba(255, 255, 255, 0.28);
        color: #ffffff;
    }
    .dhs-nav-title {
        font-size: 0.9rem;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.94);
        letter-spacing: 0.01em;
        transition: color 0.2s ease;
    }
    .dhs-mobile-nav-card.active .dhs-nav-title {
        font-weight: 700;
        color: #ffffff;
    }
    .dhs-nav-arrow {
        color: rgba(255, 255, 255, 0.45);
        font-size: 1.1rem !important;
        transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), color 0.2s ease;
    }
    .dhs-mobile-nav-card:hover .dhs-nav-arrow,
    .dhs-mobile-nav-card.active .dhs-nav-arrow {
        transform: translateX(2px);
        color: #ffffff;
    }

    /* Primary Registration Button inside Glass Sheet */
    .dhs-mobile-cta-btn {
        background: linear-gradient(135deg, #C53030 0%, #9B2C2C 100%);
        border: 1px solid rgba(255, 255, 255, 0.24);
        box-shadow: 0 10px 24px -8px rgba(197, 48, 48, 0.55);
        text-decoration: none;
    }
    .dhs-mobile-cta-btn:hover {
        filter: brightness(1.06);
    }

    /* Compact Glass Language Pills */
    .dhs-lang-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.3rem;
        padding: 0.35rem 0.5rem;
        border-radius: 0.55rem;
        background: rgba(255, 255, 255, 0.10);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: rgba(255, 255, 255, 0.92);
        font-size: 0.68rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .dhs-lang-pill:hover,
    .dhs-lang-pill:active {
        background: rgba(255, 255, 255, 0.22);
        border-color: rgba(255, 255, 255, 0.36);
        color: #ffffff;
    }

    /* ── Navbar Language Dropdown ── */
    .nav-lang-menu {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        background: #ffffff;
        border: 1px solid rgba(0,0,0,0.1);
        border-radius: 10px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        width: 180px;
        max-height: 320px;
        overflow-y: auto;
        padding: 4px 0;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-8px);
        transition: all 0.2s ease;
        z-index: 100;
    }
    .nav-lang-menu.nav-lang-show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    .nav-lang-flag {
        width: 18px;
        height: 12px;
        border-radius: 2px;
        object-fit: cover;
        margin-right: 8px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        vertical-align: middle;
    }
    .nav-lang-menu button {
        display: flex;
        align-items: center;
        width: 100%;
        padding: 8px 14px;
        border: none;
        background: none;
        text-align: left;
        font-size: 13px;
        font-family: 'Inter', sans-serif;
        color: #1A365D;
        cursor: pointer;
        transition: background 0.15s;
    }
    .nav-lang-menu button:hover {
        background: #F7FAFC;
    }
    .nav-lang-menu::-webkit-scrollbar {
        width: 4px;
    }
    .nav-lang-menu::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 4px;
    }
    /* Adjust dropdown position for glass nav */
    .nav-glass .nav-lang-menu {
        background: rgba(255,255,255,0.98);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }
</style>

<script>
    /* ─── Mobile menu toggle (Opsi 1A Floating Glass Sheet) ─── */
    function setMobileMenu(open) {
        var menu = document.getElementById('mobile-menu');
        var nav = document.getElementById('main-nav');
        var btn = document.getElementById('mobile-menu-btn');
        if (!menu) return;
        menu.classList.toggle('is-open', !!open);
        menu.setAttribute('aria-hidden', open ? 'false' : 'true');
        if (nav) nav.classList.toggle('menu-open', !!open);
        if (btn) {
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            btn.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
            btn.classList.toggle('active', !!open);
        }
        document.body.style.overflow = open ? 'hidden' : '';
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && isMobileMenuOpen()) {
            closeMobileMenu();
        }
    });
    function isMobileMenuOpen() {
        var menu = document.getElementById('mobile-menu');
        return !!(menu && menu.classList.contains('is-open'));
    }
    function toggleMobileMenu() {
        setMobileMenu(!isMobileMenuOpen());
    }
    function closeMobileMenu() {
        setMobileMenu(false);
    }

    /* ─── Global Language Switcher ─── */
    window.switchLang = function(lang) {
        var combo = document.querySelector('#google_translate_element2 .goog-te-combo');
        if (combo) {
            combo.value = lang;
            combo.dispatchEvent(new Event('change'));
        }
    };

    /* ─── Navbar Language Dropdown ─── */
    function toggleNavLangMenu(e) {
        if (e) e.stopPropagation();
        var menu = document.getElementById('nav-lang-menu');
        if (menu) {
            menu.classList.toggle('nav-lang-show');
        }
    }
    // Close navbar lang dropdown when clicking outside
    document.addEventListener('click', function(e) {
        var switcher = document.getElementById('nav-lang-switcher');
        var menu = document.getElementById('nav-lang-menu');
        if (menu && switcher && !switcher.contains(e.target)) {
            menu.classList.remove('nav-lang-show');
        }
    });
</script>