<?php

namespace Database\Seeders;

use App\Models\RekamMedis;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class RekamMedisSeeder extends Seeder
{
    /**
     * Seed dummy data rekam medis pasien Indonesia yang realistis (tanpa foto dummy).
     */
    public function run(): void
    {
        $today = Carbon::today();

        $records = [
            [
                'nama_pasien' => 'Ahmad Fauzi Ramadhan',
                'diagnosa' => 'Infeksi Saluran Pernapasan Akut (ISPA) ringan disertai demam dan batuk berdahak.',
                'dokter' => 'dr. Hendra Wijaya, Sp.PD',
                'tanggal_kunjungan' => $today->copy()->toDateString(),
            ],
            [
                'nama_pasien' => 'Siti Nurhaliza Putri',
                'diagnosa' => 'Gastritis Akut dengan keluhan nyeri ulu hati dan mual setelah makan.',
                'dokter' => 'dr. Ratna Kumalasari, Sp.PD',
                'tanggal_kunjungan' => $today->copy()->subDays(1)->toDateString(),
            ],
            [
                'nama_pasien' => 'Budi Santoso',
                'diagnosa' => 'Hipertensi Esensial Stage 1, kontrol rutin tekanan darah dan penyesuaian dosis.',
                'dokter' => 'dr. Aditya Pratama, Sp.JP',
                'tanggal_kunjungan' => $today->copy()->subDays(2)->toDateString(),
            ],
            [
                'nama_pasien' => 'Dewi Lestari Anggraini',
                'diagnosa' => 'Migrain Tanpa Aura dengan nyeri kepala berdenyut unilateral dan fotofobia.',
                'dokter' => 'dr. Maya Puspita, Sp.N',
                'tanggal_kunjungan' => $today->copy()->subDays(3)->toDateString(),
            ],
            [
                'nama_pasien' => 'Rizky Pratama Nugroho',
                'diagnosa' => 'Dermatitis Kontak Alergi pada area lengan akibat paparan bahan kimia ringan.',
                'dokter' => 'dr. Clara Permata, Sp.KK',
                'tanggal_kunjungan' => $today->copy()->subDays(5)->toDateString(),
            ],
            [
                'nama_pasien' => 'Nadia Kusuma Wardani',
                'diagnosa' => 'Anemia Defisiensi Besi ringan dengan keluhan mudah lelah dan pusing.',
                'dokter' => 'dr. Hendra Wijaya, Sp.PD',
                'tanggal_kunjungan' => $today->copy()->subDays(6)->toDateString(),
            ],
            [
                'nama_pasien' => 'Hendra Gunawan',
                'diagnosa' => 'Diabetes Melitus Tipe 2 terkontrol, pemeriksaan HbA1c dan edukasi pola makan.',
                'dokter' => 'dr. Ratna Kumalasari, Sp.PD',
                'tanggal_kunjungan' => $today->copy()->subDays(8)->toDateString(),
            ],
            [
                'nama_pasien' => 'Putri Wulandari',
                'diagnosa' => 'Faringitis Akut dengan keluhan nyeri menelan dan suara serak selama 3 hari.',
                'dokter' => 'dr. Bagus Setiawan, Sp.THT-KL',
                'tanggal_kunjungan' => $today->copy()->subDays(10)->toDateString(),
            ],
            [
                'nama_pasien' => 'Fajar Maulana Hakim',
                'diagnosa' => 'Nyeri Punggung Bawah (Low Back Pain) akibat postur kerja duduk terlalu lama.',
                'dokter' => 'dr. Maya Puspita, Sp.N',
                'tanggal_kunjungan' => $today->copy()->subDays(18)->toDateString(),
            ],
            [
                'nama_pasien' => 'Rina Oktaviani',
                'diagnosa' => 'Konjungtivitis Bakterial ringan pada mata kanan dengan sekret mukopurulen.',
                'dokter' => 'dr. Dian Kartika, Sp.M',
                'tanggal_kunjungan' => $today->copy()->subDays(24)->toDateString(),
            ],
            [
                'nama_pasien' => 'Dimas Saputra',
                'diagnosa' => 'Demam Berdarah Dengue (DBD) fase pemulihan, pemantauan trombosit stabil.',
                'dokter' => 'dr. Hendra Wijaya, Sp.PD',
                'tanggal_kunjungan' => $today->copy()->subDays(31)->toDateString(),
            ],
            [
                'nama_pasien' => 'Ayu Rahmawati',
                'diagnosa' => 'Asma Bronkial intermiten, evaluasi penggunaan inhaler dan fungsi paru.',
                'dokter' => 'dr. Arif Rahman, Sp.P',
                'tanggal_kunjungan' => $today->copy()->subDays(38)->toDateString(),
            ],
        ];

        foreach ($records as $data) {
            RekamMedis::updateOrCreate(
                [
                    'nama_pasien' => $data['nama_pasien'],
                    'tanggal_kunjungan' => $data['tanggal_kunjungan'],
                ],
                [
                    'gambar' => null,
                    'diagnosa' => $data['diagnosa'],
                    'dokter' => $data['dokter'],
                ]
            );
        }
    }
}
