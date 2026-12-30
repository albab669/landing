@extends('layouts.admin')

@section('admin_title', 'Jadual Kelas')

@section('admin_badge')
    <i class="bi bi-calendar3 text-gold"></i>
    <span>Modul Jadual Mingguan</span>
@endsection

@section('admin_heading', 'Pengurusan Jadual Kelas Mingguan')

@section('admin_subheading', 'Urus hari, sesi pagi/petang/malam, masa kelas, tenaga pengajar, dan baki kekosongan slot setiap minggu.')

@section('admin_hero_right')
    <div class="d-inline-flex flex-wrap align-items-center justify-content-lg-end gap-2">
        <div class="hero-card rounded-1 px-3 py-2 text-start">
            <div class="small text-white-50" style="font-size: 0.72rem;">Slot Aktif</div>
            <div class="fw-bold text-gold fs-5 lh-1">{{ $jaduals->where('aktif', true)->count() }} Slot</div>
        </div>
        <a href="{{ route('home') }}#jadual" target="_blank" class="btn btn-gold btn-sm rounded-1 px-3 py-2">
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
                        {{ $editJadual ? 'Sunting Slot Jadual' : 'Tambah Slot Jadual' }}
                    </h2>
                    @if ($editJadual)
                        <a href="{{ route('admin.jaduals.index') }}" class="btn btn-sm btn-outline-secondary rounded-1">Batal</a>
                    @endif
                </div>

                <form method="POST" action="{{ $editJadual ? route('admin.jaduals.update', $editJadual) : route('admin.jaduals.store') }}">
                    @csrf
                    @if ($editJadual)
                        @method('PUT')
                    @endif

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Hari</label>
                            @php($hariVal = old('hari', $editJadual->hari ?? 'Isnin'))
                            <select name="hari" class="form-select form-select-sm" required>
                                @foreach (['Isnin', 'Selasa', 'Rabu', 'Khamis', 'Jumaat', 'Sabtu', 'Ahad'] as $hari)
                                    <option value="{{ $hari }}" @selected($hariVal === $hari)>{{ $hari }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Sesi</label>
                            @php($sesiVal = old('sesi', $editJadual->sesi ?? 'Malam'))
                            <select name="sesi" class="form-select form-select-sm" required>
                                @foreach (['Pagi', 'Petang', 'Malam'] as $sesi)
                                    <option value="{{ $sesi }}" @selected($sesiVal === $sesi)>{{ $sesi }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Masa</label>
                        <input type="text" name="masa" class="form-control form-control-sm" placeholder="8:30 MLM - 9:30 MLM" value="{{ old('masa', $editJadual->masa ?? '') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Kelas</label>
                        <input type="text" name="nama_kelas" class="form-control form-control-sm" value="{{ old('nama_kelas', $editJadual->nama_kelas ?? '') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Pautan Program (Pilihan)</label>
                        @php($progId = old('program_id', $editJadual->program_id ?? ''))
                        <select name="program_id" class="form-select form-select-sm">
                            <option value="">-- Tiada --</option>
                            @foreach ($programs as $prog)
                                <option value="{{ $prog->id }}" @selected((string) $progId === (string) $prog->id)>{{ $prog->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tenaga Pengajar</label>
                        <input type="text" name="pengajar" class="form-control form-control-sm" value="{{ old('pengajar', $editJadual->pengajar ?? '') }}" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Mod</label>
                            @php($modVal = old('mod', $editJadual->mod ?? 'Bersemuka'))
                            <select name="mod" class="form-select form-select-sm" required>
                                <option value="Bersemuka" @selected($modVal === 'Bersemuka')>Bersemuka</option>
                                <option value="Online" @selected($modVal === 'Online')>Online</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Kekosongan</label>
                            <input type="number" name="kekosongan" min="0" max="100" class="form-control form-control-sm" value="{{ old('kekosongan', $editJadual->kekosongan ?? 4) }}" required>
                        </div>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="aktif" value="1" id="jadualAktif" @checked(old('aktif', $editJadual->aktif ?? true))>
                        <label class="form-check-label small" for="jadualAktif">Aktif di Laman</label>
                    </div>

                    <button type="submit" class="btn btn-emerald btn-sm w-100 rounded-1 py-2">
                        <i class="bi bi-save me-1"></i> {{ $editJadual ? 'Simpan Perubahan' : 'Tambah Slot' }}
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
                                <th class="py-3 ps-3">Hari & Masa</th>
                                <th class="py-3">Kelas & Pengajar</th>
                                <th class="py-3">Slot</th>
                                <th class="py-3 pe-3 text-end">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jaduals as $slot)
                                <tr>
                                    <td class="ps-3 text-nowrap">
                                        <div class="fw-bold text-emerald">{{ $slot->hari }} ({{ $slot->sesi }})</div>
                                        <div class="text-muted">{{ $slot->masa }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $slot->nama_kelas }}</div>
                                        <div class="text-muted">{{ $slot->pengajar }} &middot; {{ $slot->mod }}</div>
                                    </td>
                                    <td class="text-nowrap">
                                        @if ($slot->kekosongan > 0)
                                            <span class="badge bg-success-subtle text-success rounded-1">{{ $slot->kekosongan }} Kosong</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger rounded-1">Penuh</span>
                                        @endif
                                    </td>
                                    <td class="pe-3 text-end text-nowrap">
                                        <a href="{{ route('admin.jaduals.index', ['edit' => $slot->id]) }}" class="btn btn-sm btn-outline-emerald rounded-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.jaduals.destroy', $slot) }}" class="d-inline" onsubmit="return confirm('Padam slot jadual ini?')">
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
                                    <td colspan="4" class="text-center py-4 text-muted">Tiada jadual lagi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
