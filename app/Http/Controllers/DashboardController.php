<?php

namespace App\Http\Controllers;

use App\Models\RekamMedis;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan statistik rekam medis pada halaman dashboard admin.
     */
    public function index(): View
    {
        $totalPasien = RekamMedis::count();

        $kunjunganBulanIni = RekamMedis::whereYear('tanggal_kunjungan', now()->year)
            ->whereMonth('tanggal_kunjungan', now()->month)
            ->count();

        $kunjunganHariIni = RekamMedis::whereDate('tanggal_kunjungan', today())->count();

        $totalDokter = RekamMedis::distinct('dokter')->count('dokter');

        $kunjunganTerbaru = RekamMedis::orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id_pasien')
            ->limit(6)
            ->get();

        $dokterTeraktif = RekamMedis::selectRaw('dokter, COUNT(*) as total_kunjungan')
            ->groupBy('dokter')
            ->orderByDesc('total_kunjungan')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPasien',
            'kunjunganBulanIni',
            'kunjunganHariIni',
            'totalDokter',
            'kunjunganTerbaru',
            'dokterTeraktif'
        ));
    }
}
