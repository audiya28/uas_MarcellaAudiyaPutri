<?php

namespace App\Http\Controllers;

use App\Models\RekamMedis;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman beranda publik.
     */
    public function index(): View
    {
        return view('public.home');
    }

    /**
     * Menampilkan halaman khusus daftar data rekam medis pasien (publik).
     */
    public function rekamMedis(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $selectedDokter = trim((string) $request->input('dokter', ''));

        $query = RekamMedis::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_pasien', 'like', "%{$search}%")
                    ->orWhere('diagnosa', 'like', "%{$search}%")
                    ->orWhere('dokter', 'like', "%{$search}%");
            });
        }

        if ($selectedDokter !== '') {
            $query->where('dokter', $selectedDokter);
        }

        $rekamMedis = $query
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id_pasien')
            ->paginate(9)
            ->withQueryString();

        $daftarDokter = RekamMedis::select('dokter')
            ->distinct()
            ->orderBy('dokter')
            ->pluck('dokter');

        return view('public.rekam-medis', compact(
            'rekamMedis',
            'daftarDokter',
            'search',
            'selectedDokter'
        ));
    }

    /**
     * Menampilkan halaman khusus statistik rekam medis pasien.
     */
    public function statistik(): View
    {
        $totalPasien = RekamMedis::count();

        $stats = [
            'total_pasien' => $totalPasien,
            'kunjungan_bulan_ini' => RekamMedis::whereYear('tanggal_kunjungan', now()->year)
                ->whereMonth('tanggal_kunjungan', now()->month)
                ->count(),
            'kunjungan_hari_ini' => RekamMedis::whereDate('tanggal_kunjungan', today())->count(),
            'total_dokter' => RekamMedis::distinct('dokter')->count('dokter'),
        ];

        $statistikDokter = RekamMedis::selectRaw('dokter, COUNT(*) as total_kunjungan')
            ->groupBy('dokter')
            ->orderByDesc('total_kunjungan')
            ->get();

        $statistikBulanan = RekamMedis::orderByDesc('tanggal_kunjungan')
            ->get(['tanggal_kunjungan'])
            ->groupBy(fn (RekamMedis $item) => $item->tanggal_kunjungan->format('Y-m'))
            ->map(function ($group) {
                $tanggal = $group->first()->tanggal_kunjungan;
                return [
                    'bulan' => $tanggal->translatedFormat('F Y'),
                    'total' => $group->count(),
                ];
            })
            ->take(6)
            ->values();

        $kunjunganTerbaru = RekamMedis::orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id_pasien')
            ->limit(5)
            ->get();

        return view('public.statistik', compact(
            'stats',
            'statistikDokter',
            'statistikBulanan',
            'kunjunganTerbaru'
        ));
    }
}
