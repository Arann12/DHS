@pushOnce('styles')
<style>
    /* ── Shared DHS Frosted Glass & Architectural Sheet System ── */
    .dhs-glass-card {
        position: relative;
        --mx: 50%;
        --my: 50%;
        transition:
            opacity 0.9s cubic-bezier(0.25, 1, 0.5, 1) var(--reveal-delay, 0s),
            transform 0.9s cubic-bezier(0.25, 1, 0.5, 1) var(--reveal-delay, 0s),
            translate 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0s,
            scale 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0s,
            background-color 0.45s ease 0s,
            border-color 0.45s ease 0s,
            box-shadow 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0s;
    }
    .dhs-glass-card::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: inherit;
        pointer-events: none;
        opacity: 0;
        background: radial-gradient(360px circle at var(--mx) var(--my), rgba(255, 255, 255, 0.14), transparent 65%);
        transition: opacity 0.45s ease;
        z-index: 0;
    }
    .dhs-glass-card:hover::before {
        opacity: 1;
    }
    .dhs-glass-card > :not(.absolute) {
        position: relative;
        z-index: 1;
    }

    /* Architectural Sheet Container & Depth */
    .dhs-sheet-stage {
        position: relative;
        padding: 12px 10px;
    }
    @media (min-width: 640px) {
        .dhs-sheet-stage { padding: 18px 20px; }
    }
    @media (min-width: 1024px) {
        .dhs-sheet-stage { padding: 24px 32px; }
    }

    .dhs-arch-sheet {
        position: relative;
        overflow: hidden;
        border-radius: 28px;
        background: linear-gradient(165deg, #16345C 0%, #0F2440 48%, #0B1B31 100%);
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow:
            0 32px 72px -24px rgba(15, 36, 64, 0.56),
            0 12px 28px -12px rgba(15, 36, 64, 0.34),
            inset 0 1px 0 rgba(255, 255, 255, 0.16);
        --sheet-p: 1;
        --seam-p: 1;
        transition: box-shadow 0.45s ease;
    }
    @media (min-width: 640px) {
        .dhs-arch-sheet { border-radius: 40px; }
    }
    @media (min-width: 1024px) {
        .dhs-arch-sheet { border-radius: 48px; }
    }
    html.dhs-motion-ready .dhs-arch-sheet {
        transform: translate3d(0, calc((1 - var(--sheet-p, 1)) * 58px), 0)
                   scale(calc(0.945 + var(--sheet-p, 1) * 0.055));
        transform-origin: center top;
        will-change: transform;
    }

    /* Living Scroll-Driven Red-White Accent Seam */
    .dhs-scroll-seam {
        position: absolute;
        left: 0;
        right: 0;
        height: 4px;
        pointer-events: none;
        z-index: 25;
        overflow: hidden;
    }
    .dhs-scroll-seam-top    { top: 0; }
    .dhs-scroll-seam-bottom { bottom: 0; height: 3px; }

    .dhs-scroll-seam-fill {
        width: 100%;
        height: 100%;
        transform-origin: center center;
        transform: scaleX(calc(0.08 + var(--seam-p, 1) * 0.92));
        background: linear-gradient(
            90deg,
            transparent 0%,
            rgba(255, 255, 255, 0.72) 18%,
            #EF4444 45%,
            #C53030 55%,
            rgba(255, 255, 255, 0.72) 82%,
            transparent 100%
        );
        box-shadow: 0 0 14px rgba(239, 68, 68, 0.55);
        will-change: transform;
    }

    .dhs-scroll-seam-glow {
        position: absolute;
        top: -80px;
        left: 50%;
        width: 78%;
        max-width: 880px;
        height: 185px;
        border-radius: 9999px;
        background: radial-gradient(
            ellipse at center,
            rgba(255, 255, 255, 0.2) 0%,
            rgba(197, 48, 48, 0.16) 36%,
            transparent 72%
        );
        pointer-events: none;
        z-index: 1;
        transform: translateX(-50%) scaleX(calc(0.45 + var(--seam-p, 1) * 0.55));
        opacity: calc(0.2 + var(--seam-p, 1) * 0.8);
        will-change: transform, opacity;
    }

    /* Staggered Luxury Card Reveal & Cushioned Hover Lift */
    .dhs-stagger-card {
        transition:
            translate 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0ms,
            scale 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0ms,
            background-color 0.45s ease 0ms,
            border-color 0.45s ease 0ms,
            box-shadow 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0ms;
    }
    html.dhs-motion-ready .dhs-stagger-card {
        opacity: 0;
        transform: translate3d(0, 52px, 0) scale(0.945);
        transition:
            opacity 0.85s cubic-bezier(0.16, 1, 0.3, 1) var(--stagger-delay, 0ms),
            transform 0.92s cubic-bezier(0.16, 1, 0.3, 1) var(--stagger-delay, 0ms),
            translate 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0ms,
            scale 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0ms,
            background-color 0.45s ease 0ms,
            border-color 0.45s ease 0ms,
            box-shadow 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0ms;
    }
    html.dhs-motion-ready .dhs-stagger-card.is-visible {
        opacity: 1;
        transform: translate3d(0, 0, 0) scale(1);
    }
    .dhs-stagger-card:hover {
        translate: 0 -6px;
    }

    /* Subtle Parallax Layer & Window-Frame Image Parallax (Desktop & Tablet only) */
    .dhs-parallax-layer,
    .dhs-img-parallax {
        will-change: transform;
    }
    @media (max-width: 767px) {
        .dhs-parallax-layer,
        .dhs-img-parallax {
            transform: none !important;
            will-change: auto;
        }
    }

    @keyframes homeOrbDriftA {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50%      { transform: translate(30px, -18px) scale(1.08); }
    }
    @keyframes homeOrbDriftB {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50%      { transform: translate(-26px, 20px) scale(1.06); }
    }
    .home-ambient-a { animation: homeOrbDriftA 18s ease-in-out infinite; }
    .home-ambient-b { animation: homeOrbDriftB 22s ease-in-out infinite; }

    @media (prefers-reduced-motion: reduce) {
        .home-ambient-a, .home-ambient-b { animation: none !important; }
        .dhs-glass-card, .dhs-arch-sheet, .dhs-stagger-card {
            transition: none !important;
            transform: none !important;
            opacity: 1 !important;
        }
        .dhs-scroll-seam-fill { transform: scaleX(1) !important; }
        .dhs-parallax-layer, .dhs-img-parallax { transform: none !important; }
    }
</style>
@endPushOnce

@pushOnce('scripts')
<script>
(function () {
    if (window.__dhsArchMotionInit) return;
    window.__dhsArchMotionInit = true;

    document.addEventListener('DOMContentLoaded', function () {
        // 1. Glass Card Cursor Spotlight
        document.querySelectorAll('.dhs-glass-card').forEach(function (card) {
            card.addEventListener('mousemove', function (e) {
                var rect = card.getBoundingClientRect();
                card.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
                card.style.setProperty('--my', (e.clientY - rect.top) + 'px');
            });
        });

        var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReduced) return;

        document.documentElement.classList.add('dhs-motion-ready');

        // 2. Staggered Luxury Card Reveal
        var staggerCards = Array.prototype.slice.call(document.querySelectorAll('.dhs-stagger-card'));
        if (staggerCards.length) {
            if ('IntersectionObserver' in window) {
                var staggerObserver = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            staggerObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.05, rootMargin: '0px 0px -10px 0px' });

                staggerCards.forEach(function (card) {
                    staggerObserver.observe(card);
                });
            } else {
                staggerCards.forEach(function (card) { card.classList.add('is-visible'); });
            }
        }

        // 3. Scroll-Driven Motion Engine
        var sheets = Array.prototype.slice.call(document.querySelectorAll('[data-arch-sheet]'));
        var parallaxItems = Array.prototype.slice.call(document.querySelectorAll('[data-parallax]'));
        var imgParallaxItems = Array.prototype.slice.call(document.querySelectorAll('[data-img-parallax]'));
        var ticking = false;

        function clamp01(v) {
            return v < 0 ? 0 : (v > 1 ? 1 : v);
        }

        function updateScrollMotion() {
            ticking = false;
            var vh = window.innerHeight || 800;
            var isDesktopOrTablet = window.innerWidth >= 768;

            // Bulletproof visibility guard: never leave in-view or passed cards/reveals hidden
            staggerCards.forEach(function (card) {
                if (!card.classList.contains('is-visible')) {
                    var cr = card.getBoundingClientRect();
                    if (cr.top < vh * 0.96) {
                        card.classList.add('is-visible');
                    }
                }
            });
            document.querySelectorAll('[data-reveal]:not(.is-visible)').forEach(function (el) {
                var er = el.getBoundingClientRect();
                if (er.top < vh * 0.98 && er.bottom > 0) {
                    el.classList.add('is-visible');
                }
            });

            sheets.forEach(function (sheet) {
                var rect = sheet.getBoundingClientRect();
                var enterP = clamp01((vh * 1.02 - rect.top) / (vh * 0.82));
                var easedSheet = 1 - Math.pow(1 - enterP, 2.6);
                var seamP = clamp01((vh * 0.94 - rect.top) / (vh * 0.68));
                var easedSeam = 1 - Math.pow(1 - seamP, 2.0);

                sheet.style.setProperty('--sheet-p', easedSheet.toFixed(4));
                sheet.style.setProperty('--seam-p', easedSeam.toFixed(4));
            });

            parallaxItems.forEach(function (el) {
                if (!isDesktopOrTablet) {
                    el.style.transform = '';
                    return;
                }
                var speed = parseFloat(el.getAttribute('data-parallax')) || 0;
                var rect = el.getBoundingClientRect();
                if (rect.bottom < -160 || rect.top > vh + 160) return;

                var centerOffset = (rect.top + rect.height * 0.5 - vh * 0.5) / vh;
                var clampedOffset = Math.max(-1, Math.min(1, centerOffset));
                el.style.transform = 'translate3d(0, ' + (clampedOffset * speed).toFixed(2) + 'px, 0)';
            });

            imgParallaxItems.forEach(function (img) {
                if (!isDesktopOrTablet) {
                    img.style.transform = '';
                    return;
                }
                var range = parseFloat(img.getAttribute('data-img-parallax')) || 32;
                var parent = img.parentElement || img;
                var rect = parent.getBoundingClientRect();
                if (rect.bottom < -160 || rect.top > vh + 160) return;

                var progress = (rect.top + rect.height * 0.5 - vh * 0.5) / vh;
                var clamped = Math.max(-1, Math.min(1, progress));
                img.style.transform = 'translate3d(0, ' + (clamped * range).toFixed(2) + 'px, 0) scale(1.16)';
            });
        }

        function requestUpdate() {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(updateScrollMotion);
            }
        }

        window.addEventListener('scroll', requestUpdate, { passive: true });
        window.addEventListener('resize', requestUpdate, { passive: true });
        updateScrollMotion();
    });
})();
</script>
@endPushOnce
