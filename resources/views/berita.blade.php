@extends('layouts.app')

@section('title', 'Berita & Artikel — Denpasar Hotel School')
@section('meta_description', 'Berita terbaru, kisah sukses alumni kapal pesiar & perhotelan internasional, jadwal admisi, serta kegiatan kampus Denpasar Hotel School.')
@section('og_image', $beritaHero['bg_image'] ?? '/image/hero_registration.jpg')

@push('styles')
<style>
    /* ── Luxury Hospitality Magazine & Dark-Navy Spotlight (Slow, Smooth Editorial Motion) ── */
    @keyframes beritaHeroZoom {
        0%   { transform: scale(1); }
        100% { transform: scale(1.045); }
    }
    .berita-hero-bg {
        animation: beritaHeroZoom 34s cubic-bezier(0.37, 0, 0.63, 1) infinite alternate;
    }

    /* Calmer, silkier scroll reveal specifically for Berita */
    .berita-page-reveal[data-reveal] {
        transition-duration: 1.2s !important;
        transition-timing-function: cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

    /* Subtle architectural grid */
    .berita-grid-bg {
        background-image:
            linear-gradient(to right, rgba(255, 255, 255, 0.045) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
        background-size: 48px 48px;
    }

    /* Smooth, unhurried Newsroom Ticker */
    @keyframes dhsTicker {
        0%   { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .berita-ticker-track {
        display: flex;
        width: max-content;
        animation: dhsTicker 58s linear infinite;
        will-change: transform;
    }
    .berita-ticker-wrap:hover .berita-ticker-track {
        animation-play-state: paused;
    }

    /* Editorial card interactions — slow & silky */
    .berita-card {
        transition: translate 0.6s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.65s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.6s cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 0.5s ease;
    }
    .berita-card:hover {
        translate: 0 -4px;
        box-shadow: 0 22px 44px -18px rgba(15, 36, 64, 0.16);
        border-color: rgba(26, 54, 93, 0.24);
    }

    .berita-img-zoom {
        transition: transform 1.15s cubic-bezier(0.16, 1, 0.3, 1);
        will-change: transform;
    }
    .group:hover .berita-img-zoom {
        transform: scale(1.045);
    }

    /* Sliding red editorial underline on hover */
    .berita-title-link {
        background-image: linear-gradient(to right, #C53030, #C53030);
        background-size: 0% 2px;
        background-repeat: no-repeat;
        background-position: left bottom;
        transition: background-size 0.6s cubic-bezier(0.16, 1, 0.3, 1), color 0.4s ease;
    }
    .group:hover .berita-title-link {
        background-size: 100% 2px;
    }

    /* Smooth arrow glide */
    .berita-arrow {
        transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .group:hover .berita-arrow {
        transform: translateX(6px);
    }

    /* View mode toggle (Grid vs List) */
    #berita-feed.is-list-view {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }
    #berita-feed.is-list-view .berita-card {
        grid-column: span 1 / span 1 !important;
    }
    #berita-feed.is-list-view .berita-card-link {
        display: grid;
        grid-template-columns: 1fr;
    }
    @media (min-width: 768px) {
        #berita-feed.is-list-view .berita-card-link {
            grid-template-columns: 320px 1fr;
        }
        #berita-feed.is-list-view .berita-thumb-box {
            height: 100%;
            min-height: 210px;
            aspect-ratio: auto;
        }
    }

    .view-toggle-btn.is-active {
        background-color: #1A365D;
        color: #ffffff;
    }

    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    @media (prefers-reduced-motion: reduce) {
        .berita-hero-bg, .berita-ticker-track { animation: none !important; }
        .berita-card, .berita-arrow, .berita-title-link { transition: none !important; }
    }
</style>
@endpush

@section('content')
    @php
        $beritaHeroImage = \App\Models\FooterSetting::where('setting_key', 'hero_image_berita')->value('setting_value');
        $beritaHeroImage = $beritaHeroImage ?: 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?q=80&w=1600&auto=format&fit=crop';

        $categoriesMap = [
            'Prestasi'    => 'Prestasi Alumni',
            'Partnership' => 'Partnership',
            'Kampus'      => 'Kampus',
            'Akademik'    => 'Akademik',
            'Kegiatan'    => 'Kegiatan',
            'Admisi'      => 'Admisi',
            'Alumni'      => 'Alumni',
            'Umum'        => 'Umum',
        ];

        $calcReadMin = function ($item) {
            $words = str_word_count(strip_tags((string) ($item->content ?? $item->excerpt ?? '')));
            return max(1, (int) ceil($words / 200));
        };

        $tickerItems = collect();
        if ($featured) {
            $tickerItems->push($featured);
        }
        foreach ($articles->take(5) as $art) {
            if (!$tickerItems->contains('id', $art->id)) {
                $tickerItems->push($art);
            }
        }
    @endphp

    <!-- ════════════════════════════════════════════════════════════════
         DARK-NAVY EDITORIAL MASTHEAD + COVER STORY SPOTLIGHT
    ═════════════════════════════════════════════════════════════════ -->
    <section class="relative bg-dhs-darknavy overflow-hidden pt-28 md:pt-32 pb-16 md:pb-20">
        <!-- Atmospheric Photo + Deep Navy Gradient -->
        <img alt="Hospitality Background"
             class="berita-hero-bg absolute inset-0 w-full h-full object-cover opacity-25"
             src="{{ $beritaHeroImage }}">
        <div class="absolute inset-0 bg-gradient-to-b from-[#0F2440]/92 via-[#1A365D]/88 to-[#0F2440]/96 z-10"></div>
        <div class="berita-grid-bg absolute inset-0 z-10 pointer-events-none opacity-65"></div>

        <div class="relative z-20 max-w-[1280px] mx-auto px-5 md:px-12 lg:px-16">
            <!-- Top Masthead Row -->
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-8 border-b border-white/15" data-reveal="fade-up">
                <div>
                    <!-- Breadcrumb -->
                    <div class="mb-4 inline-flex items-center gap-2 text-white/70 text-xs font-semibold uppercase tracking-[0.16em]">
                        <a class="hover:text-white transition-colors" href="/"><span data-id="Beranda" data-en="Home">Beranda</span></a>
                        <span class="material-icons text-sm text-primary">chevron_right</span>
                        <span class="text-white"><span data-id="Berita" data-en="News">Berita</span></span>
                    </div>

                    <div class="flex items-center gap-3 mb-2">
                        <span class="w-8 h-[2px] bg-primary"></span>
                        <span class="text-[0.68rem] uppercase tracking-[0.22em] font-semibold text-white/85">
                            DHS Journal &amp; Newsroom
                        </span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-[56px] font-serif font-bold text-white leading-[1.08]">
                        <span data-id="Berita &amp; Artikel" data-en="News &amp; Articles">Berita &amp; Artikel</span>
                    </h1>
                </div>

                <!-- Sleek White-Glass Search Bar -->
                <form action="/berita" method="GET" class="w-full lg:w-[380px]">
                    @if(request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <div class="relative flex items-center bg-white/95 backdrop-blur-sm rounded-xl border border-white/80 shadow-lg focus-within:ring-2 focus-within:ring-primary/70 transition-all">
                        <span class="material-icons text-dhs-navy/60 text-xl pl-3.5 pr-1 pointer-events-none">search</span>
                        <input name="q"
                               value="{{ request('q') }}"
                               type="text"
                               placeholder="Cari berita, prestasi, kegiatan..."
                               class="w-full py-3.5 pr-20 bg-transparent text-sm text-dhs-darknavy placeholder:text-slate-400 focus:outline-none">
                        <button type="submit"
                                class="absolute right-1.5 px-3.5 py-2 rounded-lg bg-dhs-navy hover:bg-primary text-white text-[11px] font-bold uppercase tracking-[0.1em] transition-colors cursor-pointer">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            <!-- Integrated Cover Story Spotlight (Balanced 50/50 Split) -->
            @if($featured && !request('q'))
            <div class="mt-9 berita-page-reveal" data-reveal="zoom-up">
                <a href="/berita/{{ $featured->slug }}"
                   class="group block bg-white rounded-2xl overflow-hidden shadow-[0_24px_60px_-15px_rgba(0,0,0,0.45)] border border-white/20">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">
                        <!-- Cover Image (6 cols) -->
                        <div class="lg:col-span-6 relative h-72 sm:h-96 lg:h-auto lg:min-h-[430px] overflow-hidden bg-slate-900">
                            <img class="w-full h-full object-cover berita-img-zoom"
                                 alt="{{ $featured->title }}"
                                 src="{{ $featured->thumbnail_url ?: 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?q=80&w=1600' }}">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0F2440]/70 via-transparent to-transparent"></div>

                            <!-- Floating Red Cover Story Badge -->
                            <div class="absolute top-5 left-5 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-primary text-white text-[0.65rem] font-bold uppercase tracking-[0.16em] shadow-md">
                                <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                <span data-id="Sorotan Utama" data-en="Cover Story">Sorotan Utama</span>
                            </div>

                            <!-- Bottom Image Meta -->
                            <div class="absolute bottom-4 left-5 right-5 flex items-center justify-between text-white/90 text-xs font-medium">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#0F2440]/75 backdrop-blur-sm border border-white/15">
                                    <span class="material-icons text-sm">schedule</span>
                                    {{ $calcReadMin($featured) }} menit baca
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#0F2440]/75 backdrop-blur-sm border border-white/15">
                                    <span class="material-icons text-sm">visibility</span>
                                    {{ number_format($featured->views_count ?? 0) }}
                                </span>
                            </div>
                        </div>

                        <!-- Editorial Content Panel (6 cols) -->
                        <div class="lg:col-span-6 p-7 sm:p-10 lg:p-12 flex flex-col justify-between bg-white relative">
                            <div class="hidden lg:block absolute top-0 left-0 w-1 h-full bg-primary/90"></div>

                            <div>
                                <div class="flex flex-wrap items-center gap-3 mb-5">
                                    <span class="inline-flex items-center gap-1.5 text-[0.68rem] uppercase tracking-[0.16em] font-bold text-dhs-navy bg-dhs-lightblue px-3 py-1 rounded-md">
                                        <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                        {{ $featured->category }}
                                    </span>
                                    <span class="text-xs font-medium text-slate-500">
                                        {{ $featured->published_at?->format('d M Y') ?? '' }}
                                    </span>
                                </div>

                                <h2 class="text-2xl sm:text-3xl lg:text-[34px] leading-[1.18] font-bold font-serif text-dhs-darknavy mb-4">
                                    <span class="berita-title-link pb-1">{{ $featured->title }}</span>
                                </h2>

                                <p class="text-sm sm:text-[15px] text-slate-600 leading-relaxed line-clamp-4">
                                    {!! strip_tags(Str::limit($featured->excerpt ?? $featured->content, 240)) !!}
                                </p>
                            </div>

                            <div class="mt-8 pt-5 border-t border-slate-100 flex items-center justify-between">
                                <span class="inline-flex items-center gap-2 text-xs uppercase tracking-[0.16em] font-bold text-primary">
                                    <span data-id="Baca Selengkapnya" data-en="Read Full Story">Baca Selengkapnya</span>
                                    <span class="material-icons text-base berita-arrow">arrow_forward</span>
                                </span>
                                <span class="text-[11px] uppercase tracking-[0.14em] text-slate-400 font-semibold">
                                    DHS Editorial
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endif
        </div>
    </section>

    <!-- ════════════════════════════════════════════════════════════════
         LIVE NEWSROOM TICKER (WHITE + NAVY + RED INDICATOR)
    ═════════════════════════════════════════════════════════════════ -->
    @if($tickerItems->count() > 0)
    <div class="bg-dhs-lightblue/75 border-y border-dhs-navy/10 overflow-hidden">
        <div class="max-w-[1280px] mx-auto px-5 md:px-12 lg:px-16 flex items-center gap-4 py-2.5">
            <div class="shrink-0 inline-flex items-center gap-2 px-3 py-1 rounded-md bg-primary text-white text-[10px] font-bold uppercase tracking-[0.16em]">
                <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                <span>Terbaru</span>
            </div>
            <div class="berita-ticker-wrap flex-1 overflow-hidden relative">
                <div class="berita-ticker-track items-center gap-10">
                    @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                        @foreach($tickerItems as $tItem)
                        <a href="/berita/{{ $tItem->slug }}"
                           class="inline-flex items-center gap-2.5 text-xs font-medium text-dhs-darknavy hover:text-primary transition-colors whitespace-nowrap">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-primary">{{ $tItem->category }}</span>
                            <span>{{ Str::limit($tItem->title, 70) }}</span>
                            <span class="text-dhs-navy/30">&bull;</span>
                        </a>
                        @endforeach
                    @endfor
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- ════════════════════════════════════════════════════════════════
         STICKY EDITORIAL CATEGORY FILTER & VIEW MODE BAR
    ═════════════════════════════════════════════════════════════════ -->
    <div class="sticky top-[60px] md:top-[64px] z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-5 md:px-12 lg:px-16 py-3 sm:py-3.5 flex items-center justify-between gap-4">
            <!-- Category Pills (Smooth horizontal scroll on mobile with zero squishing, full-width wrap on tablet & desktop) -->
            <div class="relative flex-1 min-w-0">
                <div id="berita-cat-scroll" class="flex items-center gap-2 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-smooth pr-6 sm:pr-0 sm:flex-wrap sm:overflow-visible" style="-webkit-overflow-scrolling: touch;">
                    <a href="{{ request('q') ? '/berita?q=' . urlencode(request('q')) : '/berita' }}"
                       @if(!request('kategori')) data-active-cat="1" @endif
                       class="shrink-0 snap-start whitespace-nowrap inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-[11px] uppercase tracking-[0.13em] font-bold border transition-all duration-300 {{ !request('kategori') ? 'bg-dhs-navy text-white border-dhs-navy shadow-sm' : 'bg-white text-dhs-darknavy border-slate-200 hover:border-dhs-navy/40 hover:bg-dhs-lightblue/50' }}">
                        @if(!request('kategori'))
                            <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0"></span>
                        @endif
                        <span>Semua</span>
                    </a>
                    @foreach($categoriesMap as $catKey => $catLabel)
                    @php
                        $isCatActive = request('kategori') === $catKey;
                        $catUrl = '/berita?kategori=' . urlencode($catKey) . (request('q') ? '&q=' . urlencode(request('q')) : '');
                    @endphp
                    <a href="{{ $catUrl }}"
                       @if($isCatActive) data-active-cat="1" @endif
                       class="shrink-0 snap-start whitespace-nowrap inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-[11px] uppercase tracking-[0.13em] font-bold border transition-all duration-300 {{ $isCatActive ? 'bg-dhs-navy text-white border-dhs-navy shadow-sm' : 'bg-white text-dhs-darknavy border-slate-200 hover:border-dhs-navy/40 hover:bg-dhs-lightblue/50' }}">
                        @if($isCatActive)
                            <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0"></span>
                        @endif
                        <span>{{ $catLabel }}</span>
                    </a>
                    @endforeach
                </div>
                <!-- Subtle right fade cue on mobile so users know pills scroll horizontally -->
                <div class="pointer-events-none absolute inset-y-0 right-0 w-7 bg-gradient-to-l from-white/95 to-transparent sm:hidden"></div>
            </div>

            <!-- View Switcher (Grid / List) -->
            <div class="hidden md:flex items-center gap-1 bg-slate-100 p-1 rounded-lg border border-slate-200/70 shrink-0">
                <button type="button"
                        id="btn-view-grid"
                        class="view-toggle-btn is-active inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md text-xs font-semibold text-slate-600 transition-colors cursor-pointer"
                        title="Tampilan Majalah Grid">
                    <span class="material-icons text-base">grid_view</span>
                </button>
                <button type="button"
                        id="btn-view-list"
                        class="view-toggle-btn inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md text-xs font-semibold text-slate-600 transition-colors cursor-pointer"
                        title="Tampilan Daftar Editorial">
                    <span class="material-icons text-base">view_list</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ════════════════════════════════════════════════════════════════
         BALANCED MAGAZINE ARTICLE FEED (ALIGNED LEFT-TO-RIGHT)
    ═════════════════════════════════════════════════════════════════ -->
    <section class="bg-[#F7FAFC] py-12 md:py-16">
        <div class="max-w-[1280px] mx-auto px-5 md:px-12 lg:px-16">
            <!-- Active Filter / Search Info Header -->
            <div class="flex flex-wrap items-end justify-between gap-4 mb-9">
                <div>
                    <div class="flex items-center gap-2 text-[0.68rem] uppercase tracking-[0.18em] font-bold text-primary mb-1.5">
                        <span class="w-5 h-[2px] bg-primary"></span>
                        <span>{{ request('kategori') ? ($categoriesMap[request('kategori')] ?? request('kategori')) : 'Arsip Publikasi DHS' }}</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dhs-darknavy">
                        @if(request('q'))
                            Hasil Pencarian: "{{ request('q') }}"
                        @elseif(request('kategori'))
                            Berita {{ $categoriesMap[request('kategori')] ?? request('kategori') }}
                        @else
                            <span data-id="Kabar &amp; Cerita Terbaru" data-en="Latest Stories &amp; Updates">Kabar &amp; Cerita Terbaru</span>
                        @endif
                    </h2>
                </div>

                @if(request('q') || request('kategori'))
                <a href="/berita"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white border border-slate-200 hover:border-primary text-xs font-semibold text-slate-600 hover:text-primary transition-colors">
                    <span class="material-icons text-sm">close</span>
                    <span>Reset Filter</span>
                </a>
                @endif
            </div>

            @if($articles->count() > 0)
            @php
                $countOnPage = $articles->count();
                // Smart balanced grid so every row aligns cleanly left-to-right without orphan gaps
                $feedGridClass = match (true) {
                    $countOnPage === 1 => 'grid-cols-1',
                    $countOnPage === 2 || $countOnPage === 4 => 'grid-cols-1 md:grid-cols-2',
                    default => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3',
                };
                // Lead span only when it completes a full balanced 3-col row (5, 7, 8 items)
                $leadSpanMode = 'none';
                if ($countOnPage === 1) {
                    $leadSpanMode = 'full';
                } elseif ($articles->currentPage() === 1 && in_array($countOnPage, [5, 8], true)) {
                    $leadSpanMode = 'two-col';
                } elseif ($articles->currentPage() === 1 && $countOnPage === 7) {
                    $leadSpanMode = 'three-col';
                }
            @endphp
            <div id="berita-feed" class="grid {{ $feedGridClass }} gap-7 items-stretch">
                @foreach($articles as $idx => $article)
                @php
                    $isLeadCard = $idx === 0 && $leadSpanMode !== 'none';
                    $leadSpanClass = match ($leadSpanMode) {
                        'two-col'   => $idx === 0 ? 'lg:col-span-2' : '',
                        'three-col' => $idx === 0 ? 'md:col-span-2 lg:col-span-3' : '',
                        default     => '',
                    };
                    $readMin = $calcReadMin($article);
                    $delayMs = ($idx % 3) * 130;
                @endphp
                <article class="berita-card berita-page-reveal group bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-xs flex flex-col h-full {{ $leadSpanClass }}"
                         data-reveal="fade-up"
                         style="transition-delay: {{ $delayMs }}ms;">
                    <a href="/berita/{{ $article->slug }}"
                       class="berita-card-link flex flex-col flex-1 {{ $isLeadCard ? 'lg:grid lg:grid-cols-12' : '' }}">
                        <!-- Image Frame -->
                        <div class="berita-thumb-box relative overflow-hidden bg-slate-100 {{ $isLeadCard ? 'aspect-[16/10] lg:aspect-auto lg:col-span-6 lg:h-full lg:min-h-[320px]' : 'aspect-[16/10]' }}">
                            <img class="w-full h-full object-cover berita-img-zoom"
                                 alt="{{ $article->title }}"
                                 src="{{ $article->thumbnail_url ?: 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?q=80&w=800' }}">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0F2440]/45 via-transparent to-transparent opacity-70 group-hover:opacity-90 transition-opacity"></div>

                            <!-- Floating Category Pill -->
                            <div class="absolute top-3.5 left-3.5 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/95 backdrop-blur-sm text-dhs-darknavy text-[10px] font-bold uppercase tracking-[0.14em] shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                <span>{{ $article->category }}</span>
                            </div>

                            <!-- Reading Time Pill -->
                            <div class="absolute bottom-3 right-3 inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#0F2440]/75 backdrop-blur-sm text-white text-[11px] font-medium">
                                <span class="material-icons text-[13px]">schedule</span>
                                <span>{{ $readMin }} mnt</span>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="p-6 flex flex-col justify-between flex-1 {{ $isLeadCard ? 'lg:col-span-6 lg:p-8' : '' }}">
                            <div>
                                <!-- Date & Views Meta -->
                                <div class="flex items-center gap-3 text-xs text-slate-500 mb-3">
                                    <span class="inline-flex items-center gap-1 font-medium">
                                        <span class="material-icons text-[14px] text-dhs-navy/60">calendar_today</span>
                                        {{ $article->published_at?->format('d M Y') ?? '' }}
                                    </span>
                                    <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                    <span class="inline-flex items-center gap-1">
                                        <span class="material-icons text-[14px] text-dhs-navy/60">visibility</span>
                                        {{ number_format($article->views_count ?? 0) }}
                                    </span>
                                </div>

                                <h3 class="font-serif font-bold text-dhs-darknavy leading-snug mb-3 {{ $isLeadCard ? 'text-xl lg:text-2xl line-clamp-3' : 'text-[19px] line-clamp-2' }}">
                                    <span class="berita-title-link pb-0.5">{{ $article->title }}</span>
                                </h3>

                                <p class="text-sm text-slate-600 leading-relaxed {{ $isLeadCard ? 'line-clamp-4' : 'line-clamp-2' }}">
                                    {!! strip_tags(Str::limit($article->excerpt ?? $article->content, $isLeadCard ? 200 : 120)) !!}
                                </p>
                            </div>

                            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                                <span class="inline-flex items-center gap-1.5 text-[11px] uppercase tracking-[0.15em] font-bold text-dhs-navy group-hover:text-primary transition-colors">
                                    <span data-id="Baca Artikel" data-en="Read Article">Baca Artikel</span>
                                    <span class="material-icons text-[15px] berita-arrow">arrow_forward</span>
                                </span>
                                @if($isLeadCard)
                                    <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-primary/10 text-primary">Pilihan</span>
                                @endif
                            </div>
                        </div>
                    </a>
                </article>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-14">{{ $articles->withQueryString()->links() }}</div>
            @else
            <div class="text-center py-20 px-6 bg-white rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-dhs-lightblue text-dhs-navy flex items-center justify-center">
                    <span class="material-icons text-4xl">article</span>
                </div>
                <h3 class="text-2xl font-serif font-bold text-dhs-darknavy mb-2">
                    <span data-id="Belum Ada Artikel yang Ditemukan" data-en="No Articles Found">Belum Ada Artikel yang Ditemukan</span>
                </h3>
                <p class="text-sm text-slate-500 max-w-md mx-auto mb-6">
                    <span data-id="Coba kata kunci atau kategori lain untuk menemukan berita terbaru dari Denpasar Hotel School." data-en="Try another keyword or category to discover the latest updates from Denpasar Hotel School.">
                        Coba kata kunci atau kategori lain untuk menemukan berita terbaru dari Denpasar Hotel School.
                    </span>
                </p>
                <a href="/berita"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-primary hover:bg-red-700 text-white text-xs font-bold uppercase tracking-[0.14em] transition-colors">
                    <span>Lihat Semua Berita</span>
                    <span class="material-icons text-sm">arrow_forward</span>
                </a>
            </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const feedEl   = document.getElementById('berita-feed');
    const gridBtn  = document.getElementById('btn-view-grid');
    const listBtn  = document.getElementById('btn-view-list');
    const storeKey = 'dhs_berita_view_mode_v1';

    function applyViewMode(mode) {
        if (!feedEl) return;
        const isList = mode === 'list';
        feedEl.classList.toggle('is-list-view', isList);
        if (gridBtn) gridBtn.classList.toggle('is-active', !isList);
        if (listBtn) listBtn.classList.toggle('is-active', isList);
        try { sessionStorage.setItem(storeKey, mode); } catch (e) {}
    }

    if (gridBtn && listBtn && feedEl) {
        let saved = 'grid';
        try { saved = sessionStorage.getItem(storeKey) || 'grid'; } catch (e) {}
        if (saved === 'list') applyViewMode('list');

        gridBtn.addEventListener('click', () => applyViewMode('grid'));
        listBtn.addEventListener('click', () => applyViewMode('list'));
    }

    // Auto-center active category pill inside mobile horizontal scroll bar
    const catScroll = document.getElementById('berita-cat-scroll');
    const activeCatPill = catScroll ? catScroll.querySelector('[data-active-cat="1"]') : null;
    if (catScroll && activeCatPill && window.innerWidth < 640) {
        const targetLeft = activeCatPill.offsetLeft - (catScroll.clientWidth / 2) + (activeCatPill.offsetWidth / 2);
        catScroll.scrollLeft = Math.max(0, targetLeft);
    }
});
</script>
@endpush
