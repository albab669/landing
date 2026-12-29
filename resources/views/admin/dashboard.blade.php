@extends('layouts.app')

@section('title', 'Papan Pemuka Admin | Pusat Pengajian Al-Quran Al-Hidayah')

@section('content')
    {{-- Admin Topbar --}}
    <nav class="navbar navbar-expand-lg bg-emerald-dark navbar-dark py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('admin.dashboard') }}">
                <span class="d-inline-flex align-items-center justify-content-center rounded-1 bg-gold-soft text-emerald" style="width: 36px; height: 36px;">
                    <i class="bi bi-book-half"></i>
                </span>
                <span class="lh-sm">
                    <span class="d-block fs-6">Al-Hidayah Admin</span>
                    <small class="d-block text-white-50 fw-normal" style="font-size: 0.7rem;">Pengurusan Pendaftaran</small>
                </span>
            </a>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light rounded-1">
                    <i class="bi bi-globe me-1"></i> Laman Utama
                </a>

                <span class="small text-white-50 d-none d-md-inline">
                    <i class="bi bi-person-circle me-1 text-gold"></i>{{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-gold rounded-1">
                        <i class="bi bi-box-arrow-right me-1"></i> Log Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="batik-ribbon" aria-hidden="true"></div>

    <main class="py-5 batik-light-section min-vh-100">
        <div class="container">
            <livewire:admin.dashboard />
        </div>
    </main>
@endsection
