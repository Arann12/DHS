{{--
    Testimonial Slider Component — 3D Depth Orbit + Card 2 (Two-Tone Footer)
    Stars placed cleanly at top-left, editorial left-aligned quote,
    soft slate two-tone author footer with smart company deduplication.

    Props:
    - $testimonials: Collection of testimonial objects
--}}

@if($testimonials && $testimonials->count() > 0)
@php
    $totalTesti = $testimonials->count();
    $testiSecRaw = isset($sections['testimonial'])
        ? (is_array($sections['testimonial']->section_content) ? $sections['testimonial']->section_content : (json_decode($sections['testimonial']->section_content ?? '[]', true) ?? []))
        : [];
    $testiSecLabel    = !empty($testiSecRaw['label']) ? $testiSecRaw['label'] : 'TESTIMONI ALUMNI & MITRA';
    $testiSecTitle    = !empty($testiSecRaw['title']) ? $testiSecRaw['title'] : 'Apa Kata Mereka';
    $testiSecSubtitle = !empty($testiSecRaw['subtitle']) ? $testiSecRaw['subtitle'] : 'Cerita nyata dari alumni dan mitra industri Denpasar Hotel School.';
@endphp
<section id="testimonial-section" class="relative py-20 sm:py-28 bg-white overflow-hidden">
    {{-- Subtle ambient glow accent --}}
    <div class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[640px] h-[360px] rounded-full bg-[#0F2440]/[0.025] blur-3xl"></div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 md:px-12 relative z-10">
        {{-- Simple Clean Section Header --}}
        <div class="text-center mb-10 sm:mb-14" data-reveal="fade-up">
            <span class="inline-flex items-center gap-2 text-[0.7rem] uppercase tracking-[0.18em] font-semibold text-primary mb-3">
                <span class="w-5 h-[1.5px] bg-primary rounded-full"></span>
                <span data-id="{{ $testiSecLabel }}" data-en="ALUMNI & PARTNER TESTIMONIALS">{{ $testiSecLabel }}</span>
                <span class="w-5 h-[1.5px] bg-primary rounded-full"></span>
            </span>
            <h2 class="text-3xl sm:text-5xl font-serif font-bold text-dhs-darknavy mb-3 leading-tight"
                data-id="{{ $testiSecTitle }}" data-en="What They Say">
                {{ $testiSecTitle }}
            </h2>
            <p class="text-sm sm:text-base text-muted-light max-w-lg mx-auto leading-relaxed">
                {{ $testiSecSubtitle }}
            </p>
        </div>

        {{-- 3D Depth Orbit Carousel --}}
        <div id="dhs-orbit-root"
             data-total="{{ $totalTesti }}"
             class="relative select-none"
             data-reveal="fade-up"
             data-delay="120">

            {{-- 3D Perspective Stage --}}
            <div id="dhs-orbit-stage" class="dhs-orbit-stage">
                @foreach($testimonials as $index => $testi)
                    @php
                        $initPos = 'pos-back';
                        if ($index === 0) {
                            $initPos = 'pos-center';
                        } elseif ($totalTesti >= 2 && $index === 1) {
                            $initPos = 'pos-right';
                        } elseif ($totalTesti >= 3 && $index === $totalTesti - 1) {
                            $initPos = 'pos-left';
                        }

                        $initials = collect(preg_split('/\s+/', trim($testi->name ?? 'DHS')))
                            ->filter()
                            ->take(2)
                            ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                            ->implode('');

                        $posText = trim((string) ($testi->position ?? ''));
                        $compText = trim((string) ($testi->company ?? ''));
                        $showCompSeparately = $compText !== '' && ($posText === '' || mb_stripos($posText, $compText) === false);
                    @endphp
                    <article class="dhs-orbit-card {{ $initPos }}"
                             data-orbit-index="{{ $index }}"
                             role="group"
                             aria-roledescription="slide"
                             aria-label="Testimoni {{ $index + 1 }} dari {{ $totalTesti }}">

                        {{-- Top White Content Area --}}
                        <div class="px-6 sm:px-8 pt-6 sm:pt-7 pb-5 sm:pb-6 flex-1 flex flex-col justify-between text-left">
                            <div>
                                {{-- Top Row: Stars at Top-Left + Soft Decorative Quote Mark at Top-Right --}}
                                <div class="flex items-center justify-between gap-3 mb-3.5">
                                    <div class="inline-flex items-center gap-1" aria-label="Rating {{ $testi->rating ?? 5 }} dari 5">
                                        @php $ratingVal = (int) ($testi->rating ?: 5); @endphp
                                        @for($i = 1; $i <= 5; $i++)
                                            <span class="text-[13px] sm:text-[14px] leading-none {{ $i <= $ratingVal ? 'text-primary' : 'text-slate-200' }}">&#9733;</span>
                                        @endfor
                                    </div>
                                    <span class="font-serif text-3xl sm:text-4xl leading-none text-primary/25 select-none -mt-1" aria-hidden="true">&ldquo;</span>
                                </div>

                                {{-- Clean Left-Aligned Editorial Quote --}}
                                <blockquote>
                                    <p class="font-serif text-[15.5px] sm:text-[17.5px] md:text-[18.5px] leading-[1.72] text-dhs-darknavy">
                                        {{ $testi->quote }}
                                    </p>
                                </blockquote>
                            </div>
                        </div>

                        {{-- Bottom Two-Tone Soft Slate Author Footer --}}
                        <div class="bg-slate-50/95 border-t border-slate-200/75 px-6 sm:px-8 py-4 flex items-center gap-3.5 text-left">
                            <div class="w-10 h-10 rounded-full bg-dhs-darknavy text-white text-xs font-bold tracking-wide flex items-center justify-center shrink-0 shadow-xs overflow-hidden">
                                @if(!empty($testi->photo_url))
                                    <img src="{{ $testi->photo_url }}" alt="{{ $testi->name }}" class="w-full h-full object-cover" loading="lazy">
                                @else
                                    {{ $initials ?: 'D' }}
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <h4 class="font-sans font-bold text-[13.5px] sm:text-sm text-dhs-darknavy truncate">
                                        {{ $testi->name }}
                                    </h4>
                                    <span class="inline-flex items-center text-primary shrink-0" title="Alumni Terverifikasi">
                                        <span class="material-icons" style="font-size: 15px;">verified</span>
                                    </span>
                                </div>
                                @if($posText !== '' || $showCompSeparately)
                                    <p class="text-[11.5px] sm:text-xs text-slate-500 truncate mt-0.5">
                                        @if($posText !== '')
                                            <span>{{ $posText }}</span>
                                        @endif
                                        @if($posText !== '' && $showCompSeparately)
                                            <span class="mx-1 text-slate-300">&middot;</span>
                                        @endif
                                        @if($showCompSeparately)
                                            <span class="font-semibold text-primary">{{ $compText }}</span>
                                        @endif
                                    </p>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Minimalist Navigation Controls + Smooth Progress Track --}}
            @if($totalTesti > 1)
                <div class="mt-6 sm:mt-8 flex flex-col items-center gap-4">
                    <div class="flex items-center justify-center gap-4 sm:gap-6">
                        <button type="button"
                                id="dhs-orbit-prev"
                                aria-label="Testimoni sebelumnya"
                                class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white border border-[#0F2440]/15 text-dhs-darknavy hover:bg-dhs-darknavy hover:text-white hover:border-dhs-darknavy shadow-xs hover:shadow-md transition-all duration-300 flex items-center justify-center cursor-pointer active:scale-95">
                            <span class="material-icons text-lg">arrow_back</span>
                        </button>

                        <div id="dhs-orbit-dots" class="flex items-center gap-2">
                            @foreach($testimonials as $index => $testi)
                                <button type="button"
                                        data-orbit-dot="{{ $index }}"
                                        aria-label="Ke testimoni {{ $index + 1 }}"
                                        class="dhs-orbit-dot {{ $index === 0 ? 'is-active' : '' }}">
                                </button>
                            @endforeach
                        </div>

                        <button type="button"
                                id="dhs-orbit-next"
                                aria-label="Testimoni selanjutnya"
                                class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white border border-[#0F2440]/15 text-dhs-darknavy hover:bg-dhs-darknavy hover:text-white hover:border-dhs-darknavy shadow-xs hover:shadow-md transition-all duration-300 flex items-center justify-center cursor-pointer active:scale-95">
                            <span class="material-icons text-lg">arrow_forward</span>
                        </button>
                    </div>

                    {{-- Delicate Autoplay Rhythm Bar --}}
                    <div class="w-36 h-[2px] rounded-full bg-[#0F2440]/10 overflow-hidden" aria-hidden="true">
                        <div id="dhs-orbit-progress" class="h-full w-0 bg-gradient-to-r from-[#0F2440] to-primary rounded-full"></div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<style>
    .dhs-orbit-stage {
        position: relative;
        width: 100%;
        min-height: 290px;
        perspective: 1300px;
        perspective-origin: 50% 50%;
        transform-style: preserve-3d;
    }

    .dhs-orbit-card {
        position: absolute;
        left: 50%;
        top: 50%;
        width: min(90%, 500px);
        background: #FFFFFF;
        border: 1px solid rgba(15, 36, 64, 0.11);
        border-radius: 20px;
        padding: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
        transform-style: preserve-3d;
        backface-visibility: hidden;
        will-change: transform, opacity, filter;
        transition:
            transform 0.95s cubic-bezier(0.22, 1, 0.36, 1),
            opacity 0.78s cubic-bezier(0.22, 1, 0.36, 1),
            filter 0.85s cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 0.85s cubic-bezier(0.22, 1, 0.36, 1),
            border-color 0.6s ease;
    }

    /* Center Active Card */
    .dhs-orbit-card.pos-center {
        transform: translate(-50%, -50%) translate3d(0, 0, 0) rotateY(0deg) scale(1);
        opacity: 1;
        filter: blur(0px);
        z-index: 30;
        border-color: rgba(15, 36, 64, 0.15);
        box-shadow:
            0 24px 56px -20px rgba(15, 36, 64, 0.18),
            0 8px 20px -10px rgba(15, 36, 64, 0.08);
        cursor: default;
    }

    /* Right Wing Card */
    .dhs-orbit-card.pos-right {
        transform: translate(-50%, -50%) translate3d(66%, 0, -140px) rotateY(-22deg) scale(0.84);
        opacity: 0.54;
        filter: blur(1.4px);
        z-index: 20;
        box-shadow: 0 14px 32px -14px rgba(15, 36, 64, 0.12);
        cursor: pointer;
    }
    .dhs-orbit-card.pos-right:hover {
        opacity: 0.82;
        filter: blur(0.3px);
        border-color: rgba(197, 48, 48, 0.28);
    }

    /* Left Wing Card */
    .dhs-orbit-card.pos-left {
        transform: translate(-50%, -50%) translate3d(-66%, 0, -140px) rotateY(22deg) scale(0.84);
        opacity: 0.54;
        filter: blur(1.4px);
        z-index: 20;
        box-shadow: 0 14px 32px -14px rgba(15, 36, 64, 0.12);
        cursor: pointer;
    }
    .dhs-orbit-card.pos-left:hover {
        opacity: 0.82;
        filter: blur(0.3px);
        border-color: rgba(197, 48, 48, 0.28);
    }

    /* Back Parked Cards (for 4+ testimonials so transitions stay seamless) */
    .dhs-orbit-card.pos-back {
        transform: translate(-50%, -50%) translate3d(0, 12px, -260px) rotateY(0deg) scale(0.72);
        opacity: 0;
        filter: blur(4px);
        z-index: 5;
        pointer-events: none;
    }

    /* Mobile & Tablet Tighter 3D Orbit (Zero Horizontal Overflow) */
    @media (max-width: 767px) {
        .dhs-orbit-card.pos-right {
            transform: translate(-50%, -50%) translate3d(52%, 0, -120px) rotateY(-18deg) scale(0.84);
            opacity: 0.28;
            filter: blur(2px);
        }
        .dhs-orbit-card.pos-left {
            transform: translate(-50%, -50%) translate3d(-52%, 0, -120px) rotateY(18deg) scale(0.84);
            opacity: 0.28;
            filter: blur(2px);
        }
    }

    /* Minimalist Pill Dots */
    .dhs-orbit-dot {
        height: 7px;
        width: 7px;
        border-radius: 9999px;
        background: rgba(15, 36, 64, 0.18);
        border: none;
        padding: 0;
        cursor: pointer;
        transition: width 0.45s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.35s ease;
    }
    .dhs-orbit-dot:hover {
        background: rgba(197, 48, 48, 0.45);
    }
    .dhs-orbit-dot.is-active {
        width: 28px;
        background: #C53030;
    }

    @media (prefers-reduced-motion: reduce) {
        .dhs-orbit-card,
        .dhs-orbit-dot {
            transition: none !important;
        }
    }
</style>

<script>
(function () {
    function initOrbitCarousel() {
        var root = document.getElementById('dhs-orbit-root');
        if (!root || root.dataset.orbitInit === '1') return;
        root.dataset.orbitInit = '1';

        var stage = document.getElementById('dhs-orbit-stage');
        var cards = Array.prototype.slice.call(root.querySelectorAll('.dhs-orbit-card'));
        var dots = Array.prototype.slice.call(root.querySelectorAll('.dhs-orbit-dot'));
        var prevBtn = document.getElementById('dhs-orbit-prev');
        var nextBtn = document.getElementById('dhs-orbit-next');
        var progressBar = document.getElementById('dhs-orbit-progress');

        var total = cards.length;
        if (!total || !stage) return;

        var current = 0;
        var DURATION = 5400;
        var isPaused = false;
        var elapsed = 0;
        var lastTick = 0;

        // Measure tallest card so stage never clips on any viewport width
        function syncStageHeight() {
            var maxH = 240;
            cards.forEach(function (card) {
                var h = card.offsetHeight;
                if (h > maxH) maxH = h;
            });
            stage.style.minHeight = (maxH + 36) + 'px';
        }

        function applyOrbitPositions() {
            cards.forEach(function (card, i) {
                card.classList.remove('pos-center', 'pos-right', 'pos-left', 'pos-back');
                var rel = (i - current + total) % total;

                if (rel === 0) {
                    card.classList.add('pos-center');
                    card.setAttribute('aria-hidden', 'false');
                } else if (rel === 1 && total >= 2) {
                    card.classList.add('pos-right');
                    card.setAttribute('aria-hidden', 'true');
                } else if (rel === total - 1 && total >= 3) {
                    card.classList.add('pos-left');
                    card.setAttribute('aria-hidden', 'true');
                } else {
                    card.classList.add('pos-back');
                    card.setAttribute('aria-hidden', 'true');
                }
            });

            dots.forEach(function (dot, i) {
                dot.classList.toggle('is-active', i === current);
            });
        }

        function goTo(index) {
            current = (index + total) % total;
            elapsed = 0;
            if (progressBar) progressBar.style.width = '0%';
            applyOrbitPositions();
        }

        function tick(now) {
            if (!lastTick) lastTick = now;
            var dt = now - lastTick;
            lastTick = now;

            if (!isPaused && total > 1 && !document.hidden) {
                elapsed += dt;
                var pct = Math.min(100, (elapsed / DURATION) * 100);
                if (progressBar) progressBar.style.width = pct.toFixed(2) + '%';
                if (elapsed >= DURATION) {
                    goTo(current + 1);
                }
            }
            window.requestAnimationFrame(tick);
        }

        cards.forEach(function (card, i) {
            card.addEventListener('click', function () {
                if (i !== current) goTo(i);
            });
        });

        dots.forEach(function (dot, i) {
            dot.addEventListener('click', function () { goTo(i); });
        });

        if (prevBtn) prevBtn.addEventListener('click', function () { goTo(current - 1); });
        if (nextBtn) nextBtn.addEventListener('click', function () { goTo(current + 1); });

        root.addEventListener('mouseenter', function () { isPaused = true; });
        root.addEventListener('mouseleave', function () { isPaused = false; lastTick = 0; });

        var touchStartX = 0;
        var touchStartY = 0;
        stage.addEventListener('touchstart', function (e) {
            if (e.touches && e.touches.length === 1) {
                touchStartX = e.touches[0].clientX;
                touchStartY = e.touches[0].clientY;
                isPaused = true;
            }
        }, { passive: true });
        stage.addEventListener('touchend', function (e) {
            isPaused = false;
            lastTick = 0;
            if (!touchStartX) return;
            var endX = (e.changedTouches && e.changedTouches[0]) ? e.changedTouches[0].clientX : touchStartX;
            var endY = (e.changedTouches && e.changedTouches[0]) ? e.changedTouches[0].clientY : touchStartY;
            var dx = touchStartX - endX;
            var dy = touchStartY - endY;
            touchStartX = 0;
            touchStartY = 0;
            if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy) * 1.2) {
                goTo(dx > 0 ? current + 1 : current - 1);
            }
        }, { passive: true });

        syncStageHeight();
        applyOrbitPositions();

        var resizeTimer;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(syncStageHeight, 150);
        }, { passive: true });

        var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (total > 1 && !prefersReduced) {
            window.requestAnimationFrame(tick);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initOrbitCarousel);
    } else {
        initOrbitCarousel();
    }
})();
</script>
@endif
