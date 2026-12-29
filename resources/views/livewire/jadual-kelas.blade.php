<div>
    {{-- Filter Hari & Sesi --}}
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div class="d-flex flex-wrap gap-2">
            @foreach ($this->senaraiHari as $hari)
                <button
                    type="button"
                    wire:key="hari-{{ $hari }}"
                    wire:click="setHari('{{ $hari }}')"
                    class="btn btn-sm rounded-1 px-3 {{ $hariAktif === $hari ? 'btn-emerald' : 'btn-outline-emerald' }}"
                >
                    {{ $hari }}
                </button>
            @endforeach
        </div>

        <div class="btn-group" role="group" aria-label="Tapis mengikut sesi">
            @foreach ($this->senaraiSesi as $sesi)
                <button
                    type="button"
                    wire:key="sesi-{{ $sesi }}"
                    wire:click="setSesi('{{ $sesi }}')"
                    class="btn btn-sm {{ $sesiAktif === $sesi ? 'btn-emerald' : 'btn-outline-secondary' }}"
                >
                    {{ $sesi }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- Jadual Table --}}
    <div class="card border-0 shadow-sm rounded-1 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-emerald text-white">
                    <tr>
                        <th scope="col" class="py-3 ps-4">Hari & Sesi</th>
                        <th scope="col" class="py-3">Masa</th>
                        <th scope="col" class="py-3">Program Pengajian</th>
                        <th scope="col" class="py-3">Tenaga Pengajar</th>
                        <th scope="col" class="py-3">Mod</th>
                        <th scope="col" class="py-3 pe-4 text-end">Status Slot</th>
                    </tr>
                </thead>
                <tbody wire:loading.class="opacity-50">
                    @forelse ($this->jadualDitapis as $index => $slot)
                        <tr wire:key="slot-{{ $slot['hari'] }}-{{ $index }}">
                            <td class="ps-4">
                                <div class="fw-bold text-emerald">{{ $slot['hari'] }}</div>
                                <span class="badge bg-light text-secondary border">{{ $slot['sesi'] }}</span>
                            </td>
                            <td class="small fw-semibold text-nowrap">{{ $slot['masa'] }}</td>
                            <td class="fw-semibold">{{ $slot['program'] }}</td>
                            <td class="small text-secondary">{{ $slot['pengajar'] }}</td>
                            <td>
                                <span class="badge rounded-1 {{ $slot['mod'] === 'Bersemuka' ? 'bg-emerald-soft text-emerald' : 'bg-gold-soft text-dark' }}">
                                    <i class="bi {{ $slot['mod'] === 'Bersemuka' ? 'bi-building' : 'bi-camera-video' }} me-1"></i>{{ $slot['mod'] }}
                                </span>
                            </td>
                            <td class="pe-4 text-end text-nowrap">
                                @if ($slot['kekosongan'] > 0)
                                    <span class="badge bg-success-subtle text-success rounded-1 px-3 py-2">
                                        {{ $slot['kekosongan'] }} Kekosongan
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger rounded-1 px-3 py-2">
                                        Penuh
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-secondary">
                                <i class="bi bi-calendar-x fs-2 d-block mb-2 text-muted"></i>
                                Tiada kelas dijadualkan untuk pilihan hari dan sesi ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
