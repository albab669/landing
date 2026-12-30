@extends('layouts.app')

@section('title', trim($__env->yieldContent('admin_title', 'Panel Admin')).' | Al-Hidayah')

@section('content')
    @php
        $adminNavItems = [
            ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'ikon' => 'bi-speedometer2', 'label' => 'Dashboard'],
            ['route' => 'admin.pendaftarans.index', 'match' => 'admin.pendaftarans.*', 'ikon' => 'bi-people', 'label' => 'Pendaftaran'],
            ['route' => 'admin.programs.index', 'match' => 'admin.programs.*', 'ikon' => 'bi-book', 'label' => 'Program'],
            ['route' => 'admin.jaduals.index', 'match' => 'admin.jaduals.*', 'ikon' => 'bi-calendar3', 'label' => 'Jadual Kelas'],
            ['route' => 'admin.pengajars.index', 'match' => 'admin.pengajars.*', 'ikon' => 'bi-mortarboard', 'label' => 'Asatizah'],
            ['route' => 'admin.testimonis.index', 'match' => 'admin.testimonis.*', 'ikon' => 'bi-chat-heart', 'label' => 'Testimoni'],
            ['route' => 'admin.faqs.index', 'match' => 'admin.faqs.*', 'ikon' => 'bi-question-circle', 'label' => 'FAQ'],
            ['route' => 'admin.tetapan.edit', 'match' => 'admin.tetapan.*', 'ikon' => 'bi-gear', 'label' => 'Tetapan Laman'],
        ];

        $heroThemeClass = match (true) {
            request()->routeIs('admin.pendaftarans.*') => 'admin-hero-pendaftaran',
            request()->routeIs('admin.programs.*') => 'admin-hero-program',
            request()->routeIs('admin.jaduals.*') => 'admin-hero-jadual',
            request()->routeIs('admin.pengajars.*') => 'admin-hero-pengajar',
            request()->routeIs('admin.testimonis.*') => 'admin-hero-testimoni',
            request()->routeIs('admin.faqs.*') => 'admin-hero-faq',
            request()->routeIs('admin.tetapan.*') => 'admin-hero-tetapan',
            default => '',
        };
    @endphp

    {{-- Sticky Admin Header (Topbar + Desktop Module Menus) --}}
    <div id="adminStickyHeader" class="sticky-top shadow-sm admin-sticky-header" style="z-index: 1020;">
        {{-- Admin Topbar --}}
        <nav class="navbar bg-emerald-dark navbar-dark py-2 py-md-3">
        <div class="container">
            <div class="d-flex align-items-center gap-2">
                <button
                    class="btn btn-sm btn-outline-light rounded-1 d-lg-none px-2 py-1"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#adminMobileMenu"
                    aria-controls="adminMobileMenu"
                    aria-label="Buka menu admin"
                >
                    <i class="bi bi-list fs-5"></i>
                </button>

                <a class="navbar-brand d-flex align-items-center gap-2 fw-bold m-0" href="{{ route('admin.dashboard') }}">
                    <span class="admin-brand-icon d-inline-flex align-items-center justify-content-center rounded-1 bg-gold-soft text-emerald">
                        <i class="bi bi-book-half"></i>
                    </span>
                    <span class="lh-sm">
                        <span class="d-block fs-6">Al-Hidayah</span>
                        <small class="admin-brand-sub d-block text-white-50 fw-normal" style="font-size: 0.68rem;">Panel Pentadbir</small>
                    </span>
                </a>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-light rounded-1">
                    <i class="bi bi-box-arrow-up-right"></i>
                    <span class="d-none d-sm-inline ms-1">Laman Utama</span>
                </a>

                <span class="small text-white-50 d-none d-lg-inline ms-1">
                    <i class="bi bi-person-circle me-1 text-gold"></i>{{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('admin.logout') }}" class="m-0 d-none d-sm-block">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-gold rounded-1">
                        <i class="bi bi-box-arrow-right me-1"></i> Log Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

        {{-- Desktop Module Navigation Strip --}}
        <div class="admin-nav-strip bg-white border-bottom d-none d-lg-block py-1">
            <div class="container">
                <ul class="nav nav-underline flex-nowrap overflow-x-auto gap-2 small fw-semibold">
                    @foreach ($adminNavItems as $nav)
                        <li class="nav-item">
                            <a class="nav-link px-2 text-nowrap {{ request()->routeIs($nav['match']) ? 'active text-emerald' : 'text-secondary' }}" href="{{ route($nav['route']) }}">
                                <i class="bi {{ $nav['ikon'] }} me-1"></i>{{ $nav['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    {{-- Mobile Offcanvas Navigation Drawer --}}
    <div class="offcanvas offcanvas-start bg-emerald-dark text-white" tabindex="-1" id="adminMobileMenu" aria-labelledby="adminMobileMenuLabel" style="max-width: 290px;">
        <div class="offcanvas-header border-bottom border-white border-opacity-10">
            <div class="d-flex align-items-center gap-2" id="adminMobileMenuLabel">
                <span class="d-inline-flex align-items-center justify-content-center rounded-1 bg-gold-soft text-emerald" style="width: 32px; height: 32px;">
                    <i class="bi bi-book-half"></i>
                </span>
                <div class="lh-sm">
                    <div class="fw-bold small">Al-Hidayah Admin</div>
                    <div class="text-white-50" style="font-size: 0.72rem;">{{ auth()->user()->email }}</div>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between p-3">
            <ul class="nav flex-column gap-1">
                @foreach ($adminNavItems as $nav)
                    <li class="nav-item">
                        <a
                            href="{{ route($nav['route']) }}"
                            class="nav-link rounded-1 px-3 py-2 small fw-semibold {{ request()->routeIs($nav['match']) ? 'bg-gold-soft text-emerald' : 'text-white-50' }}"
                        >
                            <i class="bi {{ $nav['ikon'] }} me-2"></i>{{ $nav['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="pt-3 border-top border-white border-opacity-10 d-flex flex-column gap-2">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-light rounded-1 w-100">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Laman Utama
                </a>
                <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-gold rounded-1 w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Log Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Compact Module Hero Section (Unique Color & Batik per Module) --}}
    <header class="admin-hero-compact {{ $heroThemeClass }} text-white py-3">
        <div class="container position-relative">
            <div class="row align-items-center g-2">
                <div class="col-lg-8">
                    @hasSection('admin_badge')
                        <div class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-1 mb-1 fw-semibold" style="font-size: 0.72rem; background: rgba(200, 155, 60, 0.2); border: 1px solid rgba(200, 155, 60, 0.4);">
                            @yield('admin_badge')
                        </div>
                    @endif

                    <h1 class="h4 fw-bold mb-1">@yield('admin_heading', 'Panel Pentadbir')</h1>
                    <p class="text-white-50 mb-0" style="font-size: 0.82rem; max-width: 640px;">@yield('admin_subheading')</p>
                </div>

                <div class="col-lg-4 text-lg-end mt-2 mt-lg-0">
                    @yield('admin_hero_right')
                </div>
            </div>
        </div>
    </header>

    <div class="batik-ribbon" aria-hidden="true"></div>

    <main class="py-4 batik-light-section min-vh-100 pb-5 mb-5 mb-lg-0">
        <div class="container">
            @if (session('berjaya'))
                <div class="alert alert-success alert-dismissible fade show rounded-1 small py-2 mb-4" role="alert">
                    <i class="bi bi-check-circle me-1"></i> {{ session('berjaya') }}
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger rounded-1 small py-2 mb-4" role="alert">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle me-1"></i> Sila semak maklumat berikut:</div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('admin_content')
        </div>
    </main>

    {{-- Sticky Bottom Quick Nav for Mobile (< lg) --}}
    <nav class="d-lg-none fixed-bottom bg-white border-top shadow-sm py-1" aria-label="Navigasi mudah alih admin">
        <div class="container">
            <div class="row g-0 text-center">
                <div class="col-3">
                    <a href="{{ route('admin.dashboard') }}" class="d-block py-1 text-decoration-none {{ request()->routeIs('admin.dashboard') ? 'text-emerald fw-bold' : 'text-secondary' }}">
                        <i class="bi bi-speedometer2 d-block fs-6"></i>
                        <span style="font-size: 0.68rem;">Dashboard</span>
                    </a>
                </div>
                <div class="col-3">
                    <a href="{{ route('admin.pendaftarans.index') }}" class="d-block py-1 text-decoration-none {{ request()->routeIs('admin.pendaftarans.*') ? 'text-emerald fw-bold' : 'text-secondary' }}">
                        <i class="bi bi-people d-block fs-6"></i>
                        <span style="font-size: 0.68rem;">Daftar</span>
                    </a>
                </div>
                <div class="col-3">
                    <a href="{{ route('admin.programs.index') }}" class="d-block py-1 text-decoration-none {{ request()->routeIs('admin.programs.*') ? 'text-emerald fw-bold' : 'text-secondary' }}">
                        <i class="bi bi-book d-block fs-6"></i>
                        <span style="font-size: 0.68rem;">Program</span>
                    </a>
                </div>
                <div class="col-3">
                    <button
                        type="button"
                        class="btn btn-link w-100 py-1 text-decoration-none text-secondary border-0 p-0"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#adminMobileMenu"
                    >
                        <i class="bi bi-grid d-block fs-6"></i>
                        <span style="font-size: 0.68rem;">Modul</span>
                    </button>
                </div>
            </div>
        </div>
    </nav>
@endsection
