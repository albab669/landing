<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Pusat Pengajian Al-Quran Al-Hidayah — Kelas Iqra', Tajwid, Talaqqi Bersanad & Tahfiz untuk Kanak-Kanak, Remaja dan Dewasa secara Bersemuka & Online.">
    <title>@yield('title', 'Pusat Pengajian Al-Quran Al-Hidayah | Bimbingan Al-Quran Bersanad')</title>

    {{-- Google Fonts: Montserrat & Amiri (Arabic) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3 CSS & Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    @livewireStyles

    <style>
        :root {
            --quran-emerald: #0d4a3e;
            --quran-emerald-dark: #08332a;
            --quran-emerald-light: #e8f3f0;
            --quran-gold: #c89b3c;
            --quran-gold-light: #f8f1df;
            --quran-ivory: #faf8f3;
            --quran-ink: #1e293b;
            --quran-muted: #374151;
            --bs-secondary-color: #374151;
            --bs-secondary-rgb: 55, 65, 81;
            --bs-body-color: #1e293b;
            --bs-border-radius: 0.2rem;
            --bs-border-radius-sm: 0.15rem;
            --bs-border-radius-lg: 0.25rem;
            --bs-border-radius-xl: 0.25rem;
            --bs-border-radius-xxl: 0.25rem;
            --bs-border-radius-pill: 0.2rem;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Montserrat', system-ui, -apple-system, sans-serif;
            color: var(--quran-ink);
            background-color: var(--quran-ivory);
            overflow-x: hidden;
        }

        .font-arabic {
            font-family: 'Amiri', serif;
            line-height: 1.9;
        }

        .text-emerald {
            color: var(--quran-emerald) !important;
        }

        .text-gold {
            color: var(--quran-gold) !important;
        }

        .text-secondary,
        .text-muted {
            color: #374151 !important;
        }

        .text-white-50 {
            color: rgba(255, 255, 255, 0.82) !important;
        }

        .bg-emerald {
            background-color: var(--quran-emerald) !important;
        }

        .bg-emerald-dark {
            background-color: var(--quran-emerald-dark) !important;
        }

        .bg-emerald-soft {
            background-color: var(--quran-emerald-light) !important;
        }

        .bg-gold-soft {
            background-color: var(--quran-gold-light) !important;
        }

        .bg-ivory {
            background-color: var(--quran-ivory) !important;
        }

        .btn-emerald {
            background-color: var(--quran-emerald);
            border-color: var(--quran-emerald);
            color: #ffffff;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-emerald:hover,
        .btn-emerald:focus {
            background-color: var(--quran-emerald-dark);
            border-color: var(--quran-emerald-dark);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(13, 74, 62, 0.22);
        }

        .btn-gold {
            background-color: var(--quran-gold);
            border-color: var(--quran-gold);
            color: #0f2922;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .btn-gold:hover,
        .btn-gold:focus {
            background-color: #b5892f;
            border-color: #b5892f;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(200, 155, 60, 0.28);
        }

        .btn-outline-emerald {
            border-color: var(--quran-emerald);
            color: var(--quran-emerald);
            font-weight: 600;
        }

        .btn-outline-emerald:hover,
        .btn-outline-emerald.active {
            background-color: var(--quran-emerald);
            border-color: var(--quran-emerald);
            color: #ffffff;
        }

        /* Navbar */
        .navbar-glass {
            background-color: rgba(250, 248, 243, 0.94);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(13, 74, 62, 0.08);
            transition: padding 0.25s ease, background-color 0.25s ease, box-shadow 0.25s ease;
        }

        .navbar-glass .brand-icon {
            width: 40px;
            height: 40px;
            transition: width 0.25s ease, height 0.25s ease, font-size 0.25s ease;
        }

        .navbar-glass.navbar-scrolled {
            padding-top: 0.4rem !important;
            padding-bottom: 0.4rem !important;
            background-color: rgba(250, 248, 243, 0.98);
            box-shadow: 0 6px 20px rgba(13, 74, 62, 0.09);
        }

        .navbar-glass.navbar-scrolled .brand-icon {
            width: 32px;
            height: 32px;
        }

        .navbar-glass.navbar-scrolled .brand-subtitle {
            display: none !important;
        }

        .navbar-glass.navbar-scrolled .nav-link {
            padding-top: 0.35rem;
            padding-bottom: 0.35rem;
            font-size: 0.92rem;
        }

        .navbar-glass.navbar-scrolled .btn-nav-cta {
            padding: 0.32rem 0.9rem !important;
            font-size: 0.875rem;
        }

        /* Admin Sticky Header Shrink on Scroll */
        .admin-sticky-header .navbar {
            transition: padding 0.25s ease;
        }

        .admin-sticky-header .admin-brand-icon {
            width: 34px;
            height: 34px;
            transition: width 0.25s ease, height 0.25s ease;
        }

        .admin-sticky-header .admin-nav-strip {
            transition: padding 0.25s ease;
        }

        .admin-sticky-header .admin-nav-strip .nav-link {
            transition: padding 0.25s ease, font-size 0.25s ease;
        }

        .admin-sticky-header.admin-header-scrolled {
            box-shadow: 0 6px 20px rgba(8, 51, 42, 0.16) !important;
        }

        .admin-sticky-header.admin-header-scrolled .navbar {
            padding-top: 0.3rem !important;
            padding-bottom: 0.3rem !important;
        }

        .admin-sticky-header.admin-header-scrolled .admin-brand-icon {
            width: 28px;
            height: 28px;
        }

        .admin-sticky-header.admin-header-scrolled .admin-brand-sub {
            display: none !important;
        }

        .admin-sticky-header.admin-header-scrolled .admin-nav-strip {
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }

        .admin-sticky-header.admin-header-scrolled .admin-nav-strip .nav-link {
            padding-top: 0.35rem;
            padding-bottom: 0.35rem;
            font-size: 0.82rem;
        }

        .navbar-glass .nav-link {
            color: var(--quran-ink);
            font-weight: 500;
            padding: 0.5rem 0.9rem;
            position: relative;
            transition: color 0.2s ease;
        }

        .navbar-glass .nav-link::after {
            content: "";
            position: absolute;
            left: 0.9rem;
            right: 0.9rem;
            bottom: 0.2rem;
            height: 2px;
            background-color: var(--quran-gold);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.25s ease;
        }

        .navbar-glass .nav-link:hover {
            color: var(--quran-emerald);
        }

        .navbar-glass .nav-link:hover::after {
            transform: scaleX(1);
        }

        /* Hero section with distinct local Batik Parang & Awan Larat pattern */
        .hero-section {
            background: linear-gradient(135deg, #072c24 0%, #0d4a3e 55%, #126151 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: 0.17;
            background-image: url("{{ asset('images/batik-hero.svg') }}");
            background-repeat: repeat;
            background-size: 200px 200px;
            animation: batikDrift 45s linear infinite;
            pointer-events: none;
        }

        .batik-emerald-section {
            background: linear-gradient(135deg, #08332a 0%, #0d4a3e 60%, #105849 100%);
            position: relative;
            overflow: hidden;
        }

        .batik-emerald-section::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: 0.14;
            background-image: url("{{ asset('images/batik-emerald.svg') }}");
            background-repeat: repeat;
            background-size: 160px 160px;
            pointer-events: none;
        }

        .batik-emerald-section > .container {
            position: relative;
            z-index: 1;
        }

        .batik-light-section {
            position: relative;
            background-color: var(--quran-ivory);
        }

        .batik-light-section::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: 0.11;
            background-image: url("{{ asset('images/batik-cream.svg') }}");
            background-repeat: repeat;
            background-size: 160px 160px;
            pointer-events: none;
        }

        .batik-light-section > .container {
            position: relative;
            z-index: 1;
        }

        .admin-hero-compact {
            background: linear-gradient(135deg, #06261f 0%, #0b4136 60%, #105749 100%);
            position: relative;
            overflow: hidden;
        }

        .admin-hero-compact::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: 0.18;
            background-image: url("{{ asset('images/batik-admin.svg') }}");
            background-repeat: repeat;
            background-size: 120px 120px;
            pointer-events: none;
        }

        .admin-hero-pendaftaran {
            background: linear-gradient(135deg, #0f3320 0%, #174a2f 60%, #1f633f 100%);
        }

        .admin-hero-pendaftaran::before {
            background-image: url("{{ asset('images/batik-emerald.svg') }}");
            background-size: 140px 140px;
        }

        .admin-hero-program {
            background: linear-gradient(135deg, #101d3b 0%, #192d59 60%, #223d75 100%);
        }

        .admin-hero-program::before {
            background-image: url("{{ asset('images/batik-mod-program.svg') }}");
            background-size: 120px 120px;
        }

        .admin-hero-jadual {
            background: linear-gradient(135deg, #09313d 0%, #0f4657 60%, #155c72 100%);
        }

        .admin-hero-jadual::before {
            background-image: url("{{ asset('images/batik-mod-jadual.svg') }}");
            background-size: 140px 80px;
        }

        .admin-hero-pengajar {
            background: linear-gradient(135deg, #3b1020 0%, #54172d 60%, #6d1f3c 100%);
        }

        .admin-hero-pengajar::before {
            background-image: url("{{ asset('images/batik-mod-pengajar.svg') }}");
            background-size: 130px 130px;
        }

        .admin-hero-testimoni {
            background: linear-gradient(135deg, #3b2510 0%, #543517 60%, #6e4720 100%);
        }

        .admin-hero-testimoni::before {
            background-image: url("{{ asset('images/batik-mod-testimoni.svg') }}");
            background-size: 100px 100px;
        }

        .admin-hero-faq {
            background: linear-gradient(135deg, #26143b 0%, #381e57 60%, #4b2873 100%);
        }

        .admin-hero-faq::before {
            background-image: url("{{ asset('images/batik-mod-faq.svg') }}");
            background-size: 120px 120px;
        }

        .admin-hero-tetapan {
            background: linear-gradient(135deg, #1b2430 0%, #273445 60%, #34455c 100%);
        }

        .admin-hero-tetapan::before {
            background-image: url("{{ asset('images/batik-mod-tetapan.svg') }}");
            background-size: 110px 110px;
        }

        .batik-ribbon {
            height: 22px;
            width: 100%;
            background-image: url("{{ asset('images/batik-border.svg') }}");
            background-repeat: repeat-x;
            background-size: auto 22px;
            background-position: center;
        }

        .hero-card {
            background: rgba(255, 255, 255, 0.09);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .section-padding {
            padding: 5.5rem 0;
        }

        .section-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.4rem 0.9rem;
            border-radius: 0.2rem;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            background-color: var(--quran-emerald-light);
            color: var(--quran-emerald);
        }

        .feature-card,
        .program-card,
        .teacher-card,
        .testimonial-card {
            border: 1px solid rgba(13, 74, 62, 0.08);
            border-radius: 0.25rem;
            background-color: #ffffff;
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        }

        .feature-card:hover,
        .program-card:hover,
        .teacher-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 36px rgba(13, 74, 62, 0.09);
            border-color: rgba(200, 155, 60, 0.45);
        }

        .icon-box {
            width: 54px;
            height: 54px;
            border-radius: 0.25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.45rem;
            transition: transform 0.25s ease;
        }

        .feature-card:hover .icon-box,
        .program-card:hover .icon-box {
            transform: scale(1.08);
        }

        /* Animations */
        @keyframes batikDrift {
            from {
                background-position: 0 0;
            }
            to {
                background-position: 200px 200px;
            }
        }

        @keyframes fadeUpIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes waPulse {
            0% {
                box-shadow: 0 0 0 0 rgba(25, 135, 84, 0.55);
            }
            70% {
                box-shadow: 0 0 0 12px rgba(25, 135, 84, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(25, 135, 84, 0);
            }
        }

        .anim-hero {
            opacity: 0;
            animation: fadeUpIn 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .anim-delay-1 { animation-delay: 0.08s; }
        .anim-delay-2 { animation-delay: 0.16s; }
        .anim-delay-3 { animation-delay: 0.24s; }
        .anim-delay-4 { animation-delay: 0.34s; }

        [data-reveal] {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1), transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }

        [data-reveal].is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        [data-reveal-delay="1"] { transition-delay: 0.06s; }
        [data-reveal-delay="2"] { transition-delay: 0.13s; }
        [data-reveal-delay="3"] { transition-delay: 0.20s; }
        [data-reveal-delay="4"] { transition-delay: 0.27s; }

        .btn-wa-float {
            animation: waPulse 2.6s infinite;
            transition: transform 0.2s ease;
        }

        .btn-wa-float:hover {
            transform: translateY(-2px);
        }

        @media (prefers-reduced-motion: reduce) {
            .hero-section::before,
            .anim-hero,
            .btn-wa-float {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }

            [data-reveal] {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }

        .avatar-circle {
            width: 72px;
            height: 72px;
            border-radius: 0.25rem;
            background: linear-gradient(135deg, var(--quran-emerald), #1a7a66);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            font-weight: 700;
            border: 2px solid var(--quran-gold-light);
        }

        .accordion-button:not(.collapsed) {
            background-color: var(--quran-emerald-light);
            color: var(--quran-emerald);
            box-shadow: none;
        }

        .accordion-button:focus {
            box-shadow: 0 0 0 0.2rem rgba(13, 74, 62, 0.15);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--quran-emerald);
            box-shadow: 0 0 0 0.2rem rgba(13, 74, 62, 0.15);
        }
    </style>
</head>
<body>
    @yield('content')

    {{-- Bootstrap 5.3 JS Bundle --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    @livewireScripts

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('program-selected', () => {
                const target = document.getElementById('pendaftaran');
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        document.addEventListener('DOMContentLoaded', () => {
            const navbar = document.getElementById('siteNavbar');
            if (navbar) {
                const onScroll = () => {
                    navbar.classList.toggle('navbar-scrolled', window.scrollY > 40);
                };
                onScroll();
                window.addEventListener('scroll', onScroll, { passive: true });
            }

            const adminHeader = document.getElementById('adminStickyHeader');
            if (adminHeader) {
                const onAdminScroll = () => {
                    adminHeader.classList.toggle('admin-header-scrolled', window.scrollY > 40);
                };
                onAdminScroll();
                window.addEventListener('scroll', onAdminScroll, { passive: true });
            }

            const revealEls = document.querySelectorAll('[data-reveal]');

            if (!('IntersectionObserver' in window) || revealEls.length === 0) {
                revealEls.forEach((el) => el.classList.add('is-visible'));
                return;
            }

            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

            revealEls.forEach((el) => observer.observe(el));
        });
    </script>
</body>
</html>
