<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Rekam Medis Pasien</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.45;
        }
        .kop-surat {
            border-bottom: 3px double #0f766e;
            padding-bottom: 10px;
            margin-bottom: 16px;
            text-align: center;
        }
        .kop-surat .instansi {
            font-size: 14px;
            font-weight: bold;
            color: #0f766e;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .kop-surat .sub-instansi {
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
            margin: 2px 0;
        }
        .kop-surat .alamat {
            font-size: 9.5px;
            color: #475569;
            margin: 2px 0 0;
        }
        .judul-laporan {
            text-align: center;
            margin-bottom: 14px;
        }
        .judul-laporan h2 {
            font-size: 13px;
            margin: 0 0 4px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }
        .meta-info {
            width: 100%;
            margin-bottom: 12px;
            font-size: 10px;
            color: #334155;
        }
        .meta-info td {
            padding: 2px 0;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        table.data-table th,
        table.data-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 7px;
            vertical-align: top;
        }
        table.data-table th {
            background-color: #0f766e;
            color: #ffffff;
            font-size: 10px;
            text-align: left;
        }
        table.data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .text-center {
            text-align: center;
        }
        .foto-pasien {
            width: 34px;
            height: 34px;
            border-radius: 4px;
            object-fit: cover;
        }
        .footer-ttd {
            width: 100%;
            margin-top: 20px;
            font-size: 10px;
        }
        .ttd-box {
            width: 220px;
            float: right;
            text-align: center;
        }
        .ttd-space {
            height: 55px;
        }
    </style>
</head>
<body>
    <div class="kop-surat">
        <p class="instansi">KLINIK MEDCARE &mdash; SISTEM INFORMASI REKAM MEDIS</p>
        <p class="sub-instansi">UNIVERSITAS PAMULANG &bull; PROGRAM STUDI SISTEM INFORMASI S-1</p>
        <p class="alamat">Jl. Puspitek Raya No. 10, Serpong, Tangerang Selatan &bull; Mata Kuliah Rekayasa Web</p>
    </div>

    <div class="judul-laporan">
        <h2>Laporan Data Rekam Medis Pasien</h2>
    </div>

    <table class="meta-info">
        <tr>
            <td><strong>Total Data:</strong> {{ $rekamMedis->count() }} Pasien</td>
            <td style="text-align: right;"><strong>Tanggal Cetak:</strong> {{ $tanggalCetak }}</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="26" class="text-center">No</th>
                <th width="58">ID Pasien</th>
                <th width="42" class="text-center">Foto</th>
                <th width="105">Nama Pasien</th>
                <th>Diagnosa</th>
                <th width="110">Dokter</th>
                <th width="72">Tanggal Kunjungan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekamMedis as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->kode_pasien }}</td>
                    <td class="text-center">
                        @if($item->gambar_base64)
                            <img src="{{ $item->gambar_base64 }}" alt="Foto" class="foto-pasien">
                        @else
                            <span>-</span>
                        @endif
                    </td>
                    <td><strong>{{ $item->nama_pasien }}</strong></td>
                    <td>{{ $item->diagnosa }}</td>
                    <td>{{ $item->dokter }}</td>
                    <td>{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data rekam medis tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-ttd">
        <div class="ttd-box">
            <div>Tangerang Selatan, {{ now()->translatedFormat('d F Y') }}</div>
            <div>Petugas Rekam Medis</div>
            <div class="ttd-space"></div>
            <div><strong>( {{ auth()->user()->name ?? 'Administrator' }} )</strong></div>
        </div>
    </div>
</body>
</html>
