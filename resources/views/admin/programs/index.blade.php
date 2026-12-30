@extends('layouts.admin')

@section('admin_title', 'Program Pengajian')

@section('admin_badge')
    <i class="bi bi-book text-gold"></i>
    <span>Modul Program Pengajian</span>
@endsection

@section('admin_heading', 'Pengurusan Program Pengajian')

@section('admin_subheading', 'Tambah, sunting, atau nyahaktifkan kelas Iqra\', Tajwid, Dewasa, Talaqqi, dan Tahfiz yang dipaparkan di katalog landing page.')

@section('admin_hero_right')
    <div class="d-inline-flex flex-wrap align-items-center justify-content-lg-end gap-2">
        <div class="hero-card rounded-1 px-3 py-2 text-start">
            <div class="small text-white-50" style="font-size: 0.72rem;">Jumlah Program</div>
            <div class="fw-bold text-gold fs-5 lh-1">{{ $programs->count() }} Program</div>
        </div>
        <a href="{{ route('home') }}#program" target="_blank" class="btn btn-gold btn-sm rounded-1 px-3 py-2">
            <i class="bi bi-eye me-1"></i> Pratonton
        </a>
    </div>
@endsection

@section('admin_content')

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="bg-white border rounded-1 p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold text-emerald mb-0">
                        {{ $editProgram ? 'Sunting Program' : 'Tambah Program Baharu' }}
                    </h2>
                    @if ($editProgram)
                        <a href="{{ route('admin.programs.index') }}" class="btn btn-sm btn-outline-secondary rounded-1">Batal</a>
                    @endif
                </div>

                <form method="POST" action="{{ $editProgram ? route('admin.programs.update', $editProgram) : route('admin.programs.store') }}">
                    @csrf
                    @if ($editProgram)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Program</label>
                        <input type="text" name="nama" class="form-control form-control-sm" value="{{ old('nama', $editProgram->nama ?? '') }}" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Kategori</label>
                            @php($kat = old('kategori', $editProgram->kategori ?? 'Kanak-Kanak'))
                            <select name="kategori" class="form-select form-select-sm" required>
                                @foreach (['Kanak-Kanak', 'Remaja', 'Dewasa', 'Talaqqi & Tahfiz'] as $pilihan)
                                    <option value="{{ $pilihan }}" @selected($kat === $pilihan)>{{ $pilihan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Yuran Bulanan (RM)</label>
                            <input type="number" name="yuran" min="0" class="form-control form-control-sm" value="{{ old('yuran', $editProgram->yuran ?? 100) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tahap / Kumpulan Umur</label>
                        <input type="text" name="tahap" class="form-control form-control-sm" placeholder="Contoh: Asas (5 - 12 Tahun)" value="{{ old('tahap', $editProgram->tahap ?? '') }}" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Kekerapan</label>
                            <input type="text" name="kekerapan" class="form-control form-control-sm" placeholder="2x Seminggu" value="{{ old('kekerapan', $editProgram->kekerapan ?? '') }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Tempoh Sesi</label>
                            <input type="text" name="tempoh" class="form-control form-control-sm" placeholder="60 Minit / Sesi" value="{{ old('tempoh', $editProgram->tempoh ?? '') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold d-block">Mod Pengajian</label>
                        @php($modSemasa = old('mod', $editProgram->mod ?? ['Bersemuka', 'Online']))
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="mod[]" id="modBersemuka" value="Bersemuka" @checked(in_array('Bersemuka', $modSemasa, true))>
                            <label class="form-check-label small" for="modBersemuka">Bersemuka</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="mod[]" id="modOnline" value="Online" @checked(in_array('Online', $modSemasa, true))>
                            <label class="form-check-label small" for="modOnline">Online</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ringkasan</label>
                        <textarea name="ringkasan" rows="2" class="form-control form-control-sm" required>{{ old('ringkasan', $editProgram->ringkasan ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Sorotan (1 baris = 1 perkara)</label>
                        @php($sorotanDefault = $editProgram ? implode("\n", $editProgram->sorotan ?? []) : '')
                        <textarea name="sorotan_teks" rows="3" class="form-control form-control-sm" required>{{ old('sorotan_teks', $sorotanDefault) }}</textarea>
                    </div>

                    <div class="d-flex gap-4 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="popular" value="1" id="progPopular" @checked(old('popular', $editProgram->popular ?? false))>
                            <label class="form-check-label small" for="progPopular">Pilihan Ramai</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="aktif" value="1" id="progAktif" @checked(old('aktif', $editProgram->aktif ?? true))>
                            <label class="form-check-label small" for="progAktif">Aktif di Laman</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-emerald btn-sm w-100 rounded-1 py-2">
                        <i class="bi bi-save me-1"></i> {{ $editProgram ? 'Simpan Perubahan' : 'Tambah Program' }}
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border rounded-1 shadow-sm overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="bg-emerald text-white">
                            <tr>
                                <th class="py-3 ps-3">Program</th>
                                <th class="py-3">Yuran</th>
                                <th class="py-3">Status</th>
                                <th class="py-3 pe-3 text-end">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($programs as $program)
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-bold">{{ $program->nama }}</div>
                                        <div class="text-muted">{{ $program->kategori }} &middot; {{ implode(', ', $program->mod ?? []) }}</div>
                                    </td>
                                    <td class="fw-semibold text-emerald text-nowrap">RM{{ $program->yuran }}/bln</td>
                                    <td>
                                        <span class="badge rounded-1 {{ $program->aktif ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                            {{ $program->aktif ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                    <td class="pe-3 text-end text-nowrap">
                                        <a href="{{ route('admin.programs.index', ['edit' => $program->id]) }}" class="btn btn-sm btn-outline-emerald rounded-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.programs.destroy', $program) }}" class="d-inline" onsubmit="return confirm('Padam program ini?')">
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
                                    <td colspan="4" class="text-center py-4 text-muted">Tiada program lagi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
