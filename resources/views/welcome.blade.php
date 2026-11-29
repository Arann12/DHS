@extends('layouts.app')

@php
    $heroContent = isset($sections['hero']) ? (is_array($sections['hero']->section_content) ? $sections['hero']->section_content : json_decode($sections['hero']->section_content ?? '[]', true)) : [];
    $heroOverline = $heroContent['overline'] ?? 'DENPASAR HOTEL SCHOOL — PUSAT PELATIHAN VOKASI INTERNASIONAL DI BALI';
    $heroHeadline = $heroContent['headline'] ?? 'Membentuk Masa Depan Perhotelan Global';
    $heroCta1Text = $heroContent['cta1_text'] ?? 'JELAJAHI PROGRAM';
    $heroCta1Link = $heroContent['cta1_link'] ?? '/akademi';
    $heroCta2Text = $heroContent['cta2_text'] ?? 'DAFTAR SEKARANG';
    $heroCta2Link = $heroContent['cta2_link'] ?? '/formulir-pendaftaran';
    if ($heroCta2Link === '/cara-mendaftar') { $heroCta2Link = '/formulir-pendaftaran'; }
    $heroScrollText = $heroContent['scroll_text'] ?? 'Geser Untuk Scroll';
    $heroBgImage = !empty($heroContent['background_image']) ? $heroContent['background_image'] : 'https://lh3.googleusercontent.com/aida-public/AB6AXuBaJKFYExsjON0pHP43rfmOAIqTkD_R2sTlmKK5Y3CMDGPSja6oJ9DR5erhpkcJFaGwf8hwJZD58ClcpjuTPYEL5LyfjSjhB-t-AumWxxUO-avGgwTwc2wPhoyV6tw23si9SHWgb-5qyJtdTi6WaHdheSZI6A0nWVeXVQ69zkjhtBFvmGPvNvIy5vgQ3-jvlnbQ4bpVLKjjmedqgkXlfk0i_oXHtaIcsJSv5idQg1RZWqqLN8RrwIF70A';
    $heroVideoType = $heroContent['background_video_type'] ?? '';
    $heroVideoUrl = $heroContent['background_video_url'] ?? '';

    $aboutContent = isset($sections['about']) ? (is_array($sections['about']->section_content) ? $sections['about']->section_content : json_decode($sections['about']->section_content ?? '[]', true)) : [];
    $aboutLabel = $aboutContent['label'] ?? 'SEKILAS DHS';
    $aboutHeadline = $aboutContent['headline'] ?? 'Transformasi Menuju Unggul.';
    $aboutP1 = $aboutContent['paragraph1'] ?? 'Denpasar Hotel School (DHS) adalah lembaga pendidikan dan pelatihan bidang perhotelan yang mengusung pendidikan luar negeri dengan mengintegrasikan lembaga pendidikan dan pelatihan dengan dunia industri. DHS bernaung di bawah Yayasan Guna Widya Paramesthi.';
@endphp

@section('title', 'Denpasar Hotel School — International Vocational Training Center in Bali')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) $aboutP1), 160))
@section('og_image', !empty($heroContent['background_image']) ? $heroContent['background_image'] : '/image/hero_registration.jpg')

@php
    $aboutP2 = $aboutContent['paragraph2'] ?? 'Lembaga ini didirikan untuk memberi kesempatan generasi muda Indonesia menjadi tenaga profesional bidang perhotelan, hospitality, kapal pesiar dan pariwisata, serta belajar sambil bekerja di luar negeri.';
    $aboutNote = $aboutContent['note'] ?? 'Mencetak SDM pariwisata yang unggul, kompeten, dan siap bersaing di tingkat global.';
    $aboutImage = !empty($aboutContent['image']) ? $aboutContent['image'] : 'https://lh3.googleusercontent.com/aida-public/AB6AXuA5jkBzd0EqrT-cphGIkzHYDH2a7dpxzv95e4cWzjIaFRYe8B3poCp2NncsdrneEW_ldLWrzvbO4JcdyzzGiQ-Mvb33B6kEHzU80DleUBPVkvlrCikONCi2W8yS5aMmee0S50iv_AYi1wUI-pnY1lPSKs2H7rnAXGxAPLvpZ9j5QBG9pWjHTb3FiXnNHZa6j5uJnKPdjulHepAKqk6Eb1zivof6CfMQt0IRObJoQROAn60P6jzRyfcrAQ';

    $visionContent = isset($sections['vision']) ? (is_array($sections['vision']->section_content) ? $sections['vision']->section_content : json_decode($sections['vision']->section_content ?? '[]', true)) : [];
    $visionSectionTitle = $visionContent['sectionTitle'] ?? 'Standar Visioner.';
    $visionVisiLabel = $visionContent['visiLabel'] ?? 'VISI';
    $visionText = $visionContent['vision_text'] ?? 'Mentransformasi lulusan SMA, SMK, dan sederajat menjadi tenaga profesional di bidang perhotelan dan pariwisata yang mau dan mampu bersaing di tingkat global.';
    $visionMisiLabel = $visionContent['misiLabel'] ?? 'MISI';
    $visionMisiItems = $visionContent['misiItems'] ?? [
        'Melaksanakan program pendidikan inovatif sesuai kebutuhan industri.',
        'Mengembangkan sumberdaya pendidikan dan pelatihan secara profesional.',
        'Memberikan kesempatan mahasiswa untuk belajar sambil bekerja di Australia, Jerman dan Asia Tenggara.'
    ];
    $visionCoreValues = $visionContent['coreValues'] ?? [
        ['icon' => 'verified', 'title' => 'Integritas', 'desc' => 'Membentuk insan pariwisata yang kompeten dan berdaya saing tinggi.'],
        ['icon' => 'fact_check', 'title' => 'Tanggung Jawab', 'desc' => 'Menghasilkan lulusan yang sesuai kriteria dunia kerja masa depan.'],
        ['icon' => 'star', 'title' => 'Kualitas', 'desc' => 'Berfokus pada penyediaan solusi dan kualitas pembelajaran terbaik.'],
        ['icon' => 'public', 'title' => 'Global Network', 'desc' => 'Kesempatan kerja & belajar di Australia, Jerman & Asia Tenggara.']
    ];

    $campusContent = isset($sections['campus']) ? (is_array($sections['campus']->section_content) ? $sections['campus']->section_content : json_decode($sections['campus']->section_content ?? '[]', true)) : [];
    $campusTitle = $campusContent['title'] ?? 'Kehidupan & Lingkungan Kampus';

    $defaultCampusFotos = [
        ['src' => '/image/campus_students.jpg', 'alt' => 'Praktik Mahasiswa Perhotelan'],
        ['src' => '/image/culinary_students.jpg', 'alt' => 'Praktikum Culinary Arts & Kitchen Chef'],
        ['src' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800&auto=format&fit=crop', 'alt' => 'Pelatihan Restaurant & F&B Service'],
        ['src' => 'https://images.unsplash.com/photo-1574096079513-d8259312b785?w=800&auto=format&fit=crop', 'alt' => 'Praktik Bartending & Mixology'],
        ['src' => '/image/hotel_lobby.jpg', 'alt' => 'Simulasi Perhotelan & Hospitality Suite'],
        ['src' => 'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=800&auto=format&fit=crop', 'alt' => 'Simulasi Front Office & Pelayanan Tamu']
    ];

    $savedFotos = $campusContent['fotos'] ?? [];
    $campusFotos = [];
    $totalSlots = max(6, count($savedFotos));
    for ($i = 0; $i < $totalSlots; $i++) {
        if (!empty($savedFotos[$i]['src'])) {
            $campusFotos[] = $savedFotos[$i];
        } elseif (isset($defaultCampusFotos[$i])) {
            $campusFotos[] = $defaultCampusFotos[$i];
        }
    }

    $academyContent = isset($sections['academy']) ? (is_array($sections['academy']->section_content) ? $sections['academy']->section_content : json_decode($sections['academy']->section_content ?? '[]', true)) : [];
    $academyLabel = $academyContent['label'] ?? 'AKADEMI UNGGULAN';
    $academyHeadline = $academyContent['headline'] ?? 'Disiplin & Pelatihan Profesional Kami';
    $academySectionTitle = $academyHeadline; // alias used in view
    $academyCards = $academyContent['cards'] ?? [
        ['title' => 'Program Internasional', 'desc' => 'Pendidikan luar negeri berpartner dengan TAFE Australia & The Hotel School, serta Ausbildung Jerman.', 'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDXptvnod1HxEn1Bx6IezKWRBCwkykUPMcRW74guW5_55XXUaalkhFqPnoliMwG70kGUvZe7BZdcexnivnWW1-lK7WedS10yZF0nB7J_ZTIXnug_xa2_b0l7ZH3uXNLTJROPIqkEBqhJapvitg8WQoVxzwTyJuSq4r3rcPwfmvU8uPENXrzHnh0AbgLiOgwmys8JVmMCyf7XQYs5X0T0iaZxtDoi7jQJeSzDcGZwmF17aEOKwCkODnBOQ', 'link' => '/akademi?filter=internasional'],
        ['title' => 'Vokasi 2 Tahun', 'desc' => 'Jurusan Culinary Arts, Perhotelan, & F&B Service dengan jaminan OJT hotel bintang 4 & 5.', 'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAxW5mY_zGD0HDOuwOrmrluxFe62YYnMPXOVLSqWRlgjb2vMXfJRycIhaY-CD9oObxiUpXDfsNqINeygV8X8D-cGXIgF1TsGf1oTPgW6_TY1GU8KeHFIgeVZgBDZxo-77h1BWpzJ4Z6JQaflVOHy1jq3aT80-6ua894112IvlKWSK8uWYLygVc8fO53xwVQEVcu7Od_VANVKjmstsZjgZrBxMmHgC8V-HwKbyyG_7PWWcGVDbWh2uLnNw', 'link' => '/akademi?filter=2-tahun'],
        ['title' => 'Program Eksekutif', 'desc' => 'Program singkat 6 bulan kapal pesiar (Cook, Steward, Bartender) dengan bonus gratis paspor & seaman book.', 'image' => '/image/Kapal.jpg', 'link' => '/akademi?filter=eksekutif']
    ];

    $facilitiesContent = isset($sections['facilities']) ? (is_array($sections['facilities']->section_content) ? $sections['facilities']->section_content : json_decode($sections['facilities']->section_content ?? '[]', true)) : [];
    $facilitiesTitle = $facilitiesContent['title'] ?? 'FASILITAS KELAS DUNIA';
    $facilitiesLabel = $facilitiesTitle; // alias used in view
    $facilitiesItems = $facilitiesContent['items'] ?? [
        ['label' => 'DAPUR INDUSTRI', 'image' => 'https://images.unsplash.com/photo-1622021142947-da7dedc7c39a?w=800&auto=format&fit=crop'],
        ['label' => 'KAMAR SUITE SIMULASI', 'image' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=800&auto=format&fit=crop'],
        ['label' => 'BAR PELATIHAN', 'image' => 'https://images.unsplash.com/photo-1598994671512-395d7a6147e0?w=800&auto=format&fit=crop']
    ];

    $directorContent = isset($sections['director']) ? (is_array($sections['director']->section_content) ? $sections['director']->section_content : json_decode($sections['director']->section_content ?? '[]', true)) : [];
    $directorLabel = $directorContent['label'] ?? 'PESAN DIREKTUR';
    $directorMessage = $directorContent['message'] ?? 'Halo sahabat excellent, Denpasar Hotel School hadir dengan sebuah komitmen untuk mengantarkan calon profesional muda menjadi SDM Indonesia yang unggul dan kompeten. Di Denpasar Hotel School, Anda akan dilatih oleh para praktisi yang telah berpengalaman di bidangnya masing-masing. Mari bergabung bersama kami, Denpasar Hotel School, kami siap mengawal Anda menjadi profesional muda yang kompeten dan memiliki daya saing global.';
    $directorName = $directorContent['name'] ?? 'I Made Dwija Suastana, S.H., M.H.';
    $directorTitle = $directorContent['title'] ?? 'DIREKTUR DENPASAR HOTEL SCHOOL — SALAM EXCELLENT!';

    $contactContent = isset($sections['contact']) ? (is_array($sections['contact']->section_content) ? $sections['contact']->section_content : json_decode($sections['contact']->section_content ?? '[]', true)) : [];
    $contactDenpasarAddr = $contactContent['denpasar_address'] ?? 'Jl. Sari Dana IV No. 1 Gatsu Barat, Denpasar 80116, Bali';
    $contactDenpasarWa = $contactContent['denpasar_wa'] ?? '+62 81 246 319966';
    $contactDenpasarEmail = $contactContent['denpasar_email'] ?? 'dhsvokasi@gmail.com';

    $contactKlungkungAddr = $contactContent['klungkung_address'] ?? 'Jl. Raya Takmung No. 36, Klungkung 80752, Bali';
    $contactKlungkungPhone = $contactContent['klungkung_phone'] ?? '+0366 5582998';
    $contactKlungkungWa = $contactContent['klungkung_wa'] ?? '+62 81 337 106480';

    $contactFormContent = isset($sections['contact_form']) ? (is_array($sections['contact_form']->section_content) ? $sections['contact_form']->section_content : json_decode($sections['contact_form']->section_content ?? '[]', true)) : [];
    $contactFormTitle = $contactFormContent['title'] ?? 'Kirim Pertanyaan';
    $contactFormSubtitle = $contactFormContent['subtitle'] ?? 'Isi formulir — pesan dikirim otomatis ke email resmi kami.';
    $contactFormEmail = $contactFormContent['recipient_email'] ?? ($contactDenpasarEmail ?? 'dhsvokasi@gmail.com');
    $contactFormButtonText = $contactFormContent['button_text'] ?? 'KIRIM VIA EMAIL';

    $contactSectionLabel = $contactContent['section_label'] ?? 'KONTAK';
    $contactSectionTitle = $contactContent['section_title'] ?? 'Hubungi Kami.';
    // URL embed untuk iframe peta (disimpan langsung sebagai URL embed dari Google Maps)
    $contactGoogleMapsEmbedUrl = $contactContent['google_maps'] ?? $contactContent['google_maps_url'] ?? '';
    // URL arah untuk tombol "Petunjuk Arah" (URL biasa Google Maps)
    $contactGoogleMapsUrl = $contactContent['google_maps_dir'] ?? $contactContent['google_maps_url'] ?? $footerSettings['google_maps_url'] ?? 'https://maps.google.com/?q=Denpasar+Hotel+School';

    // Jika URL embed kosong atau masih URL biasa, konversi ke format embed
    if (empty($contactGoogleMapsEmbedUrl) || !str_contains($contactGoogleMapsEmbedUrl, '/maps/embed')) {
        $raw = $contactGoogleMapsEmbedUrl ?: $contactGoogleMapsUrl;
        if (preg_match('/[?&]q=([^&]+)/', $raw, $m)) {
            $contactGoogleMapsEmbedUrl = 'https://maps.google.com/maps?q=' . $m[1] . '&output=embed';
        } elseif (preg_match('#/maps/place/([^/@?]+)#', $raw, $m)) {
            $contactGoogleMapsEmbedUrl = 'https://maps.google.com/maps?q=' . $m[1] . '&output=embed';
        } elseif (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $raw, $m)) {
            $contactGoogleMapsEmbedUrl = 'https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d500!2d' . $m[2] . '!3d' . $m[1] . '!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sid!2sid!4v1';
        } else {
            // Fallback hardcoded ke lokasi DHS Denpasar
            $contactGoogleMapsEmbedUrl = 'https://maps.google.com/maps?q=Jl+Sari+Dana+IV+No+1+Gatsu+Barat+Denpasar+Bali&output=embed';
        }
    }

    $contactLinktreeUrl = $contactContent['linktree'] ?? $contactContent['linktree_url'] ?? $footerSettings['linktree_url'] ?? 'https://linktr.ee/BiayaPendidikan_DHS';

    $partnerContent = isset($sections['partner']) ? (is_array($sections['partner']->section_content) ? $sections['partner']->section_content : json_decode($sections['partner']->section_content ?? '[]', true)) : [];
    $partnerLabel = $partnerContent['label'] ?? 'Kemitraan & Jaringan Global';
    $partnerTitle = $partnerContent['title'] ?? 'Partnership Program';
    $partnerDesc = $partnerContent['desc'] ?? 'DHS berkomitmen penuh untuk mengintegrasikan pendidikan vokasi dengan dunia industri global. Program ini menjamin penempatan magang internasional (OJT) berkualitas dan penyaluran kerja langsung di hotel bintang 4 & 5 serta kapal pesiar mewah tanpa potongan agen fee (Zero Agent Fee).';

    $newsContent = isset($sections['news']) ? (is_array($sections['news']->section_content) ? $sections['news']->section_content : json_decode($sections['news']->section_content ?? '[]', true)) : [];
    $newsLabel = $newsContent['label'] ?? 'WAWASAN';
    $newsSectionTitle = $newsContent['title'] ?? 'Berita & Artikel.';
@endphp

@section('content')
    @include('partials.architectural-motion')
    <!-- Hero Section — w-full so Android never leaves a side gutter -->
    <section class="relative w-full flex items-center justify-center text-center overflow-hidden"
        style="min-height: 100vh; min-height: 100svh;">
        <div class="absolute inset-0 bg-black/35 z-10"></div>
        @if(($heroVideoType === 'youtube' || $heroVideoType === 'vimeo') && $heroVideoUrl)
            <iframe class="dhs-img-parallax absolute inset-0 w-full h-full object-cover" data-img-parallax="48"
                src="{{ $heroVideoUrl }}{{ str_contains($heroVideoUrl, '?') ? '&autoplay=1&mute=1' : '?autoplay=1&mute=1' }}"
                frameborder="0" allow="autoplay; encrypted-media" allowfullscreen style="pointer-events:none;"></iframe>
        @elseif($heroVideoType === 'uploaded' && $heroVideoUrl)
            <video autoplay muted loop playsinline class="dhs-img-parallax absolute inset-0 w-full h-full object-cover" data-img-parallax="48"
                poster="{{ $heroBgImage }}">
                <source src="{{ $heroVideoUrl }}" type="{{ str_ends_with(strtolower($heroVideoUrl), '.webm') ? 'video/webm' : 'video/mp4' }}">
            </video>
        @else
            <img alt="Hotel Lobby" class="dhs-img-parallax absolute inset-0 w-full h-full object-cover" data-img-parallax="48" src="{{ $heroBgImage }}">
        @endif

        <div class="dhs-parallax-layer relative z-20 px-4 sm:px-6 max-w-4xl mx-auto mt-16 sm:mt-20" data-parallax="-46">
            <div class="mb-4 sm:mb-6 inline-flex items-center space-x-2 sm:space-x-3 text-white">
                <span class="h-[1px] w-6 sm:w-8 bg-white/60"></span>
                <span class="label-text text-white/90 text-[0.6rem] sm:text-xs" data-id="{{ $heroOverline }}"
                    data-en="{{ $heroOverline }}">{{ $heroOverline }}</span>
                <span class="h-[1px] w-6 sm:w-8 bg-white/60"></span>
            </div>
            <h1 class="text-3xl sm:text-5xl md:text-7xl font-serif text-white mb-6 sm:mb-10 leading-tight">
                <span data-id="{{ $heroHeadline }}" data-en="{{ $heroHeadline }}">{{ $heroHeadline }}</span>
            </h1>

            <div class="flex flex-col sm:flex-row justify-center gap-3 sm:gap-0 sm:space-x-6">
                <!-- Used bg-dhs-navy instead of #1C1A17 as per DESIGN.md -->
                <a class="px-6 sm:px-8 py-3 sm:py-4 bg-dhs-navy text-white text-xs sm:text-sm font-bold tracking-widest uppercase hover:bg-dhs-darknavy transition-colors rounded-md"
                    href="{{ $heroCta1Link }}"><span data-id="{{ $heroCta1Text }}"
                        data-en="{{ $heroCta1Text }}">{{ $heroCta1Text }}</span></a>
                <a class="px-6 sm:px-8 py-3 sm:py-4 bg-white/20 backdrop-blur-sm text-white text-xs sm:text-sm font-bold tracking-widest uppercase border border-white/40 hover:bg-white/30 transition-colors rounded-md"
                    href="{{ $heroCta2Link }}"><span data-id="{{ $heroCta2Text }}"
                        data-en="{{ $heroCta2Text }}">{{ $heroCta2Text }}</span></a>
            </div>
        </div>

        <div class="absolute bottom-6 sm:bottom-10 left-1/2 transform -translate-x-1/2 z-20 flex flex-col items-center">
            <span class="text-[0.6rem] sm:text-xs uppercase tracking-widest text-white mb-2 sm:mb-3" data-id="{{ $heroScrollText }}"
                data-en="{{ $heroScrollText }}">{{ $heroScrollText }}</span>
            <!-- Animated down arrow -->
            <div class="flex flex-col items-center">
                <span class="material-icons-round text-white/80 scroll-arrow"
                    style="animation: scrollArrow 1.5s ease-in-out infinite;">expand_more</span>
                <span class="material-icons-round text-white/80 scroll-arrow"
                    style="animation: scrollArrow 1.5s ease-in-out 0.3s infinite;">expand_more</span>
            </div>
        </div>
        <style>
            @keyframes scrollArrow {
                0% {
                    opacity: 0;
                    transform: translateY(-6px);
                }

                50% {
                    opacity: 1;
                    transform: translateY(0);
                }

                100% {
                    opacity: 0;
                    transform: translateY(6px);
                }
            }
        </style>
    </section>

    <!-- About Intro Section — Starts Cleanly Below Full-Screen Hero -->
    <section class="relative bg-white py-16 sm:py-24 md:py-28 px-4 sm:px-6 md:px-16 overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-2 gap-10 sm:gap-16 md:gap-24 items-center">
                <div class="dhs-parallax-layer" data-parallax="-26">
                    <div data-reveal="fade-right">
                        <!-- text-primary resolved to DHS Red (#C53030) as per DESIGN.md -->
                        <span class="label-text text-primary mb-4 block" data-id="{{ $aboutLabel }}"
                            data-en="ABOUT US">{{ $aboutLabel }}</span>
                        <h2 class="text-3xl sm:text-5xl md:text-6xl font-serif mb-6 sm:mb-8 leading-tight text-text-light">
                            <span data-id="{{ $aboutHeadline }}" data-en="{{ $aboutHeadline }}">{{ $aboutHeadline }}</span>
                        </h2>

                        <div class="space-y-6 text-dhs-darknavy leading-relaxed">
                            <p><span data-id="{{ $aboutP1 }}" data-en="{{ $aboutP1 }}">{{ $aboutP1 }}</span></p>
                            <p><span data-id="{{ $aboutP2 }}" data-en="{{ $aboutP2 }}">{{ $aboutP2 }}</span></p>
                        </div>

                        <div class="flex flex-wrap gap-8 sm:gap-16 mt-8 sm:mt-12 pt-8 sm:pt-12 border-t border-black/10">
                            @foreach($stats->take(2) as $stat)
                                @php
                                    $rawVal = $stat->stat_value ?? '0';
                                    $numPart = preg_replace('/[^0-9]/', '', $rawVal);
                                    $suffixPart = preg_replace('/[0-9]/', '', $rawVal);
                                @endphp
                                <div>
                                    <div class="text-3xl sm:text-4xl font-serif mb-2 flex items-baseline text-text-light font-bold"
                                         data-counter="{{ $numPart }}"
                                         data-suffix="{{ $suffixPart }}">
                                        <span class="counter-number">0</span><span class="text-primary font-normal text-2xl sm:text-3xl ml-0.5">{{ $suffixPart }}</span>
                                    </div>
                                    <div class="label-text text-muted-light text-[0.6rem] tracking-wider">{{ strtoupper($stat->stat_label) }}</div>
                                </div>
                            @endforeach
                            <div class="text-xs sm:text-sm italic text-muted-light w-full sm:w-auto mt-2 sm:mt-0" data-id="{{ $aboutNote }}" data-en="{{ $aboutNote }}">
                                {{ $aboutNote }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dhs-parallax-layer" data-parallax="32">
                    <div class="relative h-[350px] sm:h-[500px] md:h-[700px] w-full ml-auto md:w-[85%] rounded-2xl overflow-hidden shadow-xl border border-slate-200/70" data-reveal="fade-left" data-delay="200">
                        <img alt="Hotel Interior" class="dhs-img-parallax w-full h-full object-cover" data-img-parallax="42" src="{{ $aboutImage }}">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission Section — Architectural Sheet + Scroll Motion -->
    <div class="dhs-sheet-stage bg-white">
        <section class="dhs-arch-sheet bg-dhs-darknavy py-16 sm:py-24 text-white px-5 sm:px-8 md:px-14 lg:px-16" data-arch-sheet>
            <div class="dhs-scroll-seam dhs-scroll-seam-top" aria-hidden="true"><div class="dhs-scroll-seam-fill"></div></div>
            <div class="dhs-scroll-seam dhs-scroll-seam-bottom" aria-hidden="true"><div class="dhs-scroll-seam-fill"></div></div>
            <div class="dhs-scroll-seam-glow" aria-hidden="true"></div>
            <div class="home-ambient-a absolute -top-24 right-0 w-[420px] h-[420px] rounded-full bg-white/[0.045] blur-3xl pointer-events-none"></div>
            <div class="home-ambient-b absolute -bottom-24 left-0 w-[360px] h-[360px] rounded-full bg-primary/[0.07] blur-3xl pointer-events-none"></div>
            <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-10 sm:gap-16 md:gap-20 items-center relative z-10">
                <div class="dhs-parallax-layer" data-parallax="-26">
                    <div data-reveal="fade-right">
                        <h2 class="text-3xl sm:text-5xl md:text-6xl font-serif mb-10 sm:mb-14 leading-tight text-white">
                            <span data-id="{{ $visionSectionTitle }}" data-en="Vision & Mission">{{ $visionSectionTitle }}</span>
                        </h2>

                        <div class="mb-8 sm:mb-12">
                            <span class="label-text text-red-400 mb-4 block" data-id="{{ $visionVisiLabel }}"
                                data-en="VISION">{{ $visionVisiLabel }}</span>
                            <p class="font-serif text-lg sm:text-2xl italic leading-relaxed text-white/90">
                                <span>"{{ $visionText }}"</span>
                            </p>
                        </div>

                        <div>
                            <span class="label-text text-red-400 mb-6 block" data-id="{{ $visionMisiLabel }}"
                                data-en="MISSION">{{ $visionMisiLabel }}</span>
                            <ul class="space-y-4">
                                @foreach($visionMisiItems as $misi)
                                    <li class="flex items-start">
                                        <span class="material-icons text-red-400 mr-4 mt-1">check_circle_outline</span>
                                        <span class="text-white/80 leading-relaxed" data-id="{{ $misi }}">{{ $misi }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="dhs-parallax-layer" data-parallax="24">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 content-center">
                        <!-- Refined Glass Bento Core Values Cards (Prompt Snappy Reveal) -->
                        @foreach($visionCoreValues as $idx => $val)
                            <div class="dhs-glass-card group relative rounded-2xl bg-white/[0.06] hover:bg-white/[0.11] backdrop-blur-md border border-white/15 hover:border-white/30 p-6 sm:p-7 min-h-[215px] flex flex-col justify-between transition-all duration-500 ease-out hover:-translate-y-1.5 shadow-[0_14px_34px_-14px_rgba(0,0,0,0.45)] overflow-hidden"
                                data-reveal="zoom-in" data-delay="{{ ($idx + 1) * 100 }}">
                                <!-- Top subtle white sheen -->
                                <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/35 to-transparent pointer-events-none"></div>

                                <div class="flex items-start justify-between gap-3 mb-6">
                                    <div class="w-12 h-12 rounded-xl bg-primary/20 border border-red-400/30 text-red-400 group-hover:bg-primary group-hover:text-white group-hover:border-primary flex items-center justify-center transition-all duration-500">
                                        <span class="material-icons text-2xl">{{ $val['icon'] ?? 'verified' }}</span>
                                    </div>
                                    <span class="font-serif text-2xl font-bold text-white/20 group-hover:text-white/40 transition-colors duration-500 select-none">
                                        {{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                </div>

                                <div>
                                    <div class="w-7 h-[2px] bg-primary group-hover:w-12 transition-all duration-500 mb-3 rounded-full"></div>
                                    <h4 class="font-serif font-bold text-lg sm:text-[19px] mb-2 text-white leading-snug" data-id="{{ $val['title'] ?? '' }}">
                                        {{ $val['title'] ?? '' }}
                                    </h4>
                                    <p class="text-xs sm:text-[13px] text-white/75 leading-relaxed" data-id="{{ $val['desc'] ?? '' }}">
                                        {{ $val['desc'] ?? '' }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Campus Life Gallery -->
    <section class="min-h-screen flex flex-col justify-center py-16 sm:py-20 lg:py-24 bg-white px-4 sm:px-6 md:px-16">
        <div class="max-w-7xl mx-auto w-full">
            <div class="dhs-parallax-layer text-center mb-8 sm:mb-12 lg:mb-16" data-parallax="-10">
                <div data-reveal="fade-up">
                    <span class="label-text text-primary mb-3 block" data-id="KEHIDUPAN KAMPUS" data-en="CAMPUS LIFE">KEHIDUPAN KAMPUS</span>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-serif text-text-light">
                        <span data-id="{{ $campusTitle }}" data-en="{{ $campusTitle }}">{{ $campusTitle }}</span>
                    </h2>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 sm:gap-8">
                @foreach($campusFotos as $idx => $foto)
                    <div class="dhs-stagger-card group relative rounded-2xl overflow-hidden shadow-md border border-slate-200/70 bg-gray-100 h-[300px] sm:h-[420px] md:h-[480px] lg:h-[540px] xl:h-[580px] cursor-pointer dhs-lightbox-trigger"
                        data-lightbox-src="{{ $foto['src'] ?? '' }}"
                        data-lightbox-caption="{{ $foto['alt'] ?? 'Kehidupan Kampus DHS' }}"
                        style="--stagger-delay: {{ ($idx % 3) * 160 }}ms;">
                        <img alt="{{ $foto['alt'] ?? 'Foto Kampus' }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                            src="{{ $foto['src'] ?? '' }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0F2440]/55 via-transparent to-transparent opacity-70 group-hover:opacity-90 transition-opacity duration-400 pointer-events-none"></div>
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none flex items-center justify-center">
                            <span class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-md border border-white/35 text-white flex items-center justify-center shadow-lg transform scale-90 group-hover:scale-100 transition-transform duration-300">
                                <span class="material-icons text-xl">zoom_in</span>
                            </span>
                        </div>
                        @if(!empty($foto['alt']))
                            <div class="absolute bottom-4 left-5 right-5 text-white text-xs font-medium uppercase tracking-wider line-clamp-1 pointer-events-none drop-shadow-sm">
                                {{ $foto['alt'] }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Disciplines & Programs Section — Architectural Sheet + Scroll Motion -->
    <div class="dhs-sheet-stage bg-white">
        <section class="dhs-arch-sheet bg-dhs-darknavy py-16 sm:py-24 text-white px-5 sm:px-8 md:px-14 lg:px-16" data-arch-sheet>
            <div class="dhs-scroll-seam dhs-scroll-seam-top" aria-hidden="true"><div class="dhs-scroll-seam-fill"></div></div>
            <div class="dhs-scroll-seam dhs-scroll-seam-bottom" aria-hidden="true"><div class="dhs-scroll-seam-fill"></div></div>
            <div class="dhs-scroll-seam-glow" aria-hidden="true"></div>
            <div class="home-ambient-a absolute -top-24 -left-24 w-96 h-96 rounded-full bg-white/[0.045] blur-3xl pointer-events-none"></div>
            <div class="home-ambient-b absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-primary/[0.08] blur-3xl pointer-events-none"></div>
            <div class="max-w-7xl mx-auto relative z-10">
                <div class="dhs-parallax-layer" data-parallax="-12">
                    <div class="flex flex-col md:flex-row justify-between items-center text-center md:items-end md:text-left mb-10 sm:mb-16" data-reveal="fade-up">
                        <div>
                            <span class="label-text text-red-400 mb-4 block" data-id="{{ $academyLabel }}"
                                data-en="ACADEMY">{{ $academyLabel }}</span>
                            <h2 class="text-3xl sm:text-5xl md:text-6xl font-serif leading-tight text-white">
                                <span data-id="{{ $academySectionTitle }}"
                                    data-en="{{ $academySectionTitle }}">{{ $academySectionTitle }}</span>
                            </h2>
                        </div>
                        <a class="label-text border-b border-red-400 pb-1 mt-6 md:mt-0 hover:text-red-300 transition-colors text-white flex items-center"
                            href="/akademi">
                            <span data-id="LIHAT SEMUA PROGRAM" data-en="VIEW ALL PROGRAMS">LIHAT SEMUA PROGRAM</span> <span
                                class="material-icons text-xs ml-1">arrow_forward</span>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                    @foreach($academyCards as $idx => $card)
                        <a href="{{ $card['link'] ?? '/akademi' }}"
                           class="dhs-glass-card dhs-stagger-card group rounded-2xl overflow-hidden bg-white/[0.06] hover:bg-white/[0.11] backdrop-blur-md border border-white/15 hover:border-white/30 shadow-[0_18px_42px_-16px_rgba(0,0,0,0.48)] flex flex-col"
                           style="--stagger-delay: {{ $idx * 170 }}ms;">
                            <!-- Subtle top specular white edge -->
                            <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/40 to-transparent z-20 pointer-events-none"></div>

                            <div class="relative overflow-hidden h-[210px] sm:h-[240px] md:h-[260px]">
                                <img alt="{{ $card['title'] ?? '' }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                                    src="{{ $card['image'] ?? '' }}">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0F2440]/85 via-[#0F2440]/15 to-transparent"></div>
                                <span class="absolute top-4 left-4 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#0F2440]/60 backdrop-blur-md border border-white/25 text-white text-[11px] font-bold tracking-wider">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                    <span>0{{ $idx + 1 }}</span>
                                </span>
                            </div>
                            <div class="p-7 sm:p-8 flex flex-col justify-between flex-1">
                                <div>
                                    <div class="w-7 h-[2px] bg-primary group-hover:w-12 transition-all duration-500 mb-3.5 rounded-full"></div>
                                    <h3 class="text-2xl font-serif font-bold mb-3 text-white leading-snug"><span
                                            data-id="{{ $card['title'] ?? '' }}">{{ $card['title'] ?? '' }}</span></h3>
                                    <p class="text-white/75 mb-7 text-sm leading-relaxed">
                                        <span data-id="{{ $card['desc'] ?? '' }}">{{ $card['desc'] ?? '' }}</span>
                                    </p>
                                </div>
                                <span class="pt-4 border-t border-white/12 label-text text-xs text-white group-hover:text-red-300 transition-colors inline-flex items-center justify-between w-full">
                                    <span data-id="DETAIL PROGRAM" data-en="PROGRAM DETAILS">DETAIL PROGRAM</span>
                                    <span class="material-icons text-base transition-transform duration-300 group-hover:translate-x-1.5">arrow_forward</span>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    </div>

    <!-- Facilities Showcase -->
    <section class="py-16 sm:py-24 px-4 sm:px-6 md:px-16 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-10 sm:mb-16" data-reveal="fade-up">
                <span class="label-text text-text-light" data-id="{{ $facilitiesLabel }}"
                    data-en="FACILITIES">{{ $facilitiesLabel }}</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                @if(isset($facilitiesItems[0]))
                    <div class="dhs-parallax-layer md:col-span-2" data-parallax="-24">
                        <div class="relative rounded-2xl h-[300px] sm:h-[400px] md:h-[600px] group overflow-hidden cursor-pointer dhs-lightbox-trigger shadow-md"
                            data-lightbox-src="{{ $facilitiesItems[0]['image'] ?? '' }}"
                            data-lightbox-caption="{{ $facilitiesItems[0]['label'] ?? 'Fasilitas Kampus DHS' }}"
                            data-reveal="fade-right">
                            <img alt="{{ $facilitiesItems[0]['label'] ?? 'Fasilitas' }}"
                                class="dhs-img-parallax w-full h-full object-cover" data-img-parallax="36"
                                src="{{ $facilitiesItems[0]['image'] ?? '' }}">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0F2440]/50 via-transparent to-transparent opacity-65 group-hover:opacity-85 transition-opacity duration-400 pointer-events-none"></div>
                            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none flex items-center justify-center">
                                <span class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-md border border-white/35 text-white flex items-center justify-center shadow-lg transform scale-90 group-hover:scale-100 transition-transform duration-300">
                                    <span class="material-icons text-xl">zoom_in</span>
                                </span>
                            </div>
                            <div class="absolute bottom-5 left-5 rounded-full bg-[#0F2440]/55 backdrop-blur-md border border-white/25 px-4 py-2 text-white text-[11px] font-semibold uppercase tracking-[0.14em] shadow-md inline-flex items-center gap-2"
                                data-id="{{ $facilitiesItems[0]['label'] ?? '' }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                <span>{{ $facilitiesItems[0]['label'] ?? '' }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="dhs-parallax-layer" data-parallax="16">
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:flex md:flex-col gap-4 sm:gap-6 h-auto md:h-[600px]" data-reveal="fade-left" data-delay="200">
                        @foreach(array_slice($facilitiesItems, 1, 2) as $fac)
                            <div class="relative rounded-2xl h-[220px] sm:h-[240px] md:h-1/2 group overflow-hidden cursor-pointer dhs-lightbox-trigger shadow-md"
                                data-lightbox-src="{{ $fac['image'] ?? '' }}"
                                data-lightbox-caption="{{ $fac['label'] ?? 'Fasilitas Kampus DHS' }}">
                                <img alt="{{ $fac['label'] ?? 'Fasilitas' }}"
                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                    src="{{ $fac['image'] ?? '' }}">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0F2440]/50 via-transparent to-transparent opacity-65 group-hover:opacity-85 transition-opacity duration-400 pointer-events-none"></div>
                                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none flex items-center justify-center">
                                    <span class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md border border-white/35 text-white flex items-center justify-center shadow-lg transform scale-90 group-hover:scale-100 transition-transform duration-300">
                                        <span class="material-icons text-lg">zoom_in</span>
                                    </span>
                                </div>
                                <div class="absolute bottom-5 left-5 rounded-full bg-[#0F2440]/55 backdrop-blur-md border border-white/25 px-4 py-2 text-white text-[11px] font-semibold uppercase tracking-[0.14em] shadow-md inline-flex items-center gap-2"
                                    data-id="{{ $fac['label'] ?? '' }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                    <span>{{ $fac['label'] ?? '' }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Message from Director Section — Architectural Sheet + Frosted Glass Frame -->
    <style>
        .director-typewriter-cursor {
            display: inline-block;
            width: 2.5px;
            height: 1.05em;
            background-color: #EF4444;
            margin-left: 3px;
            vertical-align: -0.1em;
            border-radius: 1px;
            animation: directorCursorBlink 0.75s infinite;
            transition: opacity 0.4s ease;
        }
        @keyframes directorCursorBlink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }
    </style>

    <div class="dhs-sheet-stage bg-white">
        <section id="director-quote-section" class="dhs-arch-sheet bg-dhs-darknavy py-16 sm:py-24 md:py-28 px-5 sm:px-8 md:px-14 lg:px-16" data-arch-sheet>
            <div class="dhs-scroll-seam dhs-scroll-seam-top" aria-hidden="true"><div class="dhs-scroll-seam-fill"></div></div>
            <div class="dhs-scroll-seam dhs-scroll-seam-bottom" aria-hidden="true"><div class="dhs-scroll-seam-fill"></div></div>
            <div class="dhs-scroll-seam-glow" aria-hidden="true"></div>
            <div class="home-ambient-a absolute -top-24 left-1/4 w-96 h-96 rounded-full bg-white/[0.045] blur-3xl pointer-events-none"></div>
            <div class="home-ambient-b absolute -bottom-24 right-1/4 w-96 h-96 rounded-full bg-primary/[0.09] blur-3xl pointer-events-none"></div>

            <div class="max-w-4xl mx-auto relative z-10" data-reveal="zoom-in">
                <!-- Frosted Glass Editorial Frame (Cleanly Aligned) -->
                <div class="dhs-glass-card relative rounded-3xl bg-white/[0.06] backdrop-blur-xl border border-white/15 px-6 sm:px-12 md:px-16 py-12 sm:py-16 text-center text-white shadow-[0_28px_64px_-20px_rgba(0,0,0,0.55)] overflow-hidden">
                    <!-- Pinned strictly at top edge (z-20 absolute) so it NEVER intersects the badge -->
                    <div class="absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-transparent via-white/35 to-transparent flex justify-center z-20 pointer-events-none">
                        <span class="w-24 h-full bg-primary"></span>
                    </div>

                    <!-- Clean Centered Eyebrow Pill -->
                    <div class="mb-8 flex justify-center">
                        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 border border-white/15">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                            <span class="text-[0.68rem] uppercase tracking-[0.18em] font-semibold text-white/95 leading-none">{{ $directorLabel }}</span>
                        </span>
                    </div>

                    <!-- Balanced Editorial Quote -->
                    <div class="relative max-w-3xl mx-auto mb-9 sm:mb-10 cursor-pointer" id="director-quote-container" title="Klik untuk menampilkan seluruh pesan">
                        {{-- Invisible ghost text to reserve height and guarantee ZERO layout shift (CLS) --}}
                        <h2 class="text-lg sm:text-xl md:text-[25px] font-serif leading-[1.75] invisible select-none pointer-events-none" aria-hidden="true">
                            “{{ $directorMessage }}”
                        </h2>

                        {{-- Animated typewriter text overlaid on top of the reserved area --}}
                        <h2 class="text-lg sm:text-xl md:text-[25px] font-serif leading-[1.75] absolute top-0 left-0 right-0 w-full text-center text-white/95">
                            <span id="director-typewriter-quote-open" class="text-red-400 font-serif select-none mr-0.5" style="opacity:0;transition:opacity 0.3s ease;">“</span><span id="director-typed-text" data-text="{{ e($directorMessage) }}">{{ $directorMessage }}</span><span id="director-typewriter-quote-close" class="text-red-400 font-serif select-none ml-0.5" style="opacity:0;transition:opacity 0.3s ease;">”</span><span id="director-typewriter-cursor" class="director-typewriter-cursor" aria-hidden="true" style="display:none;"></span>
                        </h2>
                    </div>

                    <div id="director-author-block" class="pt-6 border-t border-white/15 max-w-md mx-auto" style="opacity:0;transform:translateY(12px);transition:opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);">
                        <h4 class="font-sans font-bold text-sm tracking-[0.14em] uppercase mb-1.5 text-white">{{ $directorName }}</h4>
                        <p class="text-[11px] uppercase tracking-[0.16em] text-white/70 font-medium">{{ $directorTitle }}</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
    (function() {
        function initDirectorTypewriter() {
            const section = document.getElementById('director-quote-section');
            const typedEl = document.getElementById('director-typed-text');
            const cursorEl = document.getElementById('director-typewriter-cursor');
            const openQuote = document.getElementById('director-typewriter-quote-open');
            const closeQuote = document.getElementById('director-typewriter-quote-close');
            const authorBlock = document.getElementById('director-author-block');
            const container = document.getElementById('director-quote-container');

            if (!section || !typedEl) return;

            let fullText = (typedEl.getAttribute('data-text') || typedEl.textContent || '').trim();
            fullText = fullText.replace(/^[“"']+|[”"']+$/g, '').trim();

            const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (prefersReducedMotion) {
                typedEl.textContent = fullText;
                if (openQuote) openQuote.style.opacity = '1';
                if (closeQuote) closeQuote.style.opacity = '1';
                if (authorBlock) {
                    authorBlock.style.opacity = '1';
                    authorBlock.style.transform = 'translateY(0)';
                }
                return;
            }

            typedEl.textContent = '';
            let currentIndex = 0;
            let isTyping = false;
            let hasFinished = false;
            let typingTimeout = null;

            function finishImmediately() {
                if (hasFinished) return;
                if (typingTimeout) clearTimeout(typingTimeout);
                hasFinished = true;
                isTyping = false;
                typedEl.textContent = fullText;
                if (openQuote) openQuote.style.opacity = '1';
                if (closeQuote) closeQuote.style.opacity = '1';
                if (authorBlock) {
                    authorBlock.style.opacity = '1';
                    authorBlock.style.transform = 'translateY(0)';
                }
                if (cursorEl) {
                    setTimeout(() => {
                        cursorEl.style.opacity = '0';
                        setTimeout(() => { cursorEl.style.display = 'none'; }, 400);
                    }, 800);
                }
            }

            if (container) {
                container.addEventListener('click', finishImmediately);
            }

            function typeNextChar() {
                if (hasFinished) return;

                if (currentIndex < fullText.length) {
                    currentIndex++;
                    typedEl.textContent = fullText.substring(0, currentIndex);

                    if (currentIndex >= Math.floor(fullText.length * 0.82) && authorBlock) {
                        authorBlock.style.opacity = '1';
                        authorBlock.style.transform = 'translateY(0)';
                    }

                    const lastChar = fullText.charAt(currentIndex - 1);
                    let delay = 18;
                    if (lastChar === '.' || lastChar === '!' || lastChar === '?') {
                        delay = 140;
                    } else if (lastChar === ',' || lastChar === ';') {
                        delay = 80;
                    } else if (lastChar === ' ') {
                        delay = 24;
                    } else {
                        delay += Math.floor(Math.random() * 8) - 4;
                    }

                    typingTimeout = setTimeout(typeNextChar, Math.max(10, delay));
                } else {
                    hasFinished = true;
                    isTyping = false;
                    if (closeQuote) closeQuote.style.opacity = '1';
                    if (authorBlock) {
                        authorBlock.style.opacity = '1';
                        authorBlock.style.transform = 'translateY(0)';
                    }
                    if (cursorEl) {
                        setTimeout(() => {
                            cursorEl.style.opacity = '0';
                            setTimeout(() => { cursorEl.style.display = 'none'; }, 400);
                        }, 2000);
                    }
                }
            }

            function startTyping() {
                if (isTyping || hasFinished) return;
                isTyping = true;
                if (openQuote) openQuote.style.opacity = '1';
                if (cursorEl) cursorEl.style.display = 'inline-block';
                setTimeout(typeNextChar, 250);
            }

            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            startTyping();
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.25,
                    rootMargin: '0px 0px -50px 0px'
                });
                observer.observe(section);
            } else {
                startTyping();
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initDirectorTypewriter);
        } else {
            initDirectorTypewriter();
        }
    })();
    </script>

    <!-- Insights & Articles Section -->
    <section class="py-16 sm:py-24">
        <div class="px-4 sm:px-6 md:px-16 max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-center text-center md:items-end md:text-left mb-10 sm:mb-16" data-reveal="fade-up">
                <div>
                    <span class="label-text text-primary mb-3 sm:mb-4 inline-flex md:block items-center justify-center gap-2.5">
                        <span class="w-5 h-[1.5px] bg-primary rounded-full md:hidden" aria-hidden="true"></span>
                        <span data-id="{{ $newsLabel }}" data-en="INSIGHTS">{{ $newsLabel }}</span>
                        <span class="w-5 h-[1.5px] bg-primary rounded-full md:hidden" aria-hidden="true"></span>
                    </span>
                    <h2 class="text-3xl sm:text-5xl md:text-6xl font-serif leading-tight text-text-light">
                        <span data-id="{{ $newsSectionTitle }}"
                            data-en="News &amp; Articles.">{{ $newsSectionTitle }}</span>
                    </h2>
                </div>
                <a class="label-text inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-primary/10 border border-primary/20 md:bg-transparent md:rounded-none md:border-0 md:border-b md:border-primary md:px-0 md:py-0 md:pb-1 mt-4 md:mt-0 hover:bg-primary hover:text-white md:hover:bg-transparent md:hover:text-primary transition-all text-primary"
                    href="/berita">
                    <span data-id="LIHAT ARSIP" data-en="VIEW ARCHIVE">LIHAT ARSIP</span>
                    <span class="material-icons text-sm md:hidden" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Main Featured Article -->
                @php $mainArticle = $featuredNews->firstWhere('is_featured', 1) ?? $featuredNews->first(); @endphp
                @if($mainArticle)
                    <div class="dhs-parallax-layer" data-parallax="-12">
                        <div class="group cursor-pointer" data-reveal="fade-right">
                            <div class="overflow-hidden rounded-xl mb-6 sm:mb-8 h-[250px] sm:h-[350px] md:h-[400px]">
                                <img alt="{{ $mainArticle->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                    src="{{ $mainArticle->thumbnail_url ?? 'https://lh3.googleusercontent.com/aida-public/AB6AXuAO3TjdyecwwVtS9SP20fK3_4C9aPBiHhONLdja28RvyQ_WiSbCtw3yhXXWyIA-_0QjM3PyUVN4YdtPRrVPQKbZXYiLJcuFqUp0dShFMbOX2jWwnoDr2-hu_aUwmAMCP1at0lGcWERGUPEm1WhFlotXnftrEp4j1XKnawHtj_e-Q7d2w3zSUOtfQAFRpOIdTo4Ee8E6dy6fcOnjn_g5oKV5WL04cs1Ghu3nWQ9ErWT5FTk7UVtFtM8_ww' }}">
                            </div>
                            <div class="flex items-center space-x-3 mb-4">
                                <span class="label-text text-primary text-[0.6rem]"
                                    data-id="{{ strtoupper($mainArticle->category) }}"
                                    data-en="{{ strtoupper($mainArticle->category) }}">{{ strtoupper($mainArticle->category) }}</span>
                                <span class="w-1 h-1 rounded-full bg-muted-light/30"></span>
                                <span class="label-text text-muted-light text-[0.6rem]"
                                    data-id="{{ $mainArticle->created_at->format('d M Y') }}"
                                    data-en="{{ $mainArticle->created_at->format('M d, Y') }}">{{ $mainArticle->created_at->format('d M Y') }}</span>
                            </div>
                            <h3
                                class="text-3xl font-serif mb-4 leading-tight text-text-light group-hover:text-primary transition-colors">
                                <span data-id="{{ $mainArticle->title }}"
                                    data-en="{{ $mainArticle->title }}">{{ $mainArticle->title }}</span>
                            </h3>
                            <p class="text-muted-light mb-6 leading-relaxed text-sm">
                                <span data-id="{{ $mainArticle->excerpt ?? '' }}"
                                    data-en="{{ $mainArticle->excerpt ?? '' }}">{{ $mainArticle->excerpt ?? '' }}</span>
                            </p>
                            <a class="label-text text-xs border-b border-text-light/30 pb-1 hover:text-primary transition-colors"
                                href="/berita/{{ $mainArticle->slug }}">
                                <span data-id="BACA SELENGKAPNYA &rarr;" data-en="READ FULL ARTICLE &rarr;">BACA SELENGKAPNYA
                                    &rarr;</span>
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Small Articles List -->
                <div class="dhs-parallax-layer" data-parallax="14">
                    <div class="flex flex-col gap-8" data-reveal="fade-left" data-delay="200">
                        @foreach($featuredNews->take(3) as $article)
                            @if($article->id !== ($mainArticle->id ?? null))
                                <a href="/berita/{{ $article->slug }}"
                                    class="flex gap-4 sm:gap-6 group cursor-pointer border-b border-black/5 pb-6 sm:pb-8 no-underline items-start">
                                    <div class="w-24 h-24 sm:w-32 sm:h-32 flex-shrink-0 overflow-hidden rounded-lg">
                                        <img alt="{{ $article->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                            src="{{ $article->thumbnail_url ?? 'https://lh3.googleusercontent.com/aida-public/AB6AXuAOSLVSRHrQY7s9VWmSs04TV3EjPDPwXecszDnbnTZdlKMbo2Vd0WroDGcDAhcWm7TbrOYNO05puHkFoqlIClDRA0hdXnsz1waqZytA_z-Eec9UZOlRQxyNqwul_0HBclEU_z_dH9iOsQ8A3rsvPwYTtYkqJc1BIsATalvHW5OSyjLNtrmfnTQeXWR4RmgzYkva0lr7Rmd_HeZO2e4pWgzUtPYdBqc7wROamPgt_YrSYvQHNQ5cIqdIdQ' }}">
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <span class="label-text text-primary text-[0.6rem] mb-1.5 sm:mb-2 block"
                                            data-id="{{ strtoupper($article->category) }}"
                                            data-en="{{ strtoupper($article->category) }}">{{ strtoupper($article->category) }}</span>
                                        <h4
                                            class="text-lg sm:text-xl font-serif mb-2 leading-snug text-text-light group-hover:text-primary transition-colors">
                                            <span data-id="{{ $article->title }}"
                                                data-en="{{ $article->title }}">{{ $article->title }}</span>
                                        </h4>
                                        <span class="label-text text-muted-light text-[0.6rem]"
                                            data-id="{{ $article->created_at->format('d M Y') }}"
                                            data-en="{{ $article->created_at->format('M d, Y') }}">{{ $article->created_at->format('d M Y') }}</span>
                                    </div>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    @php
        $mitraIndustri = $partners->filter(fn($p) => $p->partner_group === 'mitra_industri')->values();
        $partnership = $partners->filter(fn($p) => $p->partner_group === 'partnership')->values();

        $renderCard = function ($item) {
            $name = e(is_array($item) ? ($item['name'] ?? '') : ($item->name ?? ''));
            $logo = is_array($item) ? ($item['logo_url'] ?? '') : ($item->logo_url ?? '');
            $type = is_array($item) ? ($item['partner_group'] ?? '') : ($item->partner_group ?? '');
            $typeLabel = $type === 'partnership' ? 'Mitra Internasional' : 'Mitra Industri';

            $out = '<div class="dhs-glass-card bg-white/[0.07] hover:bg-white/[0.13] backdrop-blur-md border border-white/15 hover:border-white/35 shadow-[0_14px_34px_-14px_rgba(0,0,0,0.45)] hover:-translate-y-1.5 transition-all duration-400 flex flex-col items-center justify-between w-56 h-40 p-3.5 cursor-pointer select-none shrink-0 rounded-2xl gap-2.5 group relative overflow-hidden">';

            // Subtle top specular white + red hover accent
            $out .= '<div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-primary to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-400"></div>';

            // Crisp frosted-white logo capsule inside glass card so dark/colored logos stay 100% readable
            $out .= '<div class="flex items-center justify-center w-full h-20 px-4 py-2.5 rounded-xl bg-white/95 shadow-xs flex-shrink-0 transition-transform duration-400 group-hover:scale-[1.03]">';
            if (!empty($logo)) {
                $out .= '<img src="' . e($logo) . '" alt="' . $name . '" class="max-w-full max-h-full object-contain transition-all duration-400" loading="lazy">';
            } else {
                $out .= '<div class="w-11 h-11 rounded-full bg-slate-100 flex items-center justify-center"><span class="material-icons text-slate-400 text-2xl">business</span></div>';
            }
            $out .= '</div>';

            // Text area below logo on dark glass
            $out .= '<div class="text-center w-full pt-0.5">';
            $out .= '<div class="font-sans text-[0.74rem] font-bold tracking-wide text-white line-clamp-1 leading-tight group-hover:text-red-300 transition-colors">' . $name . '</div>';
            $out .= '<span class="text-[0.6rem] text-white/65 uppercase tracking-wider block mt-0.5">' . $typeLabel . '</span>';
            $out .= '</div>';

            $out .= '</div>';
            return $out;
        };

        $marqueeItems = function ($items) use ($renderCard) {
            $out = '';
            for ($i = 0; $i < 3; $i++) {
                foreach ($items as $item) {
                    $out .= $renderCard($item);
                }
            }
            return $out;
        };
    @endphp

    <!-- Partnership & Mitra Section — Architectural Sheet + Scroll Motion -->
    @if($partners->count() > 0)
        <div class="dhs-sheet-stage bg-white">
            <section class="dhs-arch-sheet bg-dhs-darknavy py-14 md:py-20 text-white" data-arch-sheet>
                <div class="dhs-scroll-seam dhs-scroll-seam-top" aria-hidden="true"><div class="dhs-scroll-seam-fill"></div></div>
                <div class="dhs-scroll-seam dhs-scroll-seam-bottom" aria-hidden="true"><div class="dhs-scroll-seam-fill"></div></div>
                <div class="dhs-scroll-seam-glow" aria-hidden="true"></div>
                <div class="home-ambient-a absolute -top-24 right-1/4 w-96 h-96 rounded-full bg-white/[0.04] blur-3xl pointer-events-none"></div>
                <div class="max-w-[1280px] mx-auto px-4 sm:px-5 md:px-16 text-center mb-6 sm:mb-8 relative z-10">
                    <span class="text-[0.7rem] uppercase tracking-[0.15em] font-semibold text-red-400 mb-4 block">
                        <span data-id="{{ $partnerLabel }}" data-en="OUR PARTNERS">{{ $partnerLabel }}</span>
                    </span>
                    <h2 class="text-2xl sm:text-[40px] md:text-[48px] leading-[1.2] font-semibold font-serif text-white mb-4 sm:mb-6"
                        data-reveal="fade-up">
                        <span data-id="{{ $partnerTitle }}" data-en="Trusted by Leading Institutions">{{ $partnerTitle }}</span>
                    </h2>
                    <p class="text-sm sm:text-base text-white/75 max-w-3xl mx-auto leading-relaxed" data-reveal="fade-up" data-delay="100">
                        {{ strip_tags($partnerDesc) }}
                    </p>
                </div>
                <div class="space-y-6 select-none relative z-10" data-reveal="fade-up" data-delay="200">
                    {{-- Row 1: Mitra Industri — scroll left --}}
                    @if($mitraIndustri->count() > 0)
                        <div class="marquee-container relative flex overflow-hidden w-full">
                            <div class="marquee-track flex shrink-0 gap-8 py-4 animate-marquee-left" data-direction="left">
                                {!! $marqueeItems($mitraIndustri) !!}
                            </div>
                        </div>
                    @endif
                    {{-- Row 2: Partnership — scroll right --}}
                    @if($partnership->count() > 0)
                        <div class="marquee-container relative flex overflow-hidden w-full">
                            <div class="marquee-track flex shrink-0 gap-8 py-4 animate-marquee-right" data-direction="right">
                                {!! $marqueeItems($partnership) !!}
                            </div>
                        </div>
                    @endif
                </div>
            </section>
        </div>
    @endif

    <style>
        @keyframes marquee-left {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        @keyframes marquee-right {
            0% {
                transform: translateX(-50%);
            }

            100% {
                transform: translateX(0);
            }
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
        (function () {
            // Kecepatan pixel per detik yang diinginkan (sama untuk semua baris)
            var PX_PER_SECOND = 80;
            function initMarquee() {
                document.querySelectorAll('.marquee-track').forEach(function (track) {
                    // scrollWidth adalah total lebar semua item (sudah diduplikasi 2x di PHP)
                    // Kita perlu lebar SETENGAH-nya (1 set item)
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
            // Re-hitung saat resize (tablet/mobile ukuran berubah)
            var resizeTimer;
            window.addEventListener('resize', function () {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(initMarquee, 200);
            });
        })();
    </script>

    {{-- Testimonial Slider Section --}}
    @include('components.testimonial-slider', ['testimonials' => $testimonials])

    <!-- Contact Form Section -->
    {{-- Nomor WA dapat diubah dari Backoffice > Beranda > Kontak & Lokasi --}}
    <section id="contact-section" class="py-16 sm:py-24 bg-[#F8FAFC] border-t border-slate-200/80 px-4 sm:px-6 md:px-16">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-10 sm:gap-16 md:gap-24">
            <div class="text-dhs-darknavy" data-reveal="fade-right">
                <span class="label-text text-primary mb-4 block" data-id="KONTAK"
                    data-en="CONTACT">{{ $contactSectionLabel }}</span>
                <h2 class="text-3xl sm:text-5xl md:text-7xl font-serif mb-6 sm:mb-10 leading-tight text-dhs-darknavy">
                    <span data-id="Hubungi Kami." data-en="Contact Us.">{{ $contactSectionTitle }}</span>
                </h2>

                <div class="space-y-8">
                    <div>
                        <span class="label-text text-primary mb-2 block" data-id="KAMPUS DENPASAR"
                            data-en="DENPASAR CAMPUS">KAMPUS DENPASAR</span>
                        <p class="text-base font-semibold text-dhs-darknavy">{{ $contactDenpasarAddr }}</p>
                        <p class="text-sm text-muted-light mt-1">WA: {{ $contactDenpasarWa }}</p>
                        <p class="text-sm text-muted-light">Email: {{ $contactDenpasarEmail }}</p>
                    </div>
                    <div>
                        <span class="label-text text-primary mb-2 block" data-id="KAMPUS KLUNGKUNG"
                            data-en="KLUNGKUNG CAMPUS">KAMPUS KLUNGKUNG</span>
                        <p class="text-base font-semibold text-dhs-darknavy">{{ $contactKlungkungAddr }}</p>
                        <p class="text-sm text-muted-light mt-1">Telp: {{ $contactKlungkungPhone }} | WA:
                            {{ $contactKlungkungWa }}</p>
                    </div>
                    <div>
                        <span class="label-text text-muted-light mb-2 block" data-id="PENDAFTARAN ONLINE"
                            data-en="ONLINE REGISTRATION">PENDAFTARAN ONLINE</span>
                        <p class="text-sm font-medium">
                            <a href="/formulir-pendaftaran"
                                class="inline-flex items-center gap-1.5 text-primary hover:text-dhs-darknavy font-semibold underline underline-offset-4 transition-colors">
                                <span data-id="Formulir Pendaftaran Online" data-en="Online Registration Form">Formulir Pendaftaran Online</span>
                                <span class="material-icons text-base">arrow_forward</span>
                            </a>
                        </p>
                    </div>
                    {{-- Quick WA button --}}
                    <div class="pt-2">
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contactDenpasarWa) }}" target="_blank"
                            class="inline-flex items-center gap-3 px-6 py-3 text-white text-sm font-bold tracking-wider uppercase rounded-lg transition-all duration-200 shadow-md hover:shadow-lg hover:scale-105"
                            style="background:#25D366;">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                            </svg>
                            Chat WhatsApp Langsung
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form Card -->
            <script>window.__dhsContact = { cats: @json($programCategories ?? []), wa: "{{ preg_replace('/[^0-9]/', '', $contactDenpasarWa) }}" };</script>
            <div class="bg-white p-6 sm:p-10 shadow-lg border border-black/5 rounded-2xl" data-reveal="fade-left" data-delay="150"
                x-data="contactForm()" x-init="initFromWindow()">
                <h3 class="text-2xl font-serif mb-1 text-text-light">{{ $contactFormTitle }}</h3>
                <p class="text-sm text-muted-light mb-8">{{ $contactFormSubtitle }}</p>

                <form class="space-y-6" @submit.prevent="submitToWhatsApp()">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="contact-label">NAMA LENGKAP</label>
                            <input x-model="formData.nama" class="contact-field" placeholder="Nama lengkap Anda" type="text"
                                required>
                        </div>
                        <div>
                            <label class="contact-label">EMAIL</label>
                            <input x-model="formData.email" class="contact-field" placeholder="email@example.com"
                                type="email" required>
                        </div>
                    </div>

                    <div>
                        <label class="contact-label">KATEGORI DURASI</label>
                        <div class="contact-select-wrap">
                            <select x-model="formData.kategori" @change="updatePrograms()" class="contact-select" required>
                                <option value="">— Pilih Kategori Durasi —</option>
                                <template x-for="cat in programsData" :key="cat.category_key">
                                    <option :value="cat.category_key" x-text="cat.category_name || cat.label"></option>
                                </template>
                            </select>
                            <span class="contact-chevron"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9" />
                                </svg></span>
                        </div>
                    </div>

                    <div>
                        <label class="contact-label">PROGRAM YANG DIMINATI</label>
                        <div class="contact-select-wrap"
                            :class="!formData.kategori ? 'opacity-50 pointer-events-none' : ''">
                            <select x-model="formData.program" class="contact-select" :disabled="!formData.kategori"
                                required>
                                <option value="">— Pilih Program —</option>
                                <template x-for="prog in filteredPrograms" :key="prog.id">
                                    <option :value="prog.id"
                                        x-text="(prog.title || prog.program_name || prog) + (prog.duration ? ' (' + prog.duration + ')' : '')">
                                    </option>
                                </template>
                            </select>
                            <span class="contact-chevron"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9" />
                                </svg></span>
                        </div>
                    </div>

                    <div>
                        <label class="contact-label">PESAN / PERTANYAAN</label>
                        <textarea x-model="formData.pesan" class="contact-field resize-none"
                            placeholder="Tuliskan pertanyaan atau informasi yang ingin Anda ketahui..." rows="4"
                            required></textarea>
                    </div>

                    <button type="submit"
                        class="w-full py-4 text-white text-sm font-bold tracking-widest uppercase transition-all duration-200 rounded-xl flex items-center justify-center gap-3 hover:shadow-lg active:scale-[0.98] mt-2"
                        style="background:#25D366;">
                        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                        </svg>
                        <span>KIRIM VIA WHATSAPP</span>
                    </button>
                    <p class="text-center text-xs text-muted-light">Pesan akan langsung terkirim ke WhatsApp resmi Denpasar
                        Hotel School.</p>
                </form>
            </div>
        </div>
    </section>

    <style>
        .contact-label {
            display: block;
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(0, 0, 0, 0.45);
            margin-bottom: 8px;
            font-family: 'Inter', sans-serif;
        }

        .contact-field {
            width: 100%;
            background: transparent;
            border: none;
            border-bottom: 1.5px solid rgba(0, 0, 0, 0.15);
            outline: none;
            padding: 9px 0;
            color: #1A365D;
            font-size: 0.9rem;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.2s;
        }

        .contact-field::placeholder {
            color: rgba(0, 0, 0, 0.28);
        }

        .contact-field:focus {
            border-bottom-color: #1A365D;
        }

        .contact-select-wrap {
            position: relative;
            transition: opacity 0.2s;
        }

        .contact-select {
            width: 100%;
            background: transparent;
            border: none;
            border-bottom: 1.5px solid rgba(0, 0, 0, 0.15);
            outline: none;
            padding: 9px 28px 9px 0;
            color: #1A365D;
            font-size: 0.9rem;
            font-family: 'Inter', sans-serif;
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            transition: border-color 0.2s;
        }

        .contact-select:focus {
            border-bottom-color: #1A365D;
        }

        .contact-select option {
            background: #fff;
            color: #1A365D;
        }

        .contact-select:disabled {
            cursor: not-allowed;
            color: rgba(0, 0, 0, 0.3);
        }

        .contact-chevron {
            position: absolute;
            right: 4px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            color: rgba(0, 0, 0, 0.35);
            display: flex;
            align-items: center;
        }
    </style>

    <!-- Visit / Directions Section -->
    <section class="w-full">
        <iframe src="{{ $contactGoogleMapsEmbedUrl }}" width="100%" height="480" style="border:0; display:block;"
            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
            title="Denpasar Hotel School Location">
        </iframe>

        <!-- Location Info Bar — static block below the map, never overlaps footer -->
        <div
            class="bg-white border-t border-black/8 px-6 md:px-16 py-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-4">
                <span class="material-icons text-primary text-2xl flex-shrink-0">location_on</span>
                <div>
                    <p class="text-xs font-bold tracking-widest uppercase text-text-light mb-0.5">Denpasar Hotel School</p>
                    <p class="text-[0.7rem] text-muted-light">{{ $contactDenpasarAddr }}</p>
                </div>
            </div>
            <a href="{{ $contactGoogleMapsUrl }}" target="_blank" rel="noopener"
                class="flex-shrink-0 flex items-center gap-1.5 px-6 py-2.5 bg-primary text-white text-[0.65rem] font-bold tracking-widest uppercase hover:bg-red-700 transition-all duration-200 hover:shadow-md rounded-sm">
                <span class="material-icons text-sm">directions</span>
                <span data-id="PETUNJUK ARAH" data-en="GET DIRECTIONS">PETUNJUK ARAH</span>
            </a>
        </div>
    </section>

@endsection