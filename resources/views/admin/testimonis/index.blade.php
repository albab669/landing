@extends('layouts.admin')

@section('admin_title', 'Testimoni')

@section('admin_badge')
    <i class="bi bi-chat-heart text-gold"></i>
    <span>Modul Testimoni</span>
@endsection

@section('admin_heading', 'Pengurusan Testimoni Pelajar & Ibu Bapa')

@section('admin_subheading', 'Tambah, sunting, atau kawal paparan maklum balas dan ulasan bintang daripada ibu bapa serta pelajar.')

@section('admin_hero_right')
    <div class="d-inline-flex flex-wrap align-items-center justify-content-lg-end gap-2">
        <div class="hero-card rounded-1 px-3 py-2 text-start">
            <div class="small text-white-50" style="font-size: 0.72rem;">Testimoni Aktif</div>
            <div class="fw-bold text-gold fs-5 lh-1">{{ $testimonis->where('aktif', true)->count() }} Ulasan</div>
        </div>
        <a href="{{ route('home') }}#testimoni" target="_blank" class="btn btn-gold btn-sm rounded-1 px-3 py-2">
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
                        {{ $editTestimoni ? 'Sunting Testimoni' : 'Tambah Testimoni' }}
                    </h2>
                    @if ($editTestimoni)
                        <a href="{{ route('admin.testimonis.index') }}" class="btn btn-sm btn-outline-secondary rounded-1">Batal</a>
                    @endif
                </div>

                <form method="POST" action="{{ $editTestimoni ? route('admin.testimonis.update', $editTestimoni) : route('admin.testimonis.store') }}">
                    @csrf
                    @if ($editTestimoni)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama</label>
                        <input type="text" name="nama" class="form-control form-control-sm" value="{{ old('nama', $editTestimoni->nama ?? '') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Peranan</label>
                        <input type="text" name="peranan" class="form-control form-control-sm" placeholder="Ibu Pelajar / Pelajar Dewasa" value="{{ old('peranan', $editTestimoni->peranan ?? '') }}" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-8">
                            <label class="form-label small fw-semibold">Program Disertai</label>
                            <input type="text" name="program" class="form-control form-control-sm" value="{{ old('program', $editTestimoni->program ?? '') }}" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Bintang</label>
                            <select name="bintang" class="form-select form-select-sm">
                                @for ($b = 5; $b >= 1; $b--)
                                    <option value="{{ $b }}" @selected((int) old('bintang', $editTestimoni->bintang ?? 5) === $b)>{{ $b }} Bintang</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ulasan</label>
                        <textarea name="ulasan" rows="4" class="form-control form-control-sm" required>{{ old('ulasan', $editTestimoni->ulasan ?? '') }}</textarea>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="aktif" value="1" id="testimoniAktif" @checked(old('aktif', $editTestimoni->aktif ?? true))>
                        <label class="form-check-label small" for="testimoniAktif">Aktif di Laman</label>
                    </div>

                    <button type="submit" class="btn btn-emerald btn-sm w-100 rounded-1 py-2">
                        <i class="bi bi-save me-1"></i> {{ $editTestimoni ? 'Simpan Perubahan' : 'Tambah Testimoni' }}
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
                                <th class="py-3 ps-3">Pemberi Testimoni</th>
                                <th class="py-3">Ulasan</th>
                                <th class="py-3">Status</th>
                                <th class="py-3 pe-3 text-end">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($testimonis as $item)
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-bold">{{ $item->nama }}</div>
                                        <div class="text-muted">{{ $item->peranan }}</div>
                                        <span class="badge bg-emerald-soft text-emerald rounded-1 mt-1">{{ $item->program }}</span>
                                    </td>
                                    <td style="max-width: 340px;">
                                        <div class="text-gold mb-1">{{ str_repeat('★', $item->bintang) }}</div>
                                        <div class="text-secondary">{{ Str::limit($item->ulasan, 140) }}</div>
                                    </td>
                                    <td>
                                        <span class="badge rounded-1 {{ $item->aktif ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                            {{ $item->aktif ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                    <td class="pe-3 text-end text-nowrap">
                                        <a href="{{ route('admin.testimonis.index', ['edit' => $item->id]) }}" class="btn btn-sm btn-outline-emerald rounded-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.testimonis.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Padam testimoni ini?')">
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
                                    <td colspan="4" class="text-center py-4 text-muted">Tiada testimoni lagi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
