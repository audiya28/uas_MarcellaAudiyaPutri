@extends('layouts.admin')

@section('title', 'Detail Pasien')
@section('page-title', 'Detail Rekam Medis Pasien')
@section('page-subtitle', 'Informasi lengkap kunjungan pasien ' . $rekamMedis->kode_pasien)

@section('content')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <span class="badge bg-info bg-opacity-10 text-info me-2">{{ $rekamMedis->kode_pasien }}</span>
                <span class="fw-bold">{{ $rekamMedis->nama_pasien }}</span>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('rekam-medis.edit', $rekamMedis->id_pasien) }}" class="btn btn-warning btn-sm fw-semibold px-3">
                    <i class="bi bi-pencil-square me-1"></i> Edit
                </a>
                <button type="button"
                        class="btn btn-danger btn-sm fw-semibold px-3"
                        id="btnDeleteDetail"
                        data-nama="{{ $rekamMedis->nama_pasien }}">
                    <i class="bi bi-trash me-1"></i> Hapus
                </button>
                <a href="{{ route('rekam-medis.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        <div class="card-body p-4">
            <div class="row g-4 align-items-start">
                @if($rekamMedis->gambar_url)
                    <div class="col-md-4 col-lg-3 text-center">
                        <div class="surface-box rounded-4 p-3">
                            <img src="{{ $rekamMedis->gambar_url }}"
                                 alt="Foto {{ $rekamMedis->nama_pasien }}"
                                 class="img-fluid rounded-3 shadow-sm"
                                 style="max-height: 240px; object-fit: cover;">
                        </div>
                    </div>
                @endif

                <div class="{{ $rekamMedis->gambar_url ? 'col-md-8 col-lg-9' : 'col-12' }}">
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0">
                            <tbody>
                                <tr class="border-bottom">
                                    <th width="200" class="text-muted fw-semibold py-3">ID Pasien</th>
                                    <td class="py-3 fw-bold">{{ $rekamMedis->kode_pasien }} (ID: {{ $rekamMedis->id_pasien }})</td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="text-muted fw-semibold py-3">Nama Pasien</th>
                                    <td class="py-3 fs-5 fw-bold text-dark">{{ $rekamMedis->nama_pasien }}</td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="text-muted fw-semibold py-3">Dokter Pemeriksa</th>
                                    <td class="py-3">
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 fw-semibold">
                                            <i class="bi bi-person-badge me-1"></i> {{ $rekamMedis->dokter }}
                                        </span>
                                    </td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="text-muted fw-semibold py-3">Tanggal Kunjungan</th>
                                    <td class="py-3">
                                        <i class="bi bi-calendar-event text-teal me-1"></i>
                                        {{ $rekamMedis->tanggal_kunjungan->translatedFormat('l, d F Y') }}
                                    </td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="text-muted fw-semibold py-3 align-top">Diagnosa</th>
                                    <td class="py-3">
                                        <div class="surface-box rounded-3 p-3">
                                            {{ $rekamMedis->diagnosa }}
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-semibold py-3">Dicatat / Diperbarui</th>
                                    <td class="py-3 small text-muted">
                                        Dibuat: {{ $rekamMedis->created_at?->translatedFormat('d M Y, H:i') }} WIB &bull;
                                        Diperbarui: {{ $rekamMedis->updated_at?->translatedFormat('d M Y, H:i') }} WIB
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="deleteDetailForm" action="{{ route('rekam-medis.destroy', $rekamMedis->id_pasien) }}" method="POST" class="d-none">
        @csrf
        @method('DELETE')
    </form>
@endsection

@push('scripts')
<script>
    document.getElementById('btnDeleteDetail')?.addEventListener('click', function () {
        const nama = this.getAttribute('data-nama');
        Swal.fire({
            title: 'Hapus Data Pasien?',
            html: 'Data rekam medis <strong>' + $('<div>').text(nama).html() + '</strong> akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then(function (result) {
            if (result.isConfirmed) {
                document.getElementById('deleteDetailForm').submit();
            }
        });
    });
</script>
@endpush
