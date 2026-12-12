@extends('layouts.admin')

@section('title', 'Data Rekam Medis')
@section('page-title', 'Data Rekam Medis Pasien')
@section('page-subtitle', 'Kelola seluruh catatan kunjungan dan diagnosa pasien')

@section('content')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h6 class="fw-bold mb-0">Daftar Rekam Medis</h6>
                <small class="text-muted">Total {{ $rekamMedis->count() }} data tercatat</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('rekam-medis.export-pdf') }}" class="btn btn-danger fw-semibold px-3">
                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
                </a>
                <a href="{{ route('rekam-medis.create') }}" class="btn btn-teal fw-semibold px-3">
                    <i class="bi bi-plus-lg me-1"></i> Add Data
                </a>
            </div>
        </div>

        <div class="card-body p-4">
            <div class="table-responsive">
                <table id="rekamMedisTable" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th width="45">No</th>
                            <th>ID Pasien</th>
                            <th>Gambar</th>
                            <th>Nama Pasien</th>
                            <th>Diagnosa</th>
                            <th>Dokter</th>
                            <th>Tanggal Kunjungan</th>
                            <th width="165" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rekamMedis as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <span class="badge bg-info bg-opacity-10 text-info fw-semibold">
                                        {{ $item->kode_pasien }}
                                    </span>
                                </td>
                                <td>
                                    @if($item->gambar_url)
                                        <img src="{{ $item->gambar_url }}"
                                             alt="Foto {{ $item->nama_pasien }}"
                                             class="patient-thumb">
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $item->nama_pasien }}</td>
                                <td class="small text-secondary" style="max-width: 260px;">
                                    {{ \Illuminate\Support\Str::limit($item->diagnosa, 80) }}
                                </td>
                                <td class="small">{{ $item->dokter }}</td>
                                <td data-order="{{ $item->tanggal_kunjungan->format('Y-m-d') }}" class="text-nowrap small">
                                    {{ $item->tanggal_kunjungan->translatedFormat('d M Y') }}
                                </td>
                                <td class="text-center text-nowrap">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('rekam-medis.show', $item->id_pasien) }}"
                                           class="btn btn-outline-info"
                                           title="Detail">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                        <a href="{{ route('rekam-medis.edit', $item->id_pasien) }}"
                                           class="btn btn-outline-warning"
                                           title="Edit">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <button type="button"
                                                class="btn btn-outline-danger btn-delete-confirm"
                                                data-form-id="delete-form-{{ $item->id_pasien }}"
                                                data-nama="{{ $item->nama_pasien }}"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </div>

                                    <form id="delete-form-{{ $item->id_pasien }}"
                                          action="{{ route('rekam-medis.destroy', $item->id_pasien) }}"
                                          method="POST"
                                          class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#rekamMedisTable').DataTable({
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, 'Semua']],
            order: [[6, 'desc']],
            columnDefs: [
                { orderable: false, targets: [2, 7] }
            ],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                infoEmpty: 'Menampilkan 0 data',
                infoFiltered: '(disaring dari _MAX_ total data)',
                zeroRecords: 'Tidak ada data yang cocok ditemukan',
                paginate: {
                    first: 'Pertama',
                    last: 'Terakhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });

        $(document).on('click', '.btn-delete-confirm', function () {
            const formId = $(this).data('form-id');
            const namaPasien = $(this).data('nama');

            Swal.fire({
                title: 'Hapus Data Rekam Medis?',
                html: 'Data pasien <strong>' + $('<div>').text(namaPasien).html() + '</strong> akan dihapus permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then(function (result) {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        });
    });
</script>
@endpush
