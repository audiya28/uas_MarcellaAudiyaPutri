@extends('layouts.public')

@section('title', 'Data Rekam Medis — MedCare')

@section('content')
    {{-- Header Halaman Data Rekam Medis --}}
    <section class="hero-section py-5 mb-5">
        <div class="container py-lg-2 position-relative" style="z-index: 1;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-2 mb-2 fw-medium">
                        <i class="bi bi-clipboard2-pulse-fill me-1"></i> Direktori Pasien Klinik
                    </span>
                    <h1 class="h2 fw-bold mb-1">Data Rekam Medis Pasien</h1>
                    <p class="text-white text-opacity-85 mb-0">
                        Cari dan lihat riwayat kunjungan pasien, diagnosa klinis, serta dokter pemeriksa.
                    </p>
                </div>
                <a href="{{ route('home') }}" class="btn btn-light text-teal fw-semibold rounded-pill px-4 align-self-start align-self-md-center">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>

    {{-- Pencarian & Daftar Rekam Medis --}}
    <section class="pb-5">
        <div class="container">
            {{-- Form Pencarian Sederhana --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-3 p-md-4">
                    <form action="{{ route('public.rekam-medis') }}" method="GET" class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <div class="input-group">
                                <span class="input-group-text border-end-0">
                                    <i class="bi bi-search text-muted"></i>
                                </span>
                                <input type="text"
                                       name="q"
                                       value="{{ $search }}"
                                       class="form-control border-start-0"
                                       placeholder="Cari nama pasien, diagnosa, atau dokter...">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select name="dokter" class="form-select">
                                <option value="">-- Semua Dokter --</option>
                                @foreach($daftarDokter as $dokterItem)
                                    <option value="{{ $dokterItem }}" {{ $selectedDokter === $dokterItem ? 'selected' : '' }}>
                                        {{ $dokterItem }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-teal flex-grow-1 fw-semibold">
                                <i class="bi bi-funnel me-1"></i> Cari
                            </button>
                            @if($search !== '' || $selectedDokter !== '')
                                <a href="{{ route('public.rekam-medis') }}" class="btn btn-outline-secondary">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Grid Card Rekam Medis --}}
            @if($rekamMedis->count() > 0)
                <div class="row g-4">
                    @foreach($rekamMedis as $item)
                        <div class="col-md-6 col-lg-4">
                            <div class="record-card h-100 d-flex flex-column p-4">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    @if($item->gambar_url)
                                        <img src="{{ $item->gambar_url }}"
                                             alt="Foto {{ $item->nama_pasien }}"
                                             class="patient-avatar-lg">
                                    @endif

                                    <div class="min-w-0">
                                        <span class="badge bg-info bg-opacity-10 text-info mb-1">
                                            {{ $item->kode_pasien }}
                                        </span>
                                        <h5 class="fw-bold mb-0 text-truncate" title="{{ $item->nama_pasien }}">
                                            {{ $item->nama_pasien }}
                                        </h5>
                                    </div>
                                </div>

                                <div class="mb-3 flex-grow-1">
                                    <div class="small text-muted fw-semibold mb-1">
                                        <i class="bi bi-clipboard2-pulse text-teal me-1"></i> Diagnosa
                                    </div>
                                    <p class="text-secondary small mb-0">
                                        {{ \Illuminate\Support\Str::limit($item->diagnosa, 120) }}
                                    </p>
                                </div>

                                <div class="pt-3 border-top d-flex flex-column gap-2 small">
                                    <div class="d-flex align-items-center text-dark">
                                        <i class="bi bi-person-badge text-teal me-2"></i>
                                        <span class="fw-medium">{{ $item->dokter }}</span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between text-muted">
                                        <span>
                                            <i class="bi bi-calendar-event me-1"></i>
                                            {{ $item->tanggal_kunjungan->translatedFormat('d M Y') }}
                                        </span>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary rounded-pill px-3"
                                                data-bs-toggle="modal"
                                                data-bs-target="#publicDetailModal"
                                                data-kode="{{ $item->kode_pasien }}"
                                                data-nama="{{ $item->nama_pasien }}"
                                                data-diagnosa="{{ $item->diagnosa }}"
                                                data-dokter="{{ $item->dokter }}"
                                                data-tanggal="{{ $item->tanggal_kunjungan->translatedFormat('d F Y') }}"
                                                data-gambar="{{ $item->gambar_url ?? '' }}">
                                            Lihat Detail
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($rekamMedis->hasPages())
                    <div class="mt-4 d-flex justify-content-center">
                        {{ $rekamMedis->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @else
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-folder-x display-4 text-muted mb-3 d-block"></i>
                        <h5 class="fw-bold">Data Rekam Medis Tidak Ditemukan</h5>
                        <p class="text-muted mb-3">Tidak ada data pasien yang cocok dengan kata kunci pencarian Anda.</p>
                        <a href="{{ route('public.rekam-medis') }}" class="btn btn-teal rounded-pill px-4">
                            Tampilkan Semua Data
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Modal Detail Publik --}}
    <div class="modal fade" id="publicDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Detail Rekam Medis</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <img id="modalPasienImg" src="" alt="Foto Pasien" class="patient-avatar-lg d-none">
                        <div>
                            <span id="modalPasienKode" class="badge bg-info bg-opacity-10 text-info mb-1"></span>
                            <h5 id="modalPasienNama" class="fw-bold mb-0"></h5>
                        </div>
                    </div>

                    <div class="surface-box rounded-3 p-3 mb-3">
                        <div class="small text-muted fw-semibold mb-1">Diagnosa</div>
                        <p id="modalPasienDiagnosa" class="mb-0 text-dark"></p>
                    </div>

                    <div class="row g-2 small">
                        <div class="col-6">
                            <div class="surface-box rounded-3 p-2 px-3">
                                <div class="text-muted">Dokter Pemeriksa</div>
                                <div id="modalPasienDokter" class="fw-semibold text-dark"></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="surface-box rounded-3 p-2 px-3">
                                <div class="text-muted">Tanggal Kunjungan</div>
                                <div id="modalPasienTanggal" class="fw-semibold text-dark"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const detailModal = document.getElementById('publicDetailModal');
        if (!detailModal) return;

        detailModal.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;

            document.getElementById('modalPasienKode').textContent = btn.getAttribute('data-kode');
            document.getElementById('modalPasienNama').textContent = btn.getAttribute('data-nama');
            document.getElementById('modalPasienDiagnosa').textContent = btn.getAttribute('data-diagnosa');
            document.getElementById('modalPasienDokter').textContent = btn.getAttribute('data-dokter');
            document.getElementById('modalPasienTanggal').textContent = btn.getAttribute('data-tanggal');

            const imgEl = document.getElementById('modalPasienImg');
            const imgUrl = btn.getAttribute('data-gambar');

            if (imgUrl) {
                imgEl.src = imgUrl;
                imgEl.classList.remove('d-none');
            } else {
                imgEl.src = '';
                imgEl.classList.add('d-none');
            }
        });
    });
</script>
@endpush
