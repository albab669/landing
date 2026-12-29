<div>
    {{-- Filter Controls --}}
    <div class="bg-ivory rounded-1 p-3 p-md-4 mb-4 border">
        <div class="row g-3 align-items-center">
            <div class="col-lg-6">
                <div class="d-flex flex-wrap gap-2" role="group" aria-label="Tapis mengikut kategori">
                    @foreach ($this->senaraiKategori as $kategori)
                        <button
                            type="button"
                            wire:key="kat-{{ $kategori }}"
                            wire:click="setKategori('{{ $kategori }}')"
                            class="btn btn-sm rounded-1 px-3 {{ $kategoriAktif === $kategori ? 'btn-emerald' : 'btn-outline-emerald' }}"
                        >
                            {{ $kategori }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="col-md-5 col-lg-3">
                <div class="btn-group w-100" role="group" aria-label="Tapis mengikut mod">
                    @foreach (['Semua', 'Bersemuka', 'Online'] as $mod)
                        <button
                            type="button"
                            wire:key="mod-{{ $mod }}"
                            wire:click="setMod('{{ $mod }}')"
                            class="btn btn-sm {{ $modAktif === $mod ? 'btn-emerald' : 'btn-outline-secondary' }}"
                        >
                            {{ $mod }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="col-md-7 col-lg-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input
                        type="search"
                        wire:model.live.debounce.300ms="carian"
                        class="form-control border-start-0"
                        placeholder="Cari program..."
                        aria-label="Cari program pengajian"
                    >
                </div>
            </div>
        </div>
    </div>

    {{-- Program Grid --}}
    @if (count($this->programsDitapis) === 0)
        <div class="text-center py-5 bg-ivory rounded-1 border">
            <i class="bi bi-journal-x fs-1 text-muted mb-2 d-block"></i>
            <h3 class="h5 fw-bold mb-2">Tiada program ditemui</h3>
            <p class="text-secondary small mb-3">Cuba tukar kategori, mod pengajian, atau kata kunci carian anda.</p>
            <button type="button" wire:click="resetPenapis" class="btn btn-sm btn-emerald rounded-1 px-4">
                Set Semula Penapis
            </button>
        </div>
    @else
        <div class="row g-4" wire:loading.class="opacity-50">
            @foreach ($this->programsDitapis as $program)
                <div class="col-md-6 col-lg-4" wire:key="program-{{ $program['slug'] }}">
                    <div class="program-card p-4 h-100 d-flex flex-column position-relative">
                        @if ($program['popular'])
                            <span class="badge bg-gold-soft text-emerald position-absolute top-0 end-0 m-3 rounded-1 px-3 py-2 fw-bold">
                                <i class="bi bi-star-fill text-gold me-1"></i> Pilihan Ramai
                            </span>
                        @endif

                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="icon-box bg-emerald-soft text-emerald flex-shrink-0">
                                <i class="bi {{ $program['ikon'] }}"></i>
                            </div>
                            <div>
                                <span class="badge bg-light text-emerald border rounded-1 mb-1">{{ $program['kategori'] }}</span>
                                <div class="small text-muted">{{ $program['tahap'] }}</div>
                            </div>
                        </div>

                        <h3 class="h5 fw-bold mb-2">{{ $program['nama'] }}</h3>
                        <p class="text-secondary small mb-3">{{ $program['ringkasan'] }}</p>

                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach ($program['mod'] as $modItem)
                                <span class="badge rounded-1 {{ $modItem === 'Bersemuka' ? 'bg-emerald-soft text-emerald' : 'bg-gold-soft text-dark' }}">
                                    <i class="bi {{ $modItem === 'Bersemuka' ? 'bi-building' : 'bi-camera-video' }} me-1"></i>{{ $modItem }}
                                </span>
                            @endforeach
                        </div>

                        <ul class="list-unstyled small text-secondary d-flex flex-column gap-2 mb-4 flex-grow-1">
                            @foreach ($program['sorotan'] as $sorotan)
                                <li class="d-flex align-items-start gap-2">
                                    <i class="bi bi-check-circle-fill text-emerald mt-1"></i>
                                    <span>{{ $sorotan }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="pt-3 border-top">
                            <div class="d-flex align-items-baseline justify-content-between mb-3">
                                <div>
                                    <span class="fs-4 fw-bold text-emerald">RM{{ $program['yuran'] }}</span>
                                    <span class="small text-muted">/ bulan</span>
                                </div>
                                <div class="text-end small text-muted">
                                    <div>{{ $program['kekerapan'] }}</div>
                                    <div>{{ $program['tempoh'] }}</div>
                                </div>
                            </div>

                            <button
                                type="button"
                                wire:click="pilihProgram('{{ $program['slug'] }}')"
                                class="btn btn-emerald w-100 rounded-1"
                            >
                                <i class="bi bi-arrow-right-circle me-1"></i> Daftar Program Ini
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
