@extends('layouts.public')

@section('title', 'MedCare — Sistem Informasi Rekam Medis Pasien')

@section('content')
    {{-- Hero Section --}}
    <section class="hero-section py-5">
        <div class="container py-lg-5 position-relative" style="z-index: 1;">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-2 mb-3 fw-medium">
                        <i class="bi bi-shield-check me-1"></i> Portal Informasi Klinik &bull; MedCare
                    </span>
                    <h1 class="display-5 fw-bold mb-3">
                        Sistem Informasi Rekam Medis Pasien Terpadu
                    </h1>
                    <p class="lead text-white text-opacity-90 mb-4">
                        Platform informasi kesehatan untuk menelusuri data kunjungan pasien, diagnosa klinis, dokter pemeriksa, serta statistik pelayanan secara terstruktur.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('public.rekam-medis') }}" class="btn btn-light text-teal fw-semibold rounded-pill px-4 py-2">
                            <i class="bi bi-clipboard2-pulse me-1"></i> Buka Data Rekam Medis
                        </a>
                        <a href="{{ route('statistik') }}" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold">
                            <i class="bi bi-bar-chart-line me-1"></i> Lihat Statistik
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="hero-glass-card p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="bg-white bg-opacity-20 rounded-4 d-inline-flex align-items-center justify-content-center"
                                 style="width: 56px; height: 56px;">
                                <i class="bi bi-heart-pulse-fill fs-3 text-white"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">Layanan Informasi Klinik</h5>
                                <small class="text-white text-opacity-75">Akses Cepat &amp; Terorganisir</small>
                            </div>
                        </div>
                        <p class="small text-white text-opacity-85 mb-0">
                            Setiap halaman dipisahkan sesuai fungsinya agar navigasi lebih fokus: halaman beranda untuk informasi umum, halaman data rekam medis untuk pencarian pasien, dan halaman statistik untuk ringkasan analitik.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Fitur & Navigasi Portal --}}
    <section class="py-5">
        <div class="container py-lg-2">
            <div class="text-center mb-5">
                <span class="text-teal fw-semibold small text-uppercase">Menu Layanan</span>
                <h2 class="fw-bold mt-1 mb-2">Jelajahi Layanan Informasi MedCare</h2>
                <p class="text-muted mb-0">Pilih menu di bawah untuk mengakses halaman yang Anda butuhkan.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="stat-card p-4 h-100 d-flex flex-column">
                        <div class="stat-icon bg-info bg-opacity-10 text-info mb-3">
                            <i class="bi bi-clipboard2-pulse-fill"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Data Rekam Medis</h5>
                        <p class="text-muted small flex-grow-1 mb-4">
                            Telusuri daftar kunjungan pasien lengkap dengan pencarian nama, diagnosa, filter dokter pemeriksa, dan detail kunjungan.
                        </p>
                        <a href="{{ route('public.rekam-medis') }}" class="btn btn-teal rounded-pill fw-semibold">
                            Buka Halaman Data <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card p-4 h-100 d-flex flex-column">
                        <div class="stat-icon bg-success bg-opacity-10 text-success mb-3">
                            <i class="bi bi-bar-chart-line-fill"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Statistik Kunjungan</h5>
                        <p class="text-muted small flex-grow-1 mb-4">
                            Pantau ringkasan total pasien, jumlah kunjungan harian maupun bulanan, serta distribusi pasien per dokter.
                        </p>
                        <a href="{{ route('statistik') }}" class="btn btn-outline-primary rounded-pill fw-semibold">
                            Buka Halaman Statistik <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card p-4 h-100 d-flex flex-column">
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning mb-3">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Pencatatan Terstruktur</h5>
                        <p class="text-muted small flex-grow-1 mb-4">
                            Data rekam medis dicatat secara sistematis mencakup identitas pasien, keluhan/diagnosa, dokter penanggung jawab, dan tanggal kunjungan.
                        </p>
                        <a href="{{ route('public.rekam-medis') }}" class="btn btn-outline-secondary rounded-pill fw-semibold">
                            Cek Direktori Pasien <i class="bi bi-search ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
