@extends('layouts.app')

@section('content')
    {{-- Navbar --}}
    <nav id="siteNavbar" class="navbar navbar-expand-lg navbar-glass sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-emerald" href="#utama">
                <span class="brand-icon d-inline-flex align-items-center justify-content-center rounded-1 bg-emerald text-white">
                    <i class="bi bi-book-half fs-5"></i>
                </span>
                <span class="lh-sm">
                    <span class="d-block fs-6 fw-bold">{{ $tetapan['nama_ringkas'] }}</span>
                    <small class="brand-subtitle d-block text-muted fw-medium" style="font-size: 0.72rem;">Pusat Pengajian Al-Quran</small>
                </span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="#utama">Utama</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kelebihan">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="#program">Program</a></li>
                    <li class="nav-item"><a class="nav-link" href="#jadual">Jadual Kelas</a></li>
                    <li class="nav-item"><a class="nav-link" href="#pengajar">Asatizah</a></li>
                    <li class="nav-item"><a class="nav-link" href="#soalan-lazim">FAQ</a></li>
                </ul>
                <div class="d-flex gap-2">
                    <a href="#pendaftaran" class="btn btn-emerald btn-nav-cta rounded-1 px-4">
                        <i class="bi bi-pencil-square me-1"></i> Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <header id="utama" class="hero-section text-white py-5">
        <div class="container py-lg-5 position-relative">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-1 mb-4 anim-hero" style="background: rgba(200, 155, 60, 0.18); border: 1px solid rgba(200, 155, 60, 0.35);">
                        <i class="bi bi-stars text-gold"></i>
                        <span class="small fw-semibold text-white">{{ $tetapan['pengumuman_hero'] }}</span>
                    </div>

                    <p class="font-arabic fs-3 text-gold mb-2 anim-hero anim-delay-1" dir="rtl" lang="ar">
                        خَيْرُكُمْ مَنْ تَعَلَّمَ الْقُرْآنَ وَعَلَّمَهُ
                    </p>
                    <p class="small text-white-50 fst-italic mb-4 anim-hero anim-delay-1">
                        "Sebaik-baik kamu adalah orang yang mempelajari Al-Quran dan mengajarkannya." — HR. Al-Bukhari
                    </p>

                    <h1 class="display-5 fw-extrabold lh-sm mb-3 anim-hero anim-delay-2">
                        {{ $tetapan['tajuk_hero'] }}
                    </h1>

                    <p class="lead text-white-50 mb-4 pe-lg-4 anim-hero anim-delay-2" style="font-size: 1.08rem;">
                        {{ $tetapan['subtajuk_hero'] }}
                    </p>

                    <div class="d-flex flex-wrap gap-3 mb-4 anim-hero anim-delay-3">
                        <a href="#pendaftaran" class="btn btn-gold btn-lg rounded-1 px-4">
                            <i class="bi bi-calendar-check me-2"></i>Daftar Penilaian Percuma
                        </a>
                        <a href="#program" class="btn btn-outline-light btn-lg rounded-1 px-4">
                            <i class="bi bi-grid me-2"></i>Lihat Program Kami
                        </a>
                    </div>

                    <div class="d-flex flex-wrap gap-4 pt-2 text-white-50 small">
                        <span class="d-inline-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-gold"></i> Guru Bertauliah & Bersanad
                        </span>
                        <span class="d-inline-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-gold"></i> Kumpulan Kecil (Max 6 Pelajar)
                        </span>
                        <span class="d-inline-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-gold"></i> Bersemuka & Online
                        </span>
                    </div>
                </div>

                <div class="col-lg-5 anim-hero anim-delay-4">
                    <div class="hero-card rounded-1 p-4 p-md-5 shadow-lg">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div>
                                <span class="badge bg-gold-soft text-emerald rounded-1 px-3 py-2 fw-bold">
                                    <i class="bi bi-patch-check-fill me-1"></i> Pusat Bertauliah
                                </span>
                            </div>
                            <span class="font-arabic fs-4 text-gold" dir="rtl" lang="ar">بسم الله الرحمن الرحيم</span>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <div class="p-3 rounded-1" style="background: rgba(255, 255, 255, 0.08);">
                                    <div class="fs-2 fw-bold text-gold">{{ $tetapan['stat_pelajar'] }}</div>
                                    <div class="small text-white-50">Pelajar Aktif</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded-1" style="background: rgba(255, 255, 255, 0.08);">
                                    <div class="fs-2 fw-bold text-gold">{{ $tetapan['stat_asatizah'] }}</div>
                                    <div class="small text-white-50">Asatizah Bertauliah</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded-1" style="background: rgba(255, 255, 255, 0.08);">
                                    <div class="fs-2 fw-bold text-gold">{{ $tetapan['stat_kepuasan'] }}</div>
                                    <div class="small text-white-50">Kepuasan Ibu Bapa</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded-1" style="background: rgba(255, 255, 255, 0.08);">
                                    <div class="fs-2 fw-bold text-gold">{{ $jumlahProgram }}</div>
                                    <div class="small text-white-50">Modul Berstruktur</div>
                                </div>
                            </div>
                        </div>

                        <div class="p-3 rounded-1 d-flex align-items-start gap-3" style="background: rgba(200, 155, 60, 0.16); border: 1px solid rgba(200, 155, 60, 0.3);">
                            <i class="bi bi-gift-fill text-gold fs-4"></i>
                            <div class="small">
                                <div class="fw-bold text-white">Sesi Penilaian Bacaan Percuma!</div>
                                <div class="text-white-50">Kenal pasti tahap bacaan anak atau diri anda bersama guru kami sebelum memilih kelas.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- Batik Pucuk Rebung Ribbon --}}
    <div class="batik-ribbon" aria-hidden="true"></div>

    {{-- Kelebihan Kami --}}
    <section id="kelebihan" class="section-padding batik-light-section">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-reveal>
                <span class="section-badge mb-3">
                    <i class="bi bi-gem"></i> Kenapa Pilih Al-Hidayah
                </span>
                <h2 class="fw-bold display-6 mb-3">Pendekatan Pengajaran Yang Mesra, Teliti & Berkesan</h2>
                <p class="text-secondary mb-0">
                    Kami menggabungkan tradisi talaqqi bersanad dengan pengurusan kelas moden supaya setiap pelajar maju dengan yakin dan istiqamah.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3" data-reveal data-reveal-delay="1">
                    <div class="feature-card p-4 h-100">
                        <div class="icon-box bg-emerald-soft text-emerald mb-3">
                            <i class="bi bi-patch-check"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">Asatizah Bersanad</h3>
                        <p class="text-secondary small mb-0">
                            Dibimbing oleh graduan Al-Azhar, Darul Quran dan universiti tempatan yang memiliki tauliah mengajar serta sanad bacaan.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-reveal data-reveal-delay="2">
                    <div class="feature-card p-4 h-100">
                        <div class="icon-box bg-gold-soft text-gold mb-3">
                            <i class="bi bi-people"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">Kumpulan Kecil</h3>
                        <p class="text-secondary small mb-0">
                            Maksimum 6 pelajar setiap sesi memastikan guru dapat memberi tumpuan penuh kepada makhraj dan tajwid setiap individu.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-reveal data-reveal-delay="3">
                    <div class="feature-card p-4 h-100">
                        <div class="icon-box bg-emerald-soft text-emerald mb-3">
                            <i class="bi bi-laptop"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">Bersemuka & Online</h3>
                        <p class="text-secondary small mb-0">
                            Pilih suasana pembelajaran kondusif di pusat pengajian kami atau sertai kelas interaktif secara langsung dari rumah anda.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-reveal data-reveal-delay="4">
                    <div class="feature-card p-4 h-100">
                        <div class="icon-box bg-gold-soft text-gold mb-3">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">Laporan Bulanan</h3>
                        <p class="text-secondary small mb-0">
                            Ibu bapa dan pelajar menerima rekod prestasi bulanan yang merekodkan kemajuan muka surat, tajwid, dan hafazan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Program Pengajian (Livewire Component) --}}
    <section id="program" class="section-padding bg-white border-top border-bottom">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 700px;" data-reveal>
                <span class="section-badge mb-3">
                    <i class="bi bi-book"></i> Program Pengajian
                </span>
                <h2 class="fw-bold display-6 mb-3">Pilih Kelas Mengikut Peringkat & Keselesaan Anda</h2>
                <p class="text-secondary mb-0">
                    Tapis program mengikut kategori umur, mod pengajian, atau kata kunci. Klik <strong>Daftar Program Ini</strong> untuk terus mengisi borang pendaftaran.
                </p>
            </div>

            <livewire:program-catalog />
        </div>
    </section>

    {{-- Jadual Kelas Mingguan (Livewire Component) --}}
    <section id="jadual" class="section-padding batik-light-section">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-reveal>
                <span class="section-badge mb-3">
                    <i class="bi bi-calendar3"></i> Jadual Mingguan
                </span>
                <h2 class="fw-bold display-6 mb-3">Jadual Kelas Fleksibel Sepanjang Minggu</h2>
                <p class="text-secondary mb-0">
                    Semak kekosongan slot semasa mengikut hari dan sesi pagi, petang, atau malam.
                </p>
            </div>

            <livewire:jadual-kelas />
        </div>
    </section>

    {{-- Tenaga Pengajar --}}
    <section id="pengajar" class="section-padding bg-white border-top border-bottom">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-reveal>
                <span class="section-badge mb-3">
                    <i class="bi bi-mortarboard"></i> Barisan Asatizah
                </span>
                <h2 class="fw-bold display-6 mb-3">Tenaga Pengajar Bertauliah & Berpengalaman</h2>
                <p class="text-secondary mb-0">
                    Setiap guru kami dipilih berdasarkan kelayakan akademik, penguasaan tajwid, dan kesabaran dalam membimbing pelbagai peringkat umur.
                </p>
            </div>

            <div class="row g-4">
                @foreach ($pengajar as $index => $guru)
                    <div class="col-md-6 col-lg-3" data-reveal data-reveal-delay="{{ ($index % 4) + 1 }}">
                        <div class="teacher-card p-4 h-100 text-center">
                            <div class="avatar-circle mx-auto mb-3">{{ $guru['inisial'] }}</div>
                            <h3 class="h6 fw-bold mb-1">{{ $guru['nama'] }}</h3>
                            <p class="text-emerald small fw-semibold mb-2">{{ $guru['jawatan'] }}</p>
                            <span class="badge bg-gold-soft text-dark rounded-1 mb-3">{{ $guru['pengalaman'] }}</span>
                            <p class="text-secondary small mb-2">{{ $guru['kelayakan'] }}</p>
                            <div class="pt-2 border-top small text-muted">
                                <i class="bi bi-bookmark-star text-gold me-1"></i>{{ $guru['kepakaran'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Testimoni --}}
    <section id="testimoni" class="section-padding batik-light-section">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-reveal>
                <span class="section-badge mb-3">
                    <i class="bi bi-chat-heart"></i> Kata Pelajar & Ibu Bapa
                </span>
                <h2 class="fw-bold display-6 mb-3">Dipercayai Oleh Ratusan Keluarga</h2>
                <p class="text-secondary mb-0">
                    Perkongsian ikhlas daripada ibu bapa dan pelajar yang telah menyertai pengajian bersama kami.
                </p>
            </div>

            <div class="row g-4">
                @foreach ($testimoni as $index => $item)
                    <div class="col-lg-4" data-reveal data-reveal-delay="{{ ($index % 3) + 1 }}">
                        <div class="testimonial-card p-4 h-100 d-flex flex-column">
                            <div class="text-gold mb-3">
                                @for ($i = 0; $i < ($item->bintang ?? 5); $i++)
                                    <i class="bi bi-star-fill"></i>
                                @endfor
                            </div>
                            <p class="text-secondary mb-4 flex-grow-1">"{{ $item['ulasan'] }}"</p>
                            <div class="pt-3 border-top">
                                <div class="fw-bold">{{ $item['nama'] }}</div>
                                <div class="small text-muted">{{ $item['peranan'] }}</div>
                                <span class="badge bg-emerald-soft text-emerald mt-2">{{ $item['program'] }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Batik Pucuk Rebung Ribbon --}}
    <div class="batik-ribbon" aria-hidden="true"></div>

    {{-- Borang Pendaftaran (Livewire Component) --}}
    <section id="pendaftaran" class="section-padding batik-emerald-section text-white position-relative">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-5" data-reveal>
                    <span class="badge bg-gold-soft text-emerald rounded-1 px-3 py-2 fw-bold mb-3">
                        <i class="bi bi-pencil-square me-1"></i> Pendaftaran Dalam Talian
                    </span>
                    <h2 class="display-6 fw-bold mb-3">Mulakan Langkah Anda Mendekati Al-Quran Hari Ini</h2>
                    <p class="text-white-50 mb-4">
                        Isi borang pendaftaran ringkas ini untuk menempah sesi penilaian bacaan percuma. Penyelaras kami akan menghubungi anda melalui WhatsApp dalam tempoh 24 jam.
                    </p>

                    <div class="d-flex flex-column gap-3 mb-4">
                        <div class="d-flex align-items-start gap-3">
                            <span class="rounded-1 bg-white bg-opacity-10 p-2 text-gold">
                                <i class="bi bi-geo-alt fs-5"></i>
                            </span>
                            <div>
                                <div class="fw-semibold">Alamat Pusat Pengajian</div>
                                <div class="small text-white-50">{{ $tetapan['alamat'] }}</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <span class="rounded-1 bg-white bg-opacity-10 p-2 text-gold">
                                <i class="bi bi-telephone fs-5"></i>
                            </span>
                            <div>
                                <div class="fw-semibold">Hotline & WhatsApp</div>
                                <div class="small text-white-50">{{ $tetapan['telefon'] }} (Pejabat Urusan)</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <span class="rounded-1 bg-white bg-opacity-10 p-2 text-gold">
                                <i class="bi bi-clock fs-5"></i>
                            </span>
                            <div>
                                <div class="fw-semibold">Waktu Operasi</div>
                                <div class="small text-white-50">{{ $tetapan['waktu_operasi'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <livewire:pendaftaran-form />
                </div>
            </div>
        </div>
    </section>

    {{-- Soalan Lazim (FAQ) --}}
    <section id="soalan-lazim" class="section-padding bg-white">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-reveal>
                <span class="section-badge mb-3">
                    <i class="bi bi-question-circle"></i> Soalan Lazim
                </span>
                <h2 class="fw-bold display-6 mb-3">Jawapan Kepada Persoalan Anda</h2>
                <p class="text-secondary mb-0">
                    Maklumat ringkas mengenai sesi penilaian, yuran, dan pelaksanaan kelas di Al-Hidayah.
                </p>
            </div>

            <div class="mx-auto" style="max-width: 820px;">
                <div class="accordion accordion-flush border rounded-1 overflow-hidden" id="faqAccordion">
                    @foreach ($faqs as $index => $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="faqHeading{{ $index }}">
                                <button
                                    class="accordion-button fw-semibold py-3 {{ $index !== 0 ? 'collapsed' : '' }}"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqCollapse{{ $index }}"
                                    aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                    aria-controls="faqCollapse{{ $index }}"
                                >
                                    {{ $faq['soalan'] }}
                                </button>
                            </h3>
                            <div
                                id="faqCollapse{{ $index }}"
                                class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                aria-labelledby="faqHeading{{ $index }}"
                                data-bs-parent="#faqAccordion"
                            >
                                <div class="accordion-body text-secondary">
                                    {{ $faq['jawapan'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Batik Pucuk Rebung Ribbon --}}
    <div class="batik-ribbon" aria-hidden="true"></div>

    {{-- Footer --}}
    <footer class="bg-emerald-dark text-white pt-5" style="padding-bottom: 5.5rem;">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-white border-opacity-10">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-1 bg-gold-soft text-emerald" style="width: 38px; height: 38px;">
                            <i class="bi bi-book-half fs-5"></i>
                        </span>
                        <span class="fw-bold fs-5">Al-Hidayah</span>
                    </div>
                    <p class="text-white-50 small mb-3">
                        Pusat Pengajian Al-Quran Al-Hidayah komited melahirkan generasi celik Al-Quran yang membaca dengan tartil, bertajwid, dan mencintai Kalamullah.
                    </p>
                    <p class="font-arabic text-gold fs-5 mb-0" dir="rtl" lang="ar">وَرَتِّلِ الْقُرْآنَ تَرْتِيلًا</p>
                </div>

                <div class="col-6 col-lg-2">
                    <h4 class="h6 fw-bold mb-3 text-gold">Pautan Pantas</h4>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="#utama" class="text-white-50 text-decoration-none">Utama</a></li>
                        <li><a href="#kelebihan" class="text-white-50 text-decoration-none">Tentang Kami</a></li>
                        <li><a href="#program" class="text-white-50 text-decoration-none">Program</a></li>
                        <li><a href="#jadual" class="text-white-50 text-decoration-none">Jadual Kelas</a></li>
                        <li><a href="{{ route('admin.login') }}" class="text-gold text-decoration-none fw-semibold"><i class="bi bi-shield-lock me-1"></i>Portal Admin</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-3">
                    <h4 class="h6 fw-bold mb-3 text-gold">Program Popular</h4>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="#program" class="text-white-50 text-decoration-none">Asas Iqra' Kanak-Kanak</a></li>
                        <li><a href="#program" class="text-white-50 text-decoration-none">Mengaji Dewasa Dari Asas</a></li>
                        <li><a href="#program" class="text-white-50 text-decoration-none">Talaqqi Bersanad 30 Juzuk</a></li>
                        <li><a href="#program" class="text-white-50 text-decoration-none">Tahfiz Hujung Minggu</a></li>
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h4 class="h6 fw-bold mb-3 text-gold">Hubungi Kami</h4>
                    <ul class="list-unstyled small text-white-50 d-flex flex-column gap-2">
                        <li><i class="bi bi-geo-alt me-2 text-gold"></i>{{ $tetapan['alamat'] }}</li>
                        <li><i class="bi bi-telephone me-2 text-gold"></i>{{ $tetapan['telefon'] }}</li>
                        <li><i class="bi bi-envelope me-2 text-gold"></i>{{ $tetapan['emel'] }}</li>
                    </ul>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-4 small text-white-50">
                <div>&copy; {{ date('Y') }} {{ $tetapan['nama_pusat'] }}. Hak cipta terpelihara.</div>
                <div class="mt-2 mt-md-0 d-flex align-items-center gap-3">
                    <span>Dibina dengan Laravel, Livewire & Bootstrap 5</span>
                    <a href="{{ route('admin.login') }}" class="text-gold text-decoration-none fw-semibold">
                        <i class="bi bi-shield-lock me-1"></i>Portal Admin
                    </a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Floating WhatsApp CTA --}}
    @if (! empty($tetapan['whatsapp']))
        <a
            href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $tetapan['whatsapp']) }}?text={{ urlencode('Assalamualaikum, saya ingin bertanya tentang kelas pengajian Al-Quran.') }}"
            target="_blank"
            rel="noopener noreferrer"
            class="btn btn-success btn-wa-float shadow-lg rounded-1 d-inline-flex align-items-center gap-2 position-fixed bottom-0 end-0 m-4 px-3 py-2"
            style="z-index: 1030;"
            aria-label="Hubungi kami di WhatsApp"
        >
            <i class="bi bi-whatsapp fs-5"></i>
            <span class="small fw-semibold d-none d-sm-inline">Tanya WhatsApp</span>
        </a>
    @endif
@endsection
