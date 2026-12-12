<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class RekamMedis extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     */
    protected $table = 'rekam_medis';

    /**
     * Primary key tabel.
     */
    protected $primaryKey = 'id_pasien';

    /**
     * Kolom yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'gambar',
        'nama_pasien',
        'diagnosa',
        'dokter',
        'tanggal_kunjungan',
    ];

    /**
     * Casting tipe atribut model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
        ];
    }

    /**
     * Kode pasien terformat (contoh: RM-0001).
     */
    public function getKodePasienAttribute(): string
    {
        return 'RM-' . str_pad((string) $this->id_pasien, 4, '0', STR_PAD_LEFT);
    }

    /**
     * URL gambar pasien jika tersedia di storage publik.
     */
    public function getGambarUrlAttribute(): ?string
    {
        if ($this->gambar && Storage::disk('public')->exists($this->gambar)) {
            return asset('storage/' . $this->gambar);
        }

        return null;
    }

    /**
     * Inisial nama pasien untuk fallback avatar.
     */
    public function getInisialAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->nama_pasien)) ?: [];
        $initials = '';

        foreach (array_slice($words, 0, 2) as $word) {
            if ($word !== '') {
                $initials .= mb_strtoupper(mb_substr($word, 0, 1));
            }
        }

        return $initials !== '' ? $initials : 'PS';
    }
}
