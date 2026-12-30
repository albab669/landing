@extends('layouts.admin')

@section('admin_title', 'Tenaga Pengajar')

@section('admin_badge')
    <i class="bi bi-mortarboard text-gold"></i>
    <span>Modul Barisan Asatizah</span>
@endsection

@section('admin_heading', 'Pengurusan Tenaga Pengajar')

@section('admin_subheading', 'Kemaskini profil ustaz dan ustazah bertauliah termasuk jawatan, kelayakan akademik, pengalaman, dan bidang kepakaran.')

@section('admin_hero_right')
    <div class="d-inline-flex flex-wrap align-items-center justify-content-lg-end gap-2">
        <div class="hero-card rounded-1 px-3 py-2 text-start">
            <div class="small text-white-50" style="font-size: 0.72rem;">Asatizah Aktif</div>
            <div class="fw-bold text-gold fs-5 lh-1">{{ $pengajars->where('aktif', true)->count() }} Guru</div>
        </div>
        <a href="{{ route('home') }}#pengajar" target="_blank" class="btn btn-gold btn-sm rounded-1 px-3 py-2">
            <i class="bi bi-eye me-1"></i> Pratonton
        </a>
    </div>
@endsection

@section('admin_content')

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="bg-white border rounded-1 p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold text-emerald mb-0">
                        {{ $editPengajar ? 'Sunting Pengajar' : 'Tambah Pengajar' }}
                    </h2>
                    @if ($editPengajar)
                        <a href="{{ route('admin.pengajars.index') }}" class="btn btn-sm btn-outline-secondary rounded-1">Batal</a>
                    @endif
                </div>

                <form method="POST" action="{{ $editPengajar ? route('admin.pengajars.update', $editPengajar) : route('admin.pengajars.store') }}">
                    @csrf
                    @if ($editPengajar)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Penuh</label>
                        <input type="text" name="nama" class="form-control form-control-sm" value="{{ old('nama', $editPengajar->nama ?? '') }}" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-8">
                            <label class="form-label small fw-semibold">Jawatan</label>
                            <input type="text" name="jawatan" class="form-control form-control-sm" value="{{ old('jawatan', $editPengajar->jawatan ?? '') }}" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Inisial</label>
                            <input type="text" name="inisial" maxlength="4" class="form-control form-control-sm" placeholder="AF" value="{{ old('inisial', $editPengajar->inisial ?? '') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kelayakan Akademik</label>
                        <input type="text" name="kelayakan" class="form-control form-control-sm" value="{{ old('kelayakan', $editPengajar->kelayakan ?? '') }}" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-8">
                            <label class="form-label small fw-semibold">Pengalaman</label>
                            <input type="text" name="pengalaman" class="form-control form-control-sm" placeholder="10 Tahun Pengalaman" value="{{ old('pengalaman', $editPengajar->pengalaman ?? '') }}" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Susunan</label>
                            <input type="number" name="susunan" min="0" class="form-control form-control-sm" value="{{ old('susunan', $editPengajar->susunan ?? 0) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kepakaran</label>
                        <input type="text" name="kepakaran" class="form-control form-control-sm" value="{{ old('kepakaran', $editPengajar->kepakaran ?? '') }}" required>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="aktif" value="1" id="guruAktif" @checked(old('aktif', $editPengajar->aktif ?? true))>
                        <label class="form-check-label small" for="guruAktif">Aktif di Laman</label>
                    </div>

                    <button type="submit" class="btn btn-emerald btn-sm w-100 rounded-1 py-2">
                        <i class="bi bi-save me-1"></i> {{ $editPengajar ? 'Simpan Perubahan' : 'Tambah Pengajar' }}
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border rounded-1 shadow-sm overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="bg-emerald text-white">
                            <tr>
                                <th class="py-3 ps-3">Pengajar</th>
                                <th class="py-3">Kelayakan & Kepakaran</th>
                                <th class="py-3">Status</th>
                                <th class="py-3 pe-3 text-end">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pengajars as $guru)
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-bold">{{ $guru->nama }}</div>
                                        <div class="text-emerald">{{ $guru->jawatan }}</div>
                                        <div class="text-muted">{{ $guru->pengalaman }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $guru->kelayakan }}</div>
                                        <div class="text-muted">{{ $guru->kepakaran }}</div>
                                    </td>
                                    <td>
                                        <span class="badge rounded-1 {{ $guru->aktif ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                            {{ $guru->aktif ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                    <td class="pe-3 text-end text-nowrap">
                                        <a href="{{ route('admin.pengajars.index', ['edit' => $guru->id]) }}" class="btn btn-sm btn-outline-emerald rounded-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.pengajars.destroy', $guru) }}" class="d-inline" onsubmit="return confirm('Padam profil pengajar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-1">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Tiada pengajar lagi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
