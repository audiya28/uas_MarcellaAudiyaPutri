@extends('layouts.admin')

@section('title', 'Tambah Rekam Medis')
@section('page-title', 'Tambah Data Rekam Medis')
@section('page-subtitle', 'Input catatan pemeriksaan pasien baru')

@section('content')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom py-3 px-4">
            <h6 class="fw-bold mb-0">Form Tambah Rekam Medis Pasien</h6>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('rekam-medis.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.rekam-medis._form')
            </form>
        </div>
    </div>
@endsection
