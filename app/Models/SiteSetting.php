<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'kunci',
        'nilai',
    ];

    /**
     * Nilai lalai tetapan laman.
     *
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            'nama_pusat' => 'Pusat Pengajian Al-Quran Al-Hidayah',
            'nama_ringkas' => 'Al-Hidayah',
            'pengumuman_hero' => 'Pendaftaran Pengambilan Baharu 2026 Kini Dibuka',
            'tajuk_hero' => 'Bimbingan Al-Quran Bersanad & Sistematik Untuk Seluruh Keluarga',
            'subtajuk_hero' => 'Daripada asas Iqra\' kanak-kanak hingga kelas mengaji dewasa dari kosong, tahsin tajwid, tahfiz, dan talaqqi 30 juzuk. Pilihan kelas bersemuka di pusat pengajian atau secara langsung dalam talian.',
            'alamat' => 'No. 18-2, Jalan Ilmu 3/4, Seksyen 7, 40000 Shah Alam, Selangor',
            'telefon' => '+60 11-2345 6789',
            'whatsapp' => '601123456789',
            'emel' => 'daftar@alhidayahquran.my',
            'waktu_operasi' => 'Isnin – Ahad: 9:00 Pagi – 10:00 Malam (Tutup Cuti Umum)',
            'stat_pelajar' => '500+',
            'stat_asatizah' => '15+',
            'stat_kepuasan' => '98%',
        ];
    }

    /**
     * Dapatkan semua tetapan laman digabungkan dengan nilai lalai.
     *
     * @return array<string, string>
     */
    public static function allAsMap(): array
    {
        $stored = self::query()->pluck('nilai', 'kunci')->all();

        return array_merge(self::defaults(), array_filter(
            $stored,
            fn (?string $value): bool => $value !== null && $value !== ''
        ));
    }
}
