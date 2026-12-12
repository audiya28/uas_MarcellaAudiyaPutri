<?php

namespace App\Http\Controllers;

use App\Models\RekamMedis;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RekamMedisController extends Controller
{
    /**
     * Menampilkan daftar seluruh data rekam medis pasien.
     */
    public function index(): View
    {
        $rekamMedis = RekamMedis::orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id_pasien')
            ->get();

        return view('admin.rekam-medis.index', compact('rekamMedis'));
    }

    /**
     * Menampilkan form tambah data rekam medis pasien.
     */
    public function create(): View
    {
        $daftarDokter = $this->getDoctorOptions();

        return view('admin.rekam-medis.create', compact('daftarDokter'));
    }

    /**
     * Menyimpan data rekam medis baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateInput($request);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('rekam_medis', 'public');
        }

        RekamMedis::create($validated);

        return redirect()
            ->route('rekam-medis.index')
            ->with('success', 'Data rekam medis pasien berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail lengkap data rekam medis pasien.
     */
    public function show(int|string $id): View
    {
        $rekamMedis = RekamMedis::findOrFail($id);

        return view('admin.rekam-medis.show', compact('rekamMedis'));
    }

    /**
     * Menampilkan form edit data rekam medis pasien.
     */
    public function edit(int|string $id): View
    {
        $rekamMedis = RekamMedis::findOrFail($id);
        $daftarDokter = $this->getDoctorOptions();

        return view('admin.rekam-medis.edit', compact('rekamMedis', 'daftarDokter'));
    }

    /**
     * Memperbarui data rekam medis pasien di database.
     */
    public function update(Request $request, int|string $id): RedirectResponse
    {
        $rekamMedis = RekamMedis::findOrFail($id);
        $validated = $this->validateInput($request);

        if ($request->hasFile('gambar')) {
            $this->deleteStoredImage($rekamMedis->gambar);
            $validated['gambar'] = $request->file('gambar')->store('rekam_medis', 'public');
        }

        $rekamMedis->update($validated);

        return redirect()
            ->route('rekam-medis.index')
            ->with('success', 'Data rekam medis pasien berhasil diperbarui.');
    }

    /**
     * Menghapus data rekam medis pasien beserta foto terkait.
     */
    public function destroy(int|string $id): RedirectResponse
    {
        $rekamMedis = RekamMedis::findOrFail($id);

        $this->deleteStoredImage($rekamMedis->gambar);
        $rekamMedis->delete();

        return redirect()
            ->route('rekam-medis.index')
            ->with('success', 'Data rekam medis pasien berhasil dihapus.');
    }

    /**
     * Mengekspor seluruh data rekam medis ke file PDF untuk diunduh.
     */
    public function exportPdf(): Response
    {
        $rekamMedis = RekamMedis::orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id_pasien')
            ->get()
            ->map(function (RekamMedis $item) {
                $item->gambar_base64 = $this->toBase64DataUri($item->gambar);
                return $item;
            });

        $tanggalCetak = now()->translatedFormat('d F Y, H:i') . ' WIB';

        $pdf = Pdf::loadView('admin.rekam-medis.pdf', [
            'rekamMedis' => $rekamMedis,
            'tanggalCetak' => $tanggalCetak,
        ])->setPaper('a4', 'portrait');

        $filename = 'laporan-rekam-medis-' . now()->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Validasi input form rekam medis dengan pesan error Bahasa Indonesia.
     *
     * @return array<string, mixed>
     */
    private function validateInput(Request $request): array
    {
        return $request->validate(
            [
                'nama_pasien' => ['required', 'string', 'max:100'],
                'diagnosa' => ['required', 'string'],
                'dokter' => ['required', 'string', 'max:100'],
                'tanggal_kunjungan' => ['required', 'date'],
                'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            ],
            [
                'nama_pasien.required' => 'Nama pasien wajib diisi.',
                'nama_pasien.string' => 'Nama pasien harus berupa teks.',
                'nama_pasien.max' => 'Nama pasien maksimal 100 karakter.',
                'diagnosa.required' => 'Diagnosa wajib diisi.',
                'diagnosa.string' => 'Diagnosa harus berupa teks.',
                'dokter.required' => 'Nama dokter wajib diisi.',
                'dokter.string' => 'Nama dokter harus berupa teks.',
                'dokter.max' => 'Nama dokter maksimal 100 karakter.',
                'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
                'tanggal_kunjungan.date' => 'Format tanggal kunjungan tidak valid.',
                'gambar.image' => 'File yang diunggah harus berupa gambar.',
                'gambar.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
                'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            ]
        );
    }

    /**
     * Daftar pilihan dokter pemeriksa (gabungan daftar dokter klinik dan data tersimpan).
     *
     * @return list<string>
     */
    private function getDoctorOptions(): array
    {
        $preset = [
            'dr. Aditya Pratama, Sp.JP',
            'dr. Arif Rahman, Sp.P',
            'dr. Bagus Setiawan, Sp.THT-KL',
            'dr. Clara Permata, Sp.KK',
            'dr. Dian Kartika, Sp.M',
            'dr. Hendra Wijaya, Sp.PD',
            'dr. Maya Puspita, Sp.N',
            'dr. Ratna Kumalasari, Sp.PD',
        ];

        $existing = RekamMedis::select('dokter')
            ->distinct()
            ->pluck('dokter')
            ->all();

        $merged = array_values(array_unique(array_merge($preset, $existing)));
        sort($merged);

        return $merged;
    }

    /**
     * Menghapus file gambar lama dari storage publik jika ada.
     */
    private function deleteStoredImage(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Mengonversi gambar storage publik ke base64 data URI agar tampil stabil di DomPDF.
     */
    private function toBase64DataUri(?string $path): ?string
    {
        if (! $path || ! Storage::disk('public')->exists($path)) {
            return null;
        }

        $fullPath = Storage::disk('public')->path($path);
        $mime = mime_content_type($fullPath) ?: 'image/png';
        $content = file_get_contents($fullPath);

        if ($content === false) {
            return null;
        }

        return 'data:' . $mime . ';base64,' . base64_encode($content);
    }
}
