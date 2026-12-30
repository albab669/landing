@extends('layouts.admin')

@section('admin_title', 'Tetapan Laman')

@section('admin_badge')
    <i class="bi bi-gear text-gold"></i>
    <span>Modul Tetapan Laman</span>
@endsection

@section('admin_heading', 'Tetapan Profil & Kandungan Laman Utama')

@section('admin_subheading', 'Ubah nama pusat pengajian, pengumuman Hero, statistik, alamat, nombor WhatsApp, emel, dan waktu operasi secara terus.')

@section('admin_hero_right')
    <a href="{{ route('home') }}" target="_blank" class="btn btn-gold btn-sm rounded-1 px-3 py-2">
        <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Laman Utama
    </a>
@endsection

@section('admin_content')

    <div class="bg-white border rounded-1 p-4 p-md-5 shadow-sm">
        <form method="POST" action="{{ route('admin.tetapan.update') }}">
            @csrf
            @method('PUT')

            <h2 class="h6 fw-bold text-emerald text-uppercase mb-3 pb-2 border-bottom">Identiti & Bahagian Hero</h2>
            <div class="row g-3 mb-4">
                <div class="col-md-7">
                    <label class="form-label small fw-semibold">Nama Penuh Pusat Pengajian</label>
                    <input type="text" name="nama_pusat" class="form-control form-control-sm" value="{{ old('nama_pusat', $tetapan['nama_pusat']) }}" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Nama Ringkas (Navbar)</label>
                    <input type="text" name="nama_ringkas" class="form-control form-control-sm" value="{{ old('nama_ringkas', $tetapan['nama_ringkas']) }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Banner Pengumuman Hero</label>
                    <input type="text" name="pengumuman_hero" class="form-control form-control-sm" value="{{ old('pengumuman_hero', $tetapan['pengumuman_hero']) }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Tajuk Utama Hero</label>
                    <input type="text" name="tajuk_hero" class="form-control form-control-sm" value="{{ old('tajuk_hero', $tetapan['tajuk_hero']) }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Subtajuk Hero</label>
                    <textarea name="subtajuk_hero" rows="3" class="form-control form-control-sm" required>{{ old('subtajuk_hero', $tetapan['subtajuk_hero']) }}</textarea>
                </div>
            </div>

            <h2 class="h6 fw-bold text-emerald text-uppercase mb-3 pb-2 border-bottom">Statistik Ringkas (Kad Hero)</h2>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Pelajar Aktif</label>
                    <input type="text" name="stat_pelajar" class="form-control form-control-sm" value="{{ old('stat_pelajar', $tetapan['stat_pelajar']) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Asatizah Bertauliah</label>
                    <input type="text" name="stat_asatizah" class="form-control form-control-sm" value="{{ old('stat_asatizah', $tetapan['stat_asatizah']) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Kepuasan Ibu Bapa</label>
                    <input type="text" name="stat_kepuasan" class="form-control form-control-sm" value="{{ old('stat_kepuasan', $tetapan['stat_kepuasan']) }}" required>
                </div>
            </div>

            <h2 class="h6 fw-bold text-emerald text-uppercase mb-3 pb-2 border-bottom">Maklumat Hubungan & WhatsApp</h2>
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <label class="form-label small fw-semibold">Alamat Pusat Pengajian</label>
                    <input type="text" name="alamat" class="form-control form-control-sm" value="{{ old('alamat', $tetapan['alamat']) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">No. Telefon Paparan</label>
                    <input type="text" name="telefon" class="form-control form-control-sm" value="{{ old('telefon', $tetapan['telefon']) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">No. WhatsApp (Format 601...)</label>
                    <input type="text" name="whatsapp" class="form-control form-control-sm" value="{{ old('whatsapp', $tetapan['whatsapp']) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Alamat Emel</label>
                    <input type="email" name="emel" class="form-control form-control-sm" value="{{ old('emel', $tetapan['emel']) }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Waktu Operasi</label>
                    <input type="text" name="waktu_operasi" class="form-control form-control-sm" value="{{ old('waktu_operasi', $tetapan['waktu_operasi']) }}" required>
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-emerald rounded-1 px-4">
                    <i class="bi bi-save me-1"></i> Simpan Tetapan Laman
                </button>
            </div>
        </form>
    </div>
@endsection
