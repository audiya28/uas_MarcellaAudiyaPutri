<?php

namespace Tests\Feature;

use App\Models\RekamMedis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RekamMedisTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);
    }

    public function test_halaman_publik_dapat_diakses_tanpa_login(): void
    {
        RekamMedis::create([
            'nama_pasien' => 'Budi Santoso',
            'diagnosa' => 'Hipertensi Ringan',
            'dokter' => 'dr. Aditya Pratama, Sp.JP',
            'tanggal_kunjungan' => now()->toDateString(),
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Sistem Informasi Rekam Medis Pasien Terpadu');
        $response->assertSee(route('public.rekam-medis'));
        $response->assertSee(route('statistik'));
        $response->assertSee('&copy; 2026 MedCare &mdash; Sistem Informasi Rekam Medis Pasien.', false);
        $response->assertDontSee('Rekayasa Web | SI UNPAM');
        $response->assertDontSee(route('login'));
        $response->assertDontSee('Login Admin');
        $response->assertDontSee('Budi Santoso');

        $rekamMedisResponse = $this->get('/data-rekam-medis');
        $rekamMedisResponse->assertStatus(200);
        $rekamMedisResponse->assertSee('Budi Santoso');
        $rekamMedisResponse->assertDontSee('patient-avatar-placeholder');
        $rekamMedisResponse->assertDontSee(route('login'));

        $statResponse = $this->get('/statistik');
        $statResponse->assertStatus(200);
        $statResponse->assertSee('Statistik Data Rekam Medis Pasien');
        $statResponse->assertSee('Kunjungan per Dokter');
    }

    public function test_pagination_publik_tidak_menampilkan_teks_showing_results(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            RekamMedis::create([
                'nama_pasien' => "Pasien {$i}",
                'diagnosa' => 'Pemeriksaan rutin',
                'dokter' => 'dr. Hendra Wijaya, Sp.PD',
                'tanggal_kunjungan' => now()->toDateString(),
            ]);
        }

        $response = $this->get('/data-rekam-medis');
        $response->assertStatus(200);
        $response->assertDontSee('results');
        $response->assertSee('page-link');
    }

    public function test_halaman_admin_mengalihkan_pengguna_belum_login_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/rekam-medis')->assertRedirect('/login');
        $this->get('/rekam-medis/create')->assertRedirect('/login');
    }

    public function test_login_dengan_username_dan_logout_berhasil(): void
    {
        $this->get('/login')
            ->assertStatus(200)
            ->assertDontSee('Informasi Akun');

        $invalid = $this->post('/login', [
            'username' => 'admin',
            'password' => 'salah123',
        ]);
        $invalid->assertSessionHasErrors('username');
        $this->assertGuest();

        $valid = $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ]);
        $valid->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->admin);

        $logout = $this->post('/logout');
        $logout->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_validasi_form_kosong_menampilkan_pesan_bahasa_indonesia(): void
    {
        $response = $this->actingAs($this->admin)
            ->from('/rekam-medis/create')
            ->post('/rekam-medis', []);

        $response->assertRedirect('/rekam-medis/create');
        $response->assertSessionHasErrors([
            'nama_pasien' => 'Nama pasien wajib diisi.',
            'diagnosa' => 'Diagnosa wajib diisi.',
            'dokter' => 'Nama dokter wajib diisi.',
            'tanggal_kunjungan' => 'Tanggal kunjungan wajib diisi.',
        ]);
    }

    public function test_crud_rekam_medis_dan_hapus_gambar_lama_berhasil(): void
    {
        Storage::fake('public');

        $fotoAwal = UploadedFile::fake()->image('pasien1.jpg', 200, 200);

        $createResponse = $this->actingAs($this->admin)->post('/rekam-medis', [
            'nama_pasien' => 'Siti Aminah',
            'diagnosa' => 'Demam Berdarah Ringan',
            'dokter' => 'dr. Hendra Wijaya, Sp.PD',
            'tanggal_kunjungan' => '2026-12-10',
            'gambar' => $fotoAwal,
        ]);

        $createResponse->assertRedirect('/rekam-medis');
        $createResponse->assertSessionHas('success');

        $record = RekamMedis::first();
        $this->assertNotNull($record);
        $this->assertNotNull($record->gambar);
        Storage::disk('public')->assertExists($record->gambar);
        $oldImagePath = $record->gambar;

        // Detail page
        $this->actingAs($this->admin)
            ->get('/rekam-medis/' . $record->id_pasien)
            ->assertStatus(200)
            ->assertSee('Siti Aminah');

        // Update dengan gambar baru -> gambar lama harus terhapus
        $fotoBaru = UploadedFile::fake()->image('pasien2.png', 200, 200);
        $updateResponse = $this->actingAs($this->admin)->put('/rekam-medis/' . $record->id_pasien, [
            'nama_pasien' => 'Siti Aminah Updated',
            'diagnosa' => 'Pemulihan DBD',
            'dokter' => 'dr. Hendra Wijaya, Sp.PD',
            'tanggal_kunjungan' => '2026-12-11',
            'gambar' => $fotoBaru,
        ]);

        $updateResponse->assertRedirect('/rekam-medis');
        $record->refresh();
        $this->assertSame('Siti Aminah Updated', $record->nama_pasien);
        Storage::disk('public')->assertMissing($oldImagePath);
        Storage::disk('public')->assertExists($record->gambar);
        $newImagePath = $record->gambar;

        // Hapus data -> gambar ikut terhapus
        $deleteResponse = $this->actingAs($this->admin)
            ->delete('/rekam-medis/' . $record->id_pasien);

        $deleteResponse->assertRedirect('/rekam-medis');
        $this->assertDatabaseMissing('rekam_medis', ['id_pasien' => $record->id_pasien]);
        Storage::disk('public')->assertMissing($newImagePath);
    }

    public function test_export_pdf_menghasilkan_file_pdf(): void
    {
        RekamMedis::create([
            'nama_pasien' => 'Andi Wijaya',
            'diagnosa' => 'ISPA Ringan',
            'dokter' => 'dr. Ratna Kumalasari, Sp.PD',
            'tanggal_kunjungan' => now()->toDateString(),
        ]);

        $response = $this->actingAs($this->admin)->get('/rekam-medis/export-pdf');

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_dashboard_dan_halaman_form_admin_berjalan_normal(): void
    {
        $record = RekamMedis::create([
            'nama_pasien' => 'Dewi Lestari',
            'diagnosa' => 'Migrain Ringan',
            'dokter' => 'dr. Maya Puspita, Sp.N',
            'tanggal_kunjungan' => now()->toDateString(),
        ]);

        $this->actingAs($this->admin)->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Dewi Lestari')
            ->assertSee('&copy; 2026 MedCare &mdash; Sistem Informasi Rekam Medis Pasien.', false)
            ->assertDontSee('Rekayasa Web | SI UNPAM')
            ->assertDontSee('Masuk sebagai:')
            ->assertDontSee('auth()->user()->username')
            ->assertDontSee('patient-thumb-placeholder');

        $this->actingAs($this->admin)->get('/rekam-medis')
            ->assertStatus(200)
            ->assertSee('Add Data')
            ->assertSee('Export PDF')
            ->assertSee('Dewi Lestari');

        $this->actingAs($this->admin)->get('/rekam-medis/create')
            ->assertStatus(200)
            ->assertSee('Form Tambah Rekam Medis Pasien')
            ->assertSee('-- Pilih Dokter Pemeriksa --')
            ->assertSee('dr. Hendra Wijaya, Sp.PD');

        $this->actingAs($this->admin)->get('/rekam-medis/' . $record->id_pasien . '/edit')
            ->assertStatus(200)
            ->assertSee('Dewi Lestari')
            ->assertSee('dr. Maya Puspita, Sp.N');
    }

    public function test_pencarian_publik_dan_validasi_gambar_non_image(): void
    {
        RekamMedis::create([
            'nama_pasien' => 'Ahmad Fauzi',
            'diagnosa' => 'ISPA Ringan',
            'dokter' => 'dr. Hendra Wijaya, Sp.PD',
            'tanggal_kunjungan' => now()->toDateString(),
        ]);
        RekamMedis::create([
            'nama_pasien' => 'Putri Wulandari',
            'diagnosa' => 'Faringitis Akut',
            'dokter' => 'dr. Bagus Setiawan, Sp.THT-KL',
            'tanggal_kunjungan' => now()->toDateString(),
        ]);

        $this->get('/data-rekam-medis?q=Fauzi')
            ->assertStatus(200)
            ->assertSee('Ahmad Fauzi')
            ->assertDontSee('Putri Wulandari');

        $badFile = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');
        $this->actingAs($this->admin)
            ->from('/rekam-medis/create')
            ->post('/rekam-medis', [
                'nama_pasien' => 'Pasien Tes',
                'diagnosa' => 'Cek Validasi',
                'dokter' => 'dr. Tes',
                'tanggal_kunjungan' => now()->toDateString(),
                'gambar' => $badFile,
            ])
            ->assertSessionHasErrors('gambar');
    }

    public function test_admin_dapat_mengunggah_dan_menghapus_foto_profil_login(): void
    {
        Storage::fake('public');

        $this->get('/profil')->assertRedirect('/login');

        $this->actingAs($this->admin)
            ->get('/profil')
            ->assertStatus(200)
            ->assertSee('Pengaturan Profil');

        $avatar = UploadedFile::fake()->image('profil.jpg', 200, 200);

        $this->actingAs($this->admin)
            ->put('/profil', [
                'name' => 'Admin Klinik',
                'avatar' => $avatar,
            ])
            ->assertRedirect('/profil')
            ->assertSessionHas('success');

        $this->admin->refresh();
        $this->assertNotNull($this->admin->avatar);
        Storage::disk('public')->assertExists($this->admin->avatar);
        $savedPath = $this->admin->avatar;

        $this->post('/logout');

        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('storage/' . $savedPath);

        $this->actingAs($this->admin)
            ->put('/profil', [
                'name' => 'Administrator',
                'hapus_foto' => '1',
            ])
            ->assertRedirect('/profil');

        $this->admin->refresh();
        $this->assertNull($this->admin->avatar);
        Storage::disk('public')->assertMissing($savedPath);
    }
}
