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

                    <div class="bg-white rounded-1 shadow-lg overflow-hidden border">
                        <div class="batik-ribbon" aria-hidden="true"></div>

                        <div class="p-4 p-md-5">
                            <div class="mb-4">
                                <span class="section-badge mb-2">
                                    <i class="bi bi-shield-lock"></i> Akses Pentadbir
                                </span>
                                <h1 class="h4 fw-bold text-emerald mb-1">Log Masuk Admin</h1>
                                <p class="text-secondary small mb-0">Masukkan emel dan kata laluan pentadbir untuk mengurus pendaftaran pelajar.</p>
                            </div>

                            <form method="POST" action="{{ route('admin.login.store') }}" novalidate>
                                @csrf

                                <div class="mb-3">
                                    <label for="email" class="form-label small fw-semibold">Alamat Emel</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted">
                                            <i class="bi bi-envelope"></i>
                                        </span>
                                        <input
                                            id="email"
                                            name="email"
                                            type="email"
                                            value="{{ old('email') }}"
                                            class="form-control @error('email') is-invalid @enderror"
                                            placeholder="admin@alhidayahquran.my"
                                            autocomplete="username"
                                            required
                                            autofocus
                                        >
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label small fw-semibold">Kata Laluan</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted">
                                            <i class="bi bi-key"></i>
                                        </span>
                                        <input
                                            id="password"
                                            name="password"
                                            type="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            placeholder="Masukkan kata laluan"
                                            autocomplete="current-password"
                                            required
                                        >
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-check mb-4">
                                    <input
                                        id="remember"
                                        name="remember"
                                        type="checkbox"
                                        value="1"
                                        @checked(old('remember'))
                                        class="form-check-input"
                                    >
                                    <label class="form-check-label small text-secondary" for="remember">
                                        Ingat sesi log masuk saya
                                    </label>
                                </div>

                                <button type="submit" class="btn btn-emerald w-100 py-2 rounded-1">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> Log Masuk
                                </button>
                            </form>
                        </div>
                    </div>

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
