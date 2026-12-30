@extends('layouts.admin')

@section('admin_title', 'Soalan Lazim (FAQ)')

@section('admin_badge')
    <i class="bi bi-question-circle text-gold"></i>
    <span>Modul Soalan Lazim</span>
@endsection

@section('admin_heading', 'Pengurusan Soalan Lazim (FAQ)')

@section('admin_subheading', 'Urus soalan dan jawapan lazim mengenai sesi penilaian percuma, yuran, kelas online, serta jadual ganti.')

@section('admin_hero_right')
    <div class="d-inline-flex flex-wrap align-items-center justify-content-lg-end gap-2">
        <div class="hero-card rounded-1 px-3 py-2 text-start">
            <div class="small text-white-50" style="font-size: 0.72rem;">FAQ Aktif</div>
            <div class="fw-bold text-gold fs-5 lh-1">{{ $faqs->where('aktif', true)->count() }} Soalan</div>
        </div>
        <a href="{{ route('home') }}#soalan-lazim" target="_blank" class="btn btn-gold btn-sm rounded-1 px-3 py-2">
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
                        {{ $editFaq ? 'Sunting FAQ' : 'Tambah FAQ Baharu' }}
                    </h2>
                    @if ($editFaq)
                        <a href="{{ route('admin.faqs.index') }}" class="btn btn-sm btn-outline-secondary rounded-1">Batal</a>
                    @endif
                </div>

                <form method="POST" action="{{ $editFaq ? route('admin.faqs.update', $editFaq) : route('admin.faqs.store') }}">
                    @csrf
                    @if ($editFaq)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Soalan</label>
                        <input type="text" name="soalan" class="form-control form-control-sm" value="{{ old('soalan', $editFaq->soalan ?? '') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Jawapan</label>
                        <textarea name="jawapan" rows="4" class="form-control form-control-sm" required>{{ old('jawapan', $editFaq->jawapan ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Susunan</label>
                        <input type="number" name="susunan" min="0" class="form-control form-control-sm" value="{{ old('susunan', $editFaq->susunan ?? 0) }}">
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="aktif" value="1" id="faqAktif" @checked(old('aktif', $editFaq->aktif ?? true))>
                        <label class="form-check-label small" for="faqAktif">Aktif di Laman</label>
                    </div>

                    <button type="submit" class="btn btn-emerald btn-sm w-100 rounded-1 py-2">
                        <i class="bi bi-save me-1"></i> {{ $editFaq ? 'Simpan Perubahan' : 'Tambah FAQ' }}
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
                                <th class="py-3 ps-3">Soalan & Jawapan</th>
                                <th class="py-3">Status</th>
                                <th class="py-3 pe-3 text-end">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($faqs as $faq)
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-bold">{{ $faq->soalan }}</div>
                                        <div class="text-secondary mt-1">{{ Str::limit($faq->jawapan, 160) }}</div>
                                    </td>
                                    <td>
                                        <span class="badge rounded-1 {{ $faq->aktif ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                            {{ $faq->aktif ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                    <td class="pe-3 text-end text-nowrap">
                                        <a href="{{ route('admin.faqs.index', ['edit' => $faq->id]) }}" class="btn btn-sm btn-outline-emerald rounded-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" class="d-inline" onsubmit="return confirm('Padam soalan ini?')">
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
                                    <td colspan="3" class="text-center py-4 text-muted">Tiada soalan lazim lagi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
