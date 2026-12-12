@extends('layouts.admin')

@section('title', 'Edit Rekam Medis')
@section('page-title', 'Edit Data Rekam Medis')
@section('page-subtitle', 'Perbarui informasi kunjungan pasien ' . $rekamMedis->kode_pasien)

@section('content')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0">Form Edit Rekam Medis ({{ $rekamMedis->kode_pasien }})</h6>
            <span class="badge bg-info bg-opacity-10 text-info">{{ $rekamMedis->nama_pasien }}</span>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('rekam-medis.update', $rekamMedis->id_pasien) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.rekam-medis._form', ['rekamMedis' => $rekamMedis])
            </form>
        </div>
    </div>
@endsection
