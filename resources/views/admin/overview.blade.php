@extends('layouts.admin')

@section('admin_title', 'Dashboard')

@section('admin_badge')
    <i class="bi bi-speedometer2 text-gold"></i>
    <span>Dashboard Utama</span>
@endsection

@section('admin_heading', 'Selamat Datang, '.auth()->user()->name)

@section('admin_subheading', 'Ringkasan keseluruhan aktiviti pendaftaran pelajar, program pengajian, jadual kelas, dan kandungan landing page.')

@section('admin_hero_right')
    <a href="{{ route('admin.pendaftarans.index') }}" class="btn btn-gold btn-sm rounded-1 px-3 py-2">
        <i class="bi bi-people me-1"></i> Urus Pendaftaran
    </a>
@endsection

@section('admin_content')
    {{-- KPI Summary Cards (2-col on mobile, 4-col on desktop) --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="bg-white border rounded-1 p-3 h-100 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="small text-muted">Jumlah Pendaftaran</span>
                    <i class="bi bi-people text-emerald"></i>
                </div>
                <div class="fs-3 fw-bold text-emerald">{{ $stats['jumlah_pendaftaran'] }}</div>
                <a href="{{ route('admin.pendaftarans.index') }}" class="small text-decoration-none text-emerald fw-semibold">Lihat semua &rarr;</a>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="bg-white border rounded-1 p-3 h-100 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="small text-muted">Permohonan Baharu</span>
                    <i class="bi bi-bell text-gold"></i>
                </div>
                <div class="fs-3 fw-bold text-gold">{{ $stats['pendaftaran_baharu'] }}</div>
                <span class="small text-muted">Menunggu tindakan</span>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="bg-white border rounded-1 p-3 h-100 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="small text-muted">Program Aktif</span>
                    <i class="bi bi-book text-emerald"></i>
                </div>
                <div class="fs-3 fw-bold text-emerald">{{ $stats['program_aktif'] }}</div>
                <a href="{{ route('admin.programs.index') }}" class="small text-decoration-none text-emerald fw-semibold">Urus program &rarr;</a>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="bg-white border rounded-1 p-3 h-100 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="small text-muted">Slot Jadual</span>
                    <i class="bi bi-calendar3 text-emerald"></i>
                </div>
                <div class="fs-3 fw-bold text-emerald">{{ $stats['slot_jadual'] }}</div>
                <a href="{{ route('admin.jaduals.index') }}" class="small text-decoration-none text-emerald fw-semibold">Urus jadual &rarr;</a>
            </div>
        </div>
    </div>

    {{-- Akses Pantas Semua Modul (Mobile-friendly tap grid) --}}
    <div class="mb-4">
        <h2 class="h6 fw-bold text-emerald text-uppercase mb-3">Akses Pantas Modul</h2>
        <div class="row g-2 g-md-3">
            @php
                $moduls = [
                    ['route' => 'admin.pendaftarans.index', 'ikon' => 'bi-people', 'nama' => 'Pendaftaran', 'sub' => $stats['jumlah_pendaftaran'].' rekod', 'warna' => '#143d27'],
                    ['route' => 'admin.programs.index', 'ikon' => 'bi-book', 'nama' => 'Program', 'sub' => $stats['program_aktif'].' aktif', 'warna' => '#192d59'],
                    ['route' => 'admin.jaduals.index', 'ikon' => 'bi-calendar3', 'nama' => 'Jadual Kelas', 'sub' => $stats['slot_jadual'].' slot', 'warna' => '#0f4657'],
                    ['route' => 'admin.pengajars.index', 'ikon' => 'bi-mortarboard', 'nama' => 'Asatizah', 'sub' => $stats['pengajar_aktif'].' guru', 'warna' => '#54172d'],
                    ['route' => 'admin.testimonis.index', 'ikon' => 'bi-chat-heart', 'nama' => 'Testimoni', 'sub' => $stats['testimoni_aktif'].' ulasan', 'warna' => '#543517'],
                    ['route' => 'admin.faqs.index', 'ikon' => 'bi-question-circle', 'nama' => 'Soalan Lazim', 'sub' => $stats['faq_aktif'].' soalan', 'warna' => '#381e57'],
                    ['route' => 'admin.tetapan.edit', 'ikon' => 'bi-gear', 'nama' => 'Tetapan Laman', 'sub' => 'Profil & WhatsApp', 'warna' => '#273445'],
                ];
            @endphp

            @foreach ($moduls as $modul)
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route($modul['route']) }}" class="text-decoration-none d-block bg-white border rounded-1 p-3 h-100 shadow-sm feature-card">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-1 text-white flex-shrink-0" style="width: 38px; height: 38px; background-color: {{ $modul['warna'] }};">
                                <i class="bi {{ $modul['ikon'] }}"></i>
                            </span>
                            <div class="overflow-hidden">
                                <div class="fw-bold text-dark small text-truncate">{{ $modul['nama'] }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ $modul['sub'] }}</div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Recent Registrations & Schedule Summary --}}
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="bg-white border rounded-1 shadow-sm overflow-hidden h-100">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold text-emerald mb-0">
                        <i class="bi bi-clock-history me-1"></i> Pendaftaran Terkini
                    </h2>
                    <a href="{{ route('admin.pendaftarans.index') }}" class="btn btn-sm btn-outline-emerald rounded-1">Semua</a>
                </div>

                @if ($pendaftaranTerkini->isEmpty())
                    <div class="p-4 text-center text-muted small">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Belum ada pendaftaran baharu diterima.
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($pendaftaranTerkini as $item)
                            <div class="list-group-item px-3 py-3">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <div class="fw-bold small">{{ $item->nama_penuh }}</div>
                                        <div class="text-muted" style="font-size: 0.78rem;">
                                            {{ $item->program?->nama ?? '-' }} &middot; {{ $item->mod_pengajian }}
                                        </div>
                                        <div class="text-secondary" style="font-size: 0.75rem;">
                                            {{ $item->no_rujukan }} &middot; {{ $item->no_telefon }}
                                        </div>
                                    </div>
                                    <span class="badge rounded-1 bg-emerald-soft text-emerald text-capitalize">
                                        {{ $item->status }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-5">
            <div class="bg-white border rounded-1 shadow-sm overflow-hidden h-100">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold text-emerald mb-0">
                        <i class="bi bi-calendar-week me-1"></i> Ringkasan Jadual Kelas
                    </h2>
                    <a href="{{ route('admin.jaduals.index') }}" class="btn btn-sm btn-outline-emerald rounded-1">Urus</a>
                </div>

                <div class="list-group list-group-flush">
                    @forelse ($jadualRingkas as $slot)
                        <div class="list-group-item px-3 py-2 d-flex justify-content-between align-items-center gap-2">
                            <div class="overflow-hidden">
                                <div class="fw-semibold small text-truncate">{{ $slot->nama_kelas }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ $slot->hari }} &middot; {{ $slot->masa }}</div>
                            </div>
                            @if ($slot->kekosongan > 0)
                                <span class="badge bg-success-subtle text-success rounded-1 flex-shrink-0">{{ $slot->kekosongan }} kosong</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger rounded-1 flex-shrink-0">Penuh</span>
                            @endif
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted small">Tiada jadual aktif.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
