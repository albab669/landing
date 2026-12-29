<div class="bg-white text-dark rounded-1 p-4 p-md-5 shadow-lg">
    @if ($berjayaDihantar)
        <div class="text-center py-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-1 bg-emerald-soft text-emerald mb-3" style="width: 72px; height: 72px;">
                <i class="bi bi-check-lg display-5"></i>
            </div>

            <h3 class="fw-bold text-emerald mb-2">Pendaftaran Berjaya Diterima!</h3>
            <p class="text-secondary mb-4">
                Terima kasih, <strong>{{ $namaPenuh }}</strong>. Permohonan anda untuk program <strong>{{ $namaProgramDisahkan }}</strong> telah direkodkan.
            </p>

            <div class="bg-ivory border rounded-1 p-3 mb-4 d-inline-block text-start" style="min-width: 280px;">
                <div class="small text-muted">Nombor Rujukan Pendaftaran</div>
                <div class="fs-4 fw-bold text-emerald">{{ $noRujukan }}</div>
                <div class="small text-secondary mt-1">
                    Penyelaras kami akan menghubungi nombor <strong>{{ $noTelefon }}</strong> melalui WhatsApp untuk menetapkan slot penilaian percuma.
                </div>
            </div>

            <div class="d-flex justify-content-center gap-2">
                <button type="button" wire:click="daftarBaru" class="btn btn-outline-emerald rounded-1 px-4">
                    <i class="bi bi-plus-circle me-1"></i> Daftar Pelajar Lain
                </button>
            </div>
        </div>
    @else
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h3 class="h4 fw-bold text-emerald mb-1">Borang Pendaftaran & Penilaian</h3>
                <p class="text-secondary small mb-0">Lengkapkan maklumat di bawah. Tiada bayaran diperlukan semasa pendaftaran awal.</p>
            </div>
        </div>

        <form wire:submit="hantarPendaftaran" novalidate>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="namaPenuh" class="form-label small fw-semibold">Nama Penuh Pelajar / Waris <span class="text-danger">*</span></label>
                    <input
                        id="namaPenuh"
                        type="text"
                        wire:model="namaPenuh"
                        class="form-control @error('namaPenuh') is-invalid @enderror"
                        placeholder="Contoh: Ahmad Syafiq Bin Abdullah"
                    >
                    @error('namaPenuh')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="noTelefon" class="form-label small fw-semibold">No. Telefon (WhatsApp) <span class="text-danger">*</span></label>
                    <input
                        id="noTelefon"
                        type="tel"
                        wire:model="noTelefon"
                        class="form-control @error('noTelefon') is-invalid @enderror"
                        placeholder="Contoh: 012-3456789"
                    >
                    @error('noTelefon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="emel" class="form-label small fw-semibold">Alamat Emel <span class="text-danger">*</span></label>
                    <input
                        id="emel"
                        type="email"
                        wire:model="emel"
                        class="form-control @error('emel') is-invalid @enderror"
                        placeholder="contoh@emel.com"
                    >
                    @error('emel')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="kategoriUmur" class="form-label small fw-semibold">Kategori Umur</label>
                    <select id="kategoriUmur" wire:model="kategoriUmur" class="form-select">
                        <option value="Kanak-Kanak (5 - 12 Tahun)">Kanak-Kanak (5 - 12 Tahun)</option>
                        <option value="Remaja (13 - 17 Tahun)">Remaja (13 - 17 Tahun)</option>
                        <option value="Dewasa (18+ Tahun)">Dewasa (18+ Tahun)</option>
                    </select>
                </div>

                <div class="col-12">
                    <label for="programSlug" class="form-label small fw-semibold">Pilihan Program Pengajian <span class="text-danger">*</span></label>
                    <select id="programSlug" wire:model.live="programSlug" class="form-select @error('programSlug') is-invalid @enderror">
                        @foreach ($this->senaraiProgram as $program)
                            <option value="{{ $program['slug'] }}" wire:key="opt-{{ $program['slug'] }}">
                                {{ $program['nama'] }} (RM{{ $program['yuran'] }}/bulan)
                            </option>
                        @endforeach
                    </select>
                    @error('programSlug')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="modPengajian" class="form-label small fw-semibold">Mod Pengajian Pilihan</label>
                    <select id="modPengajian" wire:model="modPengajian" class="form-select">
                        <option value="Bersemuka">Bersemuka di Pusat Pengajian</option>
                        <option value="Online">Online (Google Meet / Zoom)</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="tahapBacaan" class="form-label small fw-semibold">Tahap Bacaan Semasa</label>
                    <select id="tahapBacaan" wire:model="tahapBacaan" class="form-select">
                        <option value="Asas / Iqra'">Asas / Iqra' (Baru Bermula)</option>
                        <option value="Boleh Membaca (Perlu Tajwid)">Boleh Membaca (Perlu Pemantapan Tajwid)</option>
                        <option value="Lancar (Talaqqi / Hafazan)">Lancar (Sedia Untuk Talaqqi / Hafazan)</option>
                    </select>
                </div>

                <div class="col-12">
                    <label for="catatan" class="form-label small fw-semibold">Catatan Tambahan (Pilihan)</label>
                    <textarea
                        id="catatan"
                        rows="2"
                        wire:model="catatan"
                        class="form-control"
                        placeholder="Nyatakan masa pilihan atau sebarang keperluan khas pelajar..."
                    ></textarea>
                </div>

                @if ($this->programDipilih)
                    <div class="col-12">
                        <div class="bg-emerald-soft rounded-1 p-3 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small text-muted">Anggaran Yuran Bulanan</div>
                                <div class="fw-bold text-emerald">{{ $this->programDipilih['nama'] }}</div>
                            </div>
                            <div class="text-end">
                                <span class="fs-4 fw-bold text-emerald">RM{{ $this->programDipilih['yuran'] }}</span>
                                <span class="small text-muted d-block">{{ $this->programDipilih['kekerapan'] }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-emerald btn-lg w-100 rounded-1" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="hantarPendaftaran">
                            <i class="bi bi-send-check me-2"></i>Hantar Permohonan Pendaftaran
                        </span>
                        <span wire:loading wire:target="hantarPendaftaran">
                            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            Menghantar...
                        </span>
                    </button>
                </div>
            </div>
        </form>
    @endif
</div>
