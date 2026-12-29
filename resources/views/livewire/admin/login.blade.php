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

        <form wire:submit="logMasuk" novalidate>
            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold">Alamat Emel</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input
                        id="email"
                        type="email"
                        wire:model="email"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="admin@alhidayahquran.my"
                        autocomplete="username"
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
                        type="password"
                        wire:model="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan kata laluan"
                        autocomplete="current-password"
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-check mb-4">
                <input
                    id="ingatSaya"
                    type="checkbox"
                    wire:model="ingatSaya"
                    class="form-check-input"
                >
                <label class="form-check-label small text-secondary" for="ingatSaya">
                    Ingat sesi log masuk saya
                </label>
            </div>

            <button type="submit" class="btn btn-emerald w-100 py-2 rounded-1" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="logMasuk">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Log Masuk
                </span>
                <span wire:loading wire:target="logMasuk">
                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                    Mengesahkan...
                </span>
            </button>
        </form>
    </div>
</div>
