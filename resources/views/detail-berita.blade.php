@extends('layouts.app')

@section('title', $article->title . ' — Denpasar Hotel School')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) ($article->excerpt ?: $article->content ?: $article->title)), 160))
@section('og_image', $article->thumbnail_url ?: '/image/hero_registration.jpg')
@section('og_type', 'article')

@push('styles')
<style>
    /* ── Reading Progress Bar (Red-Navy DHS Accent) ── */
    #article-read-progress {
        position: fixed;
        top: 0;
        left: 0;
        height: 3px;
        width: 0%;
        z-index: 60;
        background: linear-gradient(90deg, #1A365D 0%, #C53030 100%);
        transition: width 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        pointer-events: none;
    }

    @keyframes detailHeroZoom {
        0%   { transform: scale(1); }
        100% { transform: scale(1.045); }
    }
    .detail-hero-bg {
        animation: detailHeroZoom 34s cubic-bezier(0.37, 0, 0.63, 1) infinite alternate;
    }

    .detail-grid-bg {
        background-image:
            linear-gradient(to right, rgba(255, 255, 255, 0.045) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
        background-size: 48px 48px;
    }

    .related-card {
        transition: translate 0.6s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.65s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.6s cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 0.5s ease;
    }
    .related-card:hover {
        translate: 0 -4px;
        box-shadow: 0 20px 40px -16px rgba(15, 36, 64, 0.16);
        border-color: rgba(26, 54, 93, 0.24);
    }
    .related-img-zoom {
        transition: transform 1.15s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .group:hover .related-img-zoom {
        transform: scale(1.045);
    }

    @media (prefers-reduced-motion: reduce) {
        .detail-hero-bg { animation: none !important; }
        .related-card { transition: none !important; }
    }
</style>
@endpush

@section('content')
    @php
        $wordCount = str_word_count(strip_tags((string) ($article->content ?? $article->excerpt ?? '')));
        $readMinutes = max(1, (int) ceil($wordCount / 200));
    @endphp

    <!-- Reading Progress Indicator -->
    <div id="article-read-progress" aria-hidden="true"></div>

    <!-- ════════════════════════════════════════════════════════════════
         EDITORIAL HERO (DARK NAVY + PHOTO + RED CATEGORY ACCENT)
    ═════════════════════════════════════════════════════════════════ -->
    <section class="relative min-h-[440px] md:min-h-[520px] flex items-center justify-center text-center overflow-hidden bg-dhs-darknavy pt-24 sm:pt-28 md:pt-32 pb-24 sm:pb-28">
        @if($article->thumbnail_url)
            <img alt="{{ $article->title }}" fetchpriority="high" decoding="async" class="detail-hero-bg absolute inset-0 w-full h-full object-cover opacity-35" src="{{ $article->thumbnail_url }}">
        @else
            <img alt="News" fetchpriority="high" decoding="async" class="detail-hero-bg absolute inset-0 w-full h-full object-cover opacity-30" src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?q=80&w=1600&auto=format&fit=crop">
        @endif
        <div class="absolute inset-0 bg-gradient-to-b from-[#0F2440]/90 via-[#1A365D]/85 to-[#0F2440]/95 z-10"></div>
        <div class="detail-grid-bg absolute inset-0 z-10 pointer-events-none opacity-60"></div>

        <div class="relative z-20 px-4 sm:px-6 max-w-4xl mx-auto text-white" data-reveal="fade-up">
            <!-- Breadcrumb -->
            <div class="mb-4 sm:mb-5 inline-flex flex-wrap items-center gap-1.5 sm:space-x-2 justify-center text-white/75 text-[11px] sm:text-xs font-semibold uppercase tracking-[0.14em] sm:tracking-[0.16em]">
                <a class="hover:text-white transition-colors" href="/"><span data-id="Beranda" data-en="Home">Beranda</span></a>
                <span class="material-icons text-sm text-primary">chevron_right</span>
                <a class="hover:text-white transition-colors" href="/berita"><span data-id="Berita" data-en="News">Berita</span></a>
                <span class="material-icons text-sm text-primary">chevron_right</span>
                <span class="text-white">{{ $article->category }}</span>
            </div>

            <!-- Category Badge -->
            <div class="mb-4">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-primary text-white text-[11px] font-bold uppercase tracking-[0.16em] shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                    {{ $article->category }}
                </span>
            </div>

            <h1 class="text-2xl sm:text-4xl md:text-5xl font-serif font-bold text-white mb-5 sm:mb-6 leading-[1.2] sm:leading-[1.15]">
                {{ $article->title }}
            </h1>

            <!-- Meta Strip -->
            <div class="inline-flex flex-wrap items-center justify-center gap-x-3.5 sm:gap-x-4 gap-y-2 px-4 sm:px-5 py-2 sm:py-2.5 rounded-2xl sm:rounded-full bg-white/10 border border-white/15 backdrop-blur-sm text-white/90 text-xs sm:text-sm max-w-full">
                @if($article->author)
                <span class="inline-flex items-center gap-1.5 font-medium">
                    <span class="material-icons text-base text-white/80">person_outline</span>
                    <span>{{ $article->author->name }}</span>
                </span>
                <span class="w-1 h-1 bg-white/40 rounded-full hidden sm:inline-block"></span>
                @endif
                <span class="inline-flex items-center gap-1.5">
                    <span class="material-icons text-base text-white/80">calendar_today</span>
                    <span>{{ $article->published_at?->format('d M Y') ?? $article->created_at->format('d M Y') }}</span>
                </span>
                <span class="w-1 h-1 bg-white/40 rounded-full"></span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="material-icons text-base text-white/80">schedule</span>
                    <span>{{ $readMinutes }} menit baca</span>
                </span>
                <span class="w-1 h-1 bg-white/40 rounded-full"></span>
                <span class="inline-flex items-center gap-1.5" id="views-count-display">
                    <span class="material-icons text-base text-white/80">visibility</span>
                    <span id="views-count-num">{{ number_format($article->views_count ?? 0) }}</span> views
                </span>
            </div>
        </div>
    </section>

    <!-- ════════════════════════════════════════════════════════════════
         ELEVATED WHITE READING CANVAS
    ═════════════════════════════════════════════════════════════════ -->
    <div class="bg-[#F7FAFC] pb-16 sm:pb-20 px-4 sm:px-6 md:px-12">
        <article id="article-body-root" class="relative z-20 -mt-14 sm:-mt-16 max-w-[860px] mx-auto bg-white rounded-2xl shadow-[0_20px_50px_-15px_rgba(15,36,64,0.14)] border border-slate-200/80 overflow-hidden">
            <!-- Top DHS Navy + Red Accent Line -->
            <div class="h-1 w-full bg-dhs-navy flex">
                <span class="w-1/4 h-full bg-primary"></span>
            </div>

            <div class="p-5 sm:p-10 md:p-14">
                {{-- Featured Image inside Reading Frame --}}
                @if($article->thumbnail_url)
                <figure class="mb-7 sm:mb-9 -mx-1 sm:mx-0 overflow-hidden rounded-xl border border-slate-200/70">
                    <img src="{{ $article->thumbnail_url }}"
                         alt="{{ $article->title }}"
                         decoding="async"
                         class="w-full max-h-[460px] object-cover">
                </figure>
                @endif

                {{-- Excerpt --}}
                @if($article->excerpt)
                <div class="mb-7 sm:mb-9 p-4 sm:p-6 rounded-xl bg-dhs-lightblue/55 border-l-4 border-primary text-dhs-darknavy text-sm sm:text-lg leading-relaxed font-medium">
                    {{ $article->excerpt }}
                </div>
                @endif

                {{-- Content --}}
                <div class="prose prose-sm sm:prose-lg max-w-none text-slate-700 leading-relaxed break-words">
                    {!! $article->content !!}
                </div>

                {{-- Share Article Section (Direct Inline UX) --}}
                <div class="mt-10 sm:mt-12 pt-7 sm:pt-8 border-t border-slate-200/80">
                    <p class="text-sm font-bold text-dhs-darknavy mb-5 flex items-center gap-2">
                        <span class="material-icons text-primary text-base">share</span>
                        <span data-id="Bagikan artikel ini melalui:" data-en="Share this article via:">Bagikan artikel ini melalui:</span>
                    </p>

                    <div class="flex items-center gap-4 sm:gap-6 flex-wrap">
                        {{-- Facebook --}}
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url('/berita/' . $article->slug)) }}" target="_blank" rel="noopener" title="Bagikan ke Facebook" class="group" style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem; text-decoration: none; transition: transform 0.2s ease;">
                            <div style="width: 48px; height: 48px; border-radius: 50%; background-color: #1877F2; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(24, 119, 242, 0.3); transition: all 0.2s ease;" class="group-hover:scale-105 group-hover:shadow-lg">
                                <svg style="width: 24px; height: 24px; fill: #ffffff;" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </div>
                            <span style="font-size: 11.5px; font-weight: 500; color: #475569; transition: color 0.2s ease;" class="group-hover:text-[#1877F2]">Facebook</span>
                        </a>

                        {{-- X (Twitter) --}}
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url('/berita/' . $article->slug)) }}&text={{ urlencode($article->title) }}" target="_blank" rel="noopener" title="Bagikan ke X" class="group" style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem; text-decoration: none; transition: transform 0.2s ease;">
                            <div style="width: 48px; height: 48px; border-radius: 50%; background-color: #000000; border: 1px solid #334155; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3); transition: all 0.2s ease;" class="group-hover:scale-105 group-hover:shadow-lg">
                                <svg style="width: 20px; height: 20px; fill: #ffffff;" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </div>
                            <span style="font-size: 11.5px; font-weight: 500; color: #475569; transition: color 0.2s ease;" class="group-hover:text-black">X</span>
                        </a>

                        {{-- WhatsApp --}}
                        <a href="https://wa.me/?text={{ urlencode($article->title . ' — ' . url('/berita/' . $article->slug)) }}" target="_blank" rel="noopener" title="Bagikan ke WhatsApp" class="group" style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem; text-decoration: none; transition: transform 0.2s ease;">
                            <div style="width: 48px; height: 48px; border-radius: 50%; background-color: #25D366; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3); transition: all 0.2s ease;" class="group-hover:scale-105 group-hover:shadow-lg">
                                <svg style="width: 24px; height: 24px; fill: #ffffff;" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </div>
                            <span style="font-size: 11.5px; font-weight: 500; color: #475569; transition: color 0.2s ease;" class="group-hover:text-[#25D366]">WhatsApp</span>
                        </a>

                        {{-- Line --}}
                        <a href="https://social-plugins.line.me/lineit/share?url={{ urlencode(url('/berita/' . $article->slug)) }}" target="_blank" rel="noopener" title="Bagikan ke LINE" class="group" style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem; text-decoration: none; transition: transform 0.2s ease;">
                            <div style="width: 48px; height: 48px; border-radius: 50%; background-color: #06C755; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(6, 199, 85, 0.3); transition: all 0.2s ease;" class="group-hover:scale-105 group-hover:shadow-lg">
                                <svg style="width: 24px; height: 24px; fill: #ffffff;" viewBox="0 0 24 24"><path d="M19.365 9.863c.349 0 .63.285.63.631 0 .345-.281.63-.63.63H17.61v1.125h1.755c.349 0 .63.283.63.63 0 .344-.281.629-.63.629h-2.386c-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.627-.63h2.386c.349 0 .63.285.63.63 0 .349-.281.63-.63.63H17.61v1.125h1.755zm-3.855 3.016c0 .27-.174.51-.432.596-.064.021-.133.031-.199.031-.211 0-.391-.09-.51-.25l-2.443-3.317v2.94c0 .344-.279.629-.631.629-.346 0-.626-.285-.626-.629V8.108c0-.27.173-.51.43-.595.06-.023.136-.033.194-.033.195 0 .375.104.495.254l2.462 3.33V8.108c0-.345.282-.63.63-.63.345 0 .63.285.63.63v4.771zm-5.741 0c0 .344-.282.629-.631.629-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.627-.63.349 0 .631.285.631.63v4.771zm-2.466.629H4.917c-.345 0-.63-.285-.63-.629V8.108c0-.345.285-.63.63-.63.348 0 .63.285.63.63v4.141h1.756c.348 0 .629.283.629.63 0 .344-.281.629-.629.629M24 10.314C24 4.943 18.615.572 12 .572S0 4.943 0 10.314c0 4.811 4.27 8.842 10.035 9.608.391.082.923.258 1.058.59.12.301.079.766.038 1.08l-.164 1.02c-.045.301-.24 1.186 1.049.645 1.291-.539 6.916-4.078 9.436-6.975C23.176 14.393 24 12.458 24 10.314"/></svg>
                            </div>
                            <span style="font-size: 11.5px; font-weight: 500; color: #475569; transition: color 0.2s ease;" class="group-hover:text-[#06C755]">Line</span>
                        </a>

                        {{-- Telegram --}}
                        <a href="https://t.me/share/url?url={{ urlencode(url('/berita/' . $article->slug)) }}&text={{ urlencode($article->title) }}" target="_blank" rel="noopener" title="Bagikan ke Telegram" class="group" style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem; text-decoration: none; transition: transform 0.2s ease;">
                            <div style="width: 48px; height: 48px; border-radius: 50%; background-color: #229ED9; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(34, 158, 217, 0.3); transition: all 0.2s ease;" class="group-hover:scale-105 group-hover:shadow-lg">
                                <svg style="width: 22px; height: 22px; fill: #ffffff;" viewBox="0 0 24 24"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.479.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
                            </div>
                            <span style="font-size: 11.5px; font-weight: 500; color: #475569; transition: color 0.2s ease;" class="group-hover:text-[#229ED9]">Telegram</span>
                        </a>

                        {{-- Copy Link --}}
                        <button onclick="copyArticleLink()" id="copy-link-btn" title="Salin Tautan Artikel" class="group" style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem; background: none; border: none; cursor: pointer; padding: 0; transition: transform 0.2s ease;">
                            <div id="copy-link-icon-box" style="width: 48px; height: 48px; border-radius: 50%; background-color: #1A365D; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(26, 54, 93, 0.3); transition: all 0.25s ease;" class="group-hover:scale-105 group-hover:shadow-lg">
                                <span class="material-icons" id="copy-link-icon" style="font-size: 22px; color: #ffffff;">link</span>
                            </div>
                            <span id="copy-link-label" style="font-size: 11.5px; font-weight: 500; color: #475569; transition: color 0.2s ease;" class="group-hover:text-dhs-darknavy">Copy Link</span>
                        </button>
                    </div>
                </div>

                {{-- Back Link --}}
                <div class="mt-10 pt-7 border-t border-slate-200/80 flex items-center justify-between">
                    <a href="/berita"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-dhs-lightblue/80 hover:bg-dhs-navy text-dhs-navy hover:text-white text-xs font-bold uppercase tracking-[0.14em] transition-colors">
                        <span class="material-icons text-sm">arrow_back</span>
                        <span data-id="Kembali ke Berita" data-en="Back to News">Kembali ke Berita</span>
                    </a>
                </div>
            </div>
        </article>
    </div>

    {{-- Related Articles --}}
    @if($related->count() > 0)
    <section class="bg-white py-16 border-t border-slate-200/80">
        <div class="max-w-[1280px] mx-auto px-5 md:px-12 lg:px-16">
            <div class="flex items-end justify-between gap-4 mb-10">
                <div>
                    <div class="flex items-center gap-2 text-[0.68rem] uppercase tracking-[0.18em] font-bold text-primary mb-1.5">
                        <span class="w-5 h-[2px] bg-primary"></span>
                        <span>Rekomendasi Bacaan</span>
                    </div>
                    <h2 class="text-3xl font-serif font-bold text-dhs-darknavy">
                        <span data-id="Berita Lainnya" data-en="Other News">Berita Lainnya</span>
                    </h2>
                </div>
                <a href="/berita" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-[0.14em] text-dhs-navy hover:text-primary transition-colors">
                    <span>Lihat Semua</span>
                    <span class="material-icons text-sm">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                @foreach($related as $rIdx => $rel)
                <a href="/berita/{{ $rel->slug }}"
                   class="related-card group bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-xs flex flex-col"
                   data-reveal="fade-up"
                   style="transition-delay: {{ $rIdx * 90 }}ms;">
                    <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                        <img class="w-full h-full object-cover related-img-zoom"
                             alt="{{ $rel->title }}"
                             loading="lazy" decoding="async"
                             src="{{ $rel->thumbnail_url ?? 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?q=80&w=800' }}">
                        <div class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/95 text-dhs-darknavy text-[10px] font-bold uppercase tracking-[0.14em] shadow-sm">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                            <span>{{ $rel->category }}</span>
                        </div>
                    </div>
                    <div class="p-6 flex flex-col justify-between flex-1">
                        <div>
                            <p class="text-xs text-slate-500 font-medium mb-2">{{ $rel->published_at?->format('d M Y') ?? '' }}</p>
                            <h3 class="text-lg font-serif font-bold text-dhs-darknavy group-hover:text-primary transition-colors line-clamp-2 leading-snug">
                                {{ $rel->title }}
                            </h3>
                        </div>
                        <span class="mt-4 pt-3 border-t border-slate-100 inline-flex items-center gap-1.5 text-[11px] uppercase tracking-[0.14em] font-bold text-dhs-navy group-hover:text-primary transition-colors">
                            <span>Baca Artikel</span>
                            <span class="material-icons text-sm transition-transform group-hover:translate-x-1">arrow_forward</span>
                        </span>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection

@push('scripts')
<script>
const articleUrl = '{{ url("/berita/" . $article->slug) }}';

// Smooth reading progress bar
(function () {
    const bar = document.getElementById('article-read-progress');
    if (!bar) return;
    function updateBar() {
        const docEl = document.documentElement;
        const maxScroll = Math.max(1, docEl.scrollHeight - window.innerHeight);
        const pct = Math.min(100, Math.max(0, (window.scrollY / maxScroll) * 100));
        bar.style.width = pct.toFixed(1) + '%';
    }
    window.addEventListener('scroll', updateBar, { passive: true });
    window.addEventListener('resize', updateBar, { passive: true });
    updateBar();
})();

// Copy Link with Rich UX Feedback
function copyArticleLink() {
    const doFeedback = () => {
        const box = document.getElementById('copy-link-icon-box');
        const icon = document.getElementById('copy-link-icon');
        const label = document.getElementById('copy-link-label');
        if (box && icon && label) {
            box.style.backgroundColor = '#C53030';
            box.style.boxShadow = '0 4px 14px rgba(197, 48, 48, 0.4)';
            icon.textContent = 'check';
            label.textContent = 'Tersalin!';
            label.style.color = '#C53030';
            label.style.fontWeight = '700';
            setTimeout(() => {
                box.style.backgroundColor = '#1A365D';
                box.style.boxShadow = '0 4px 12px rgba(26, 54, 93, 0.3)';
                icon.textContent = 'link';
                label.textContent = 'Copy Link';
                label.style.color = '#475569';
                label.style.fontWeight = '500';
            }, 2500);
        }
    };

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(articleUrl).then(doFeedback).catch(() => {
            fallbackCopy();
        });
    } else {
        fallbackCopy();
    }

    function fallbackCopy() {
        const ta = document.createElement('textarea');
        ta.value = articleUrl;
        ta.style.position = 'fixed';
        ta.style.left = '-999999px';
        document.body.appendChild(ta);
        ta.focus();
        ta.select();
        try {
            document.execCommand('copy');
            doFeedback();
        } catch (err) {}
        document.body.removeChild(ta);
    }
}

// AJAX Polling: fetch latest views count every 30 seconds
const articleSlug = '{{ $article->slug }}';
function fetchViews() {
    fetch('/berita/' + articleSlug + '/views')
        .then(r => r.json())
        .then(data => {
            if (data.views_count !== undefined) {
                const el = document.getElementById('views-count-num');
                if (el) el.textContent = Number(data.views_count).toLocaleString('id-ID');
            }
        })
        .catch(() => {});
}
setInterval(fetchViews, 30000);
</script>
@endpush
