@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan statistik dan aktivitas rekam medis pasien')

@section('content')
    {{-- Kartu Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card p-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Total Pasien</div>
                    <h2 class="fw-bold mb-0">{{ $totalPasien }}</h2>
                    <small class="text-muted">Seluruh rekam medis</small>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card p-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Kunjungan Bulan Ini</div>
                    <h2 class="fw-bold mb-0">{{ $kunjunganBulanIni }}</h2>
                    <small class="text-muted">{{ now()->translatedFormat('F Y') }}</small>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-calendar2-check-fill"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card p-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Kunjungan Hari Ini</div>
                    <h2 class="fw-bold mb-0">{{ $kunjunganHariIni }}</h2>
                    <small class="text-muted">{{ now()->translatedFormat('d M Y') }}</small>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card p-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Dokter Bertugas</div>
                    <h2 class="fw-bold mb-0">{{ $totalDokter }}</h2>
                    <small class="text-muted">Dokter aktif tercatat</small>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Kunjungan Terbaru --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h6 class="fw-bold mb-0">Kunjungan Pasien Terbaru</h6>
                        <small class="text-muted">6 data rekam medis terakhir yang tercatat</small>
                    </div>
                    <a href="{{ route('rekam-medis.index') }}" class="btn btn-sm btn-teal rounded-pill px-3">
                        Kelola Semua <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Pasien</th>
                                    <th>Diagnosa</th>
                                    <th>Dokter</th>
                                    <th class="pe-4">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kunjunganTerbaru as $item)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-2">
                                                @if($item->gambar_url)
                                                    <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_pasien }}" class="patient-thumb">
                                                @endif
                                                <div>
                                                    <div class="fw-semibold">{{ $item->nama_pasien }}</div>
                                                    <small class="text-muted">{{ $item->kode_pasien }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="small text-secondary">{{ \Illuminate\Support\Str::limit($item->diagnosa, 55) }}</td>
                                        <td class="small fw-medium">{{ $item->dokter }}</td>
                                        <td class="pe-4 small text-muted text-nowrap">{{ $item->tanggal_kunjungan->translatedFormat('d M Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Belum ada data rekam medis.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Aksi Cepat & Ringkasan Dokter --}}
        <div class="col-lg-4 d-flex flex-column gap-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h6 class="fw-bold mb-0">Aksi Cepat</h6>
                </div>
                <div class="card-body p-4 d-grid gap-2">
                    <a href="{{ route('rekam-medis.create') }}" class="btn btn-teal fw-semibold py-2">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Data Rekam Medis
                    </a>
                    <a href="{{ route('rekam-medis.index') }}" class="btn btn-outline-secondary fw-semibold py-2">
                        <i class="bi bi-table me-1"></i> Lihat Tabel Data Pasien
                    </a>
                    <a href="{{ route('rekam-medis.export-pdf') }}" class="btn btn-outline-danger fw-semibold py-2">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Download Laporan PDF
                    </a>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 flex-grow-1">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h6 class="fw-bold mb-0">Dokter dengan Kunjungan Terbanyak</h6>
                </div>
                <div class="card-body p-4">
                    @forelse($dokterTeraktif as $row)
                        <div class="d-flex justify-content-between align-items-center py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <div class="small fw-medium text-dark text-truncate me-2">
                                <i class="bi bi-person-badge text-teal me-1"></i> {{ $row->dokter }}
                            </div>
                            <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3">
                                {{ $row->total_kunjungan }} pasien
                            </span>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Belum ada data dokter.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
