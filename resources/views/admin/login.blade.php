@extends('layouts.app')

@section('title', 'Log Masuk Admin | Pusat Pengajian Al-Quran Al-Hidayah')

@section('content')
    <div class="hero-section min-vh-100 d-flex flex-column justify-content-center py-5">
        <div class="container position-relative">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-5">
                    <div class="text-center mb-4 text-white">
                        <a href="{{ route('home') }}" class="text-decoration-none text-white d-inline-flex align-items-center gap-2 mb-2">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-1 bg-gold-soft text-emerald" style="width: 42px; height: 42px;">
                                <i class="bi bi-book-half fs-5"></i>
                            </span>
                            <span class="text-start lh-sm">
                                <span class="d-block fw-bold fs-5">Al-Hidayah</span>
                                <small class="text-white-50" style="font-size: 0.72rem;">Portal Pentadbir</small>
                            </span>
                        </a>
                    </div>

                    <livewire:admin.login />

                    <div class="text-center mt-4">
                        <a href="{{ route('home') }}" class="text-white-50 text-decoration-none small">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Laman Utama
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
