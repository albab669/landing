<div>
    {{-- Statistik Ringkas --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="bg-white border rounded-1 p-3 h-100">
                <div class="small text-muted mb-1">Jumlah Pendaftaran</div>
                <div class="fs-3 fw-bold text-emerald">{{ $this->statistik['jumlah_pendaftaran'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="bg-white border rounded-1 p-3 h-100">
                <div class="small text-muted mb-1">Permohonan Baharu</div>
                <div class="fs-3 fw-bold text-gold">{{ $this->statistik['pendaftaran_baharu'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="bg-white border rounded-1 p-3 h-100">
                <div class="small text-muted mb-1">Program Aktif</div>
                <div class="fs-3 fw-bold text-emerald">{{ $this->statistik['program_aktif'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="bg-white border rounded-1 p-3 h-100">
                <div class="small text-muted mb-1">Slot Jadual Aktif</div>
                <div class="fs-3 fw-bold text-emerald">{{ $this->statistik['slot_jadual'] }}</div>
            </div>
        </div>
    </div>

    @if ($mesejBerjaya !== '')
        <div class="alert alert-success alert-dismissible fade show rounded-1 small py-2 mb-4" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ $mesejBerjaya }}
            <button type="button" class="btn-close py-2" wire:click="$set('mesejBerjaya', '')" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Penapis & Carian --}}
    <div class="bg-white border rounded-1 p-3 mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-lg-7">
                <div class="d-flex flex-wrap gap-2">
                    @foreach (['semua' => 'Semua', 'baharu' => 'Baharu', 'dihubungi' => 'Dihubungi', 'disahkan' => 'Disahkan', 'batal' => 'Batal'] as $nilai => $label)
                        <button
                            type="button"
                            wire:key="status-{{ $nilai }}"
                            wire:click="setStatusFilter('{{ $nilai }}')"
                            class="btn btn-sm rounded-1 {{ $statusAktif === $nilai ? 'btn-emerald' : 'btn-outline-emerald' }}"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input
                        type="search"
                        wire:model.live.debounce.300ms="carian"
                        class="form-control border-start-0"
                        placeholder="Cari nama, no. rujukan, telefon atau emel..."
                    >
                </div>
            </div>
        </div>
    </div>

    {{-- Paparan Kad Mudah Alih (Mobile < md) --}}
    <div class="d-md-none d-flex flex-column gap-3" wire:loading.class="opacity-50">
        @forelse ($this->senaraiPendaftaran as $item)
            <div class="bg-white border rounded-1 p-3 shadow-sm" wire:key="mobile-pendaftaran-{{ $item->id }}">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <div class="fw-bold text-emerald small">{{ $item->no_rujukan }}</div>
                        <div class="fw-bold">{{ $item->nama_penuh }}</div>
                    </div>
                    <button
                        type="button"
                        wire:click="padamPendaftaran({{ $item->id }})"
                        wire:confirm="Padam rekod pendaftaran {{ $item->no_rujukan }}?"
                        class="btn btn-sm btn-outline-danger rounded-1"
                        title="Padam rekod"
                    >
                        <i class="bi bi-trash"></i>
                    </button>
                </div>

                <div class="small text-secondary mb-2">
                    <div><i class="bi bi-telephone me-1"></i>{{ $item->no_telefon }}</div>
                    <div><i class="bi bi-envelope me-1"></i>{{ $item->emel }}</div>
                    <div class="mt-1 fw-semibold text-dark">{{ $item->program?->nama ?? '-' }}</div>
                    <div>{{ $item->mod_pengajian }} &middot; RM{{ $item->yuran_bulanan }}/bln &middot; {{ $item->tahap_bacaan }}</div>
                    @if ($item->catatan)
                        <div class="fst-italic text-muted mt-1">"{{ $item->catatan }}"</div>
                    @endif
                </div>

                <div class="pt-2 border-top d-flex align-items-center justify-content-between gap-2">
                    <span class="small text-muted">{{ $item->created_at?->format('d/m/Y H:i') }}</span>
                    <select
                        class="form-select form-select-sm w-auto"
                        aria-label="Status pendaftaran {{ $item->no_rujukan }}"
                        wire:change="kemaskiniStatus({{ $item->id }}, $event.target.value)"
                    >
                        <option value="baharu" @selected($item->status === 'baharu')>Baharu</option>
                        <option value="dihubungi" @selected($item->status === 'dihubungi')>Dihubungi</option>
                        <option value="disahkan" @selected($item->status === 'disahkan')>Disahkan</option>
                        <option value="batal" @selected($item->status === 'batal')>Batal</option>
                    </select>
                </div>
            </div>
        @empty
            <div class="bg-white border rounded-1 p-4 text-center text-secondary small">
                <i class="bi bi-inbox fs-2 d-block mb-2 text-muted"></i>
                Belum ada rekod pendaftaran untuk paparan ini.
            </div>
        @endforelse
    </div>

    {{-- Jadual Senarai Pendaftaran (Desktop >= md) --}}
    <div class="card border rounded-1 overflow-hidden shadow-sm d-none d-md-block">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-emerald text-white">
                    <tr>
                        <th scope="col" class="py-3 ps-3">No. Rujukan</th>
                        <th scope="col" class="py-3">Pelajar / Waris</th>
                        <th scope="col" class="py-3">Program & Mod</th>
                        <th scope="col" class="py-3">Tahap & Umur</th>
                        <th scope="col" class="py-3">Status</th>
                        <th scope="col" class="py-3 pe-3 text-end">Tindakan</th>
                    </tr>
                </thead>
                <tbody wire:loading.class="opacity-50">
                    @forelse ($this->senaraiPendaftaran as $item)
                        <tr wire:key="pendaftaran-{{ $item->id }}">
                            <td class="ps-3 text-nowrap">
                                <div class="fw-bold text-emerald small">{{ $item->no_rujukan }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ $item->created_at?->format('d/m/Y H:i') }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $item->nama_penuh }}</div>
                                <div class="small text-secondary">{{ $item->no_telefon }} &middot; {{ $item->emel }}</div>
                                @if ($item->catatan)
                                    <div class="small text-muted fst-italic mt-1">"{{ $item->catatan }}"</div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold small">{{ $item->program?->nama ?? '-' }}</div>
                                <span class="badge rounded-1 {{ $item->mod_pengajian === 'Bersemuka' ? 'bg-emerald-soft text-emerald' : 'bg-gold-soft text-dark' }}">
                                    {{ $item->mod_pengajian }}
                                </span>
                                <span class="small text-muted ms-1">RM{{ $item->yuran_bulanan }}/bln</span>
                            </td>
                            <td class="small">
                                <div>{{ $item->kategori_umur }}</div>
                                <div class="text-muted">{{ $item->tahap_bacaan }}</div>
                            </td>
                            <td style="min-width: 145px;">
                                <select
                                    class="form-select form-select-sm"
                                    aria-label="Status pendaftaran {{ $item->no_rujukan }}"
                                    wire:change="kemaskiniStatus({{ $item->id }}, $event.target.value)"
                                >
                                    <option value="baharu" @selected($item->status === 'baharu')>Baharu</option>
                                    <option value="dihubungi" @selected($item->status === 'dihubungi')>Dihubungi</option>
                                    <option value="disahkan" @selected($item->status === 'disahkan')>Disahkan</option>
                                    <option value="batal" @selected($item->status === 'batal')>Batal</option>
                                </select>
                            </td>
                            <td class="pe-3 text-end">
                                <button
                                    type="button"
                                    wire:click="padamPendaftaran({{ $item->id }})"
                                    wire:confirm="Padam rekod pendaftaran {{ $item->no_rujukan }}?"
                                    class="btn btn-sm btn-outline-danger rounded-1"
                                    title="Padam rekod"
                                >
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-secondary">
                                <i class="bi bi-inbox fs-2 d-block mb-2 text-muted"></i>
                                Belum ada rekod pendaftaran untuk paparan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
