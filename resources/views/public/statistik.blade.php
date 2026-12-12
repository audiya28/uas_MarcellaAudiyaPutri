@extends('layouts.public')

@section('title', 'Statistik Rekam Medis — MedCare')

@section('content')
    {{-- Header Halaman Statistik --}}
    <section class="hero-section py-5 mb-5">
        <div class="container py-lg-2 position-relative" style="z-index: 1;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-2 mb-2 fw-medium">
                        <i class="bi bi-bar-chart-line-fill me-1"></i> Statistik Layanan Klinik
                    </span>
                    <h1 class="h2 fw-bold mb-1">Statistik Data Rekam Medis Pasien</h1>
                    <p class="text-white text-opacity-85 mb-0">
                        Ringkasan jumlah pasien, tren kunjungan bulanan, serta distribusi kunjungan per dokter.
                    </p>
                </div>
                <a href="{{ route('home') }}" class="btn btn-light text-teal fw-semibold rounded-pill px-4 align-self-start align-self-md-center">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>

    <div class="container pb-5">
        {{-- Kartu Ringkasan Statistik --}}
        <div class="row g-3 mb-5">
            <div class="col-6 col-lg-3">
                <div class="stat-card p-3 p-md-4 h-100 d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Rekam Medis</div>
                        <div class="fs-3 fw-bold mb-0">{{ $stats['total_pasien'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card p-3 p-md-4 h-100 d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-calendar2-check-fill"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Kunjungan Bulan Ini</div>
                        <div class="fs-3 fw-bold mb-0">{{ $stats['kunjungan_bulan_ini'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card p-3 p-md-4 h-100 d-flex align-items-center gap-3">
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Kunjungan Hari Ini</div>
                        <div class="fs-3 fw-bold mb-0">{{ $stats['kunjungan_hari_ini'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card p-3 p-md-4 h-100 d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Dokter Pemeriksa</div>
                        <div class="fs-3 fw-bold mb-0">{{ $stats['total_dokter'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            {{-- Distribusi Kunjungan Per Dokter --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-person-badge text-teal me-2"></i>Kunjungan per Dokter
                        </h5>
                        <small class="text-muted">Jumlah pasien yang ditangani oleh masing-masing dokter</small>
                    </div>
                    <div class="card-body p-4">
                        @php
                            $maxDokter = max(1, (int) ($statistikDokter->max('total_kunjungan') ?? 1));
                        @endphp

                        @forelse($statistikDokter as $row)
                            @php
                                $persen = (int) round(($row->total_kunjungan / $maxDokter) * 100);
                            @endphp
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1 small">
                                    <span class="fw-semibold text-dark">{{ $row->dokter }}</span>
                                    <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3">
                                        {{ $row->total_kunjungan }} pasien
                                    </span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar"
                                         role="progressbar"
                                         style="width: {{ $persen }}%; background-color: var(--med-primary);"
                                         aria-valuenow="{{ $persen }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted mb-0">Belum ada data kunjungan dokter.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Rekap Kunjungan Bulanan --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-calendar3 text-teal me-2"></i>Rekap Kunjungan Bulanan
                        </h5>
                        <small class="text-muted">Distribusi kunjungan pasien berdasarkan bulan</small>
                    </div>
                    <div class="card-body p-4">
                        @if($statistikBulanan->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Bulan Kunjungan</th>
                                            <th class="text-end">Jumlah Pasien</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($statistikBulanan as $bulanRow)
                                            <tr>
                                                <td class="fw-medium">{{ $bulanRow['bulan'] }}</td>
                                                <td class="text-end">
                                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">
                                                        {{ $bulanRow['total'] }} kunjungan
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted mb-0">Belum ada data kunjungan bulanan.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- 5 Kunjungan Terbaru --}}
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0">5 Kunjungan Terbaru</h5>
                    <small class="text-muted">Catatan kunjungan pasien paling mutakhir</small>
                </div>
                <a href="{{ route('public.rekam-medis') }}" class="btn btn-sm btn-teal rounded-pill px-3">
                    Lihat Semua Data
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">ID Pasien</th>
                                <th>Nama Pasien</th>
                                <th>Diagnosa</th>
                                <th>Dokter</th>
                                <th class="pe-4">Tanggal Kunjungan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kunjunganTerbaru as $item)
                                <tr>
                                    <td class="ps-4">
                                        <span class="badge bg-info bg-opacity-10 text-info">{{ $item->kode_pasien }}</span>
                                    </td>
                                    <td class="fw-semibold">{{ $item->nama_pasien }}</td>
                                    <td class="small text-secondary">{{ \Illuminate\Support\Str::limit($item->diagnosa, 70) }}</td>
                                    <td class="small">{{ $item->dokter }}</td>
                                    <td class="pe-4 small text-muted text-nowrap">
                                        {{ $item->tanggal_kunjungan->translatedFormat('d M Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada data rekam medis.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
