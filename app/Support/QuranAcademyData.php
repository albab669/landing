<?php

namespace App\Support;

class QuranAcademyData
{
    /**
     * Senarai program pengajian Al-Quran yang ditawarkan.
     *
     * @return array<int, array{
     *     slug: string,
     *     nama: string,
     *     kategori: string,
     *     tahap: string,
     *     mod: array<int, string>,
     *     yuran: int,
     *     kekerapan: string,
     *     tempoh: string,
     *     ikon: string,
     *     ringkasan: string,
     *     sorotan: array<int, string>,
     *     popular: bool
     * }>
     */
    public static function programs(): array
    {
        return [
            [
                'slug' => 'asas-iqra-kanak-kanak',
                'nama' => 'Kelas Asas Iqra\' & Al-Quran Kanak-Kanak',
                'kategori' => 'Kanak-Kanak',
                'tahap' => 'Asas (5 - 12 Tahun)',
                'mod' => ['Bersemuka', 'Online'],
                'yuran' => 95,
                'kekerapan' => '3x Seminggu',
                'tempoh' => '60 Minit / Sesi',
                'ikon' => 'bi-book-half',
                'ringkasan' => 'Bimbingan mengenal huruf hijaiyah, makhraj yang tepat, dan transisi lancar daripada Iqra\' ke mushaf Al-Quran.',
                'sorotan' => [
                    'Kumpulan kecil maksimum 6 pelajar',
                    'Teknik pembelajaran santai & interaktif',
                    'Laporan perkembangan bulanan kepada ibu bapa',
                ],
                'popular' => true,
            ],
            [
                'slug' => 'tahsin-tajwid-remaja',
                'nama' => 'Program Tahsin & Tajwid Remaja',
                'kategori' => 'Remaja',
                'tahap' => 'Pertengahan (13 - 17 Tahun)',
                'mod' => ['Bersemuka', 'Online'],
                'yuran' => 110,
                'kekerapan' => '2x Seminggu',
                'tempoh' => '75 Minit / Sesi',
                'ikon' => 'bi-award',
                'ringkasan' => 'Memperhalusi bacaan Al-Quran mengikut hukum tajwid bertalaqqi serta persediaan hafazan surah-surah pilihan.',
                'sorotan' => [
                    'Praktikal hukum tajwid & sifat huruf',
                    'Hafazan surah pilihan (Al-Mulk, As-Sajdah, Yasin)',
                    'Bimbingan adab & tadabbur ayat harian',
                ],
                'popular' => false,
            ],
            [
                'slug' => 'mengaji-dewasa-asas',
                'nama' => 'Kelas Mengaji Dewasa Dari Asas',
                'kategori' => 'Dewasa',
                'tahap' => 'Asas & Pertengahan (18+ Tahun)',
                'mod' => ['Bersemuka', 'Online'],
                'yuran' => 130,
                'kekerapan' => '2x Seminggu',
                'tempoh' => '60 Minit / Sesi',
                'ikon' => 'bi-person-check',
                'ringkasan' => 'Direka khas untuk golongan dewasa dan bekerjaya yang ingin bermula dari asas tanpa rasa segan dalam suasana privasi.',
                'sorotan' => [
                    'Kelas berasingan Muslimin & Muslimat',
                    'Jadual fleksibel sesi malam & hujung minggu',
                    'Nota tajwid ringkas & rakaman ulangkaji',
                ],
                'popular' => true,
            ],
            [
                'slug' => 'talaqqi-musyafahah-bersanad',
                'nama' => 'Talaqqi & Musyafahah Bersanad (30 Juzuk)',
                'kategori' => 'Talaqqi & Tahfiz',
                'tahap' => 'Lanjutan (Semua Umur)',
                'mod' => ['Bersemuka', 'Online'],
                'yuran' => 180,
                'kekerapan' => '2x Seminggu',
                'tempoh' => '90 Minit / Sesi',
                'ikon' => 'bi-patch-check',
                'ringkasan' => 'Semakan bacaan Al-Quran secara berdepan bersama guru bersanad Riwayat Hafs \'an \'Asim hingga khatam 30 juzuk.',
                'sorotan' => [
                    'Bimbingan terus oleh Asatizah bersanad',
                    'Semakan makhraj, wakaf & ibtida\' terperinci',
                    'Sijil pengiktirafan khatam & sanad bacaan',
                ],
                'popular' => false,
            ],
            [
                'slug' => 'tahfiz-hujung-minggu',
                'nama' => 'Kelas Tahfiz Hujung Minggu',
                'kategori' => 'Talaqqi & Tahfiz',
                'tahap' => 'Kanak-Kanak & Remaja (7 - 17 Tahun)',
                'mod' => ['Bersemuka'],
                'yuran' => 140,
                'kekerapan' => 'Sabtu & Ahad',
                'tempoh' => '2 Jam / Sesi',
                'ikon' => 'bi-journal-bookmark-fill',
                'ringkasan' => 'Program hafazan berstruktur Juzuk Amma dan surah-surah pilihan dengan teknik murajaah sistematik.',
                'sorotan' => [
                    'Sasaran hafazan realistik mengikut kemampuan',
                    'Rekod tasmi\' & murajaah mingguan',
                    'Aktiviti pengukuhan akhlak & fardu ain',
                ],
                'popular' => false,
            ],
            [
                'slug' => 'kelas-personal-one-to-one',
                'nama' => 'Bimbingan Personal (One-to-One)',
                'kategori' => 'Dewasa',
                'tahap' => 'Semua Tahap',
                'mod' => ['Online', 'Bersemuka'],
                'yuran' => 220,
                'kekerapan' => 'Fleksibel (4x / 8x Sebulan)',
                'tempoh' => '60 Minit / Sesi',
                'ikon' => 'bi-laptop',
                'ringkasan' => 'Sesi pembelajaran eksklusif seorang pelajar bersama seorang guru mengikut masa dan kadar penguasaan sendiri.',
                'sorotan' => [
                    'Masa kelas fleksibel mengikut jadual anda',
                    'Fokus 100% pembetulan bacaan individu',
                    'Sesuai untuk eksekutif, warga emas & muallaf',
                ],
                'popular' => false,
            ],
        ];
    }

    /**
     * Cari program berdasarkan slug.
     *
     * @return array<string, mixed>|null
     */
    public static function findProgram(string $slug): ?array
    {
        foreach (self::programs() as $program) {
            if ($program['slug'] === $slug) {
                return $program;
            }
        }

        return null;
    }

    /**
     * Senarai jadual kelas mingguan.
     *
     * @return array<int, array{
     *     hari: string,
     *     sesi: string,
     *     masa: string,
     *     program: string,
     *     pengajar: string,
     *     mod: string,
     *     kekosongan: int
     * }>
     */
    public static function jadual(): array
    {
        return [
            [
                'hari' => 'Isnin',
                'sesi' => 'Petang',
                'masa' => '5:00 PTG - 6:00 PTG',
                'program' => 'Asas Iqra\' & Al-Quran Kanak-Kanak (Kumpulan A)',
                'pengajar' => 'Ustazah Nurul Hidayah',
                'mod' => 'Bersemuka',
                'kekosongan' => 3,
            ],
            [
                'hari' => 'Isnin',
                'sesi' => 'Malam',
                'masa' => '8:30 MLM - 9:30 MLM',
                'program' => 'Kelas Mengaji Dewasa Dari Asas (Muslimin)',
                'pengajar' => 'Ustaz Ahmad Farhan',
                'mod' => 'Bersemuka',
                'kekosongan' => 2,
            ],
            [
                'hari' => 'Selasa',
                'sesi' => 'Malam',
                'masa' => '8:30 MLM - 9:45 MLM',
                'program' => 'Program Tahsin & Tajwid Remaja',
                'pengajar' => 'Ustaz Muhammad Luqman',
                'mod' => 'Online',
                'kekosongan' => 4,
            ],
            [
                'hari' => 'Rabu',
                'sesi' => 'Petang',
                'masa' => '5:00 PTG - 6:00 PTG',
                'program' => 'Asas Iqra\' & Al-Quran Kanak-Kanak (Kumpulan B)',
                'pengajar' => 'Ustazah Siti Aisyah',
                'mod' => 'Online',
                'kekosongan' => 5,
            ],
            [
                'hari' => 'Rabu',
                'sesi' => 'Malam',
                'masa' => '8:30 MLM - 9:30 MLM',
                'program' => 'Kelas Mengaji Dewasa Dari Asas (Muslimat)',
                'pengajar' => 'Ustazah Nurul Hidayah',
                'mod' => 'Online',
                'kekosongan' => 3,
            ],
            [
                'hari' => 'Khamis',
                'sesi' => 'Malam',
                'masa' => '8:15 MLM - 9:45 MLM',
                'program' => 'Talaqqi & Musyafahah Bersanad (30 Juzuk)',
                'pengajar' => 'Ustaz Ahmad Farhan',
                'mod' => 'Bersemuka',
                'kekosongan' => 1,
            ],
            [
                'hari' => 'Sabtu',
                'sesi' => 'Pagi',
                'masa' => '9:00 PG - 11:00 PG',
                'program' => 'Kelas Tahfiz Hujung Minggu',
                'pengajar' => 'Ustaz Muhammad Luqman',
                'mod' => 'Bersemuka',
                'kekosongan' => 4,
            ],
            [
                'hari' => 'Sabtu',
                'sesi' => 'Pagi',
                'masa' => '11:15 PG - 12:15 TGH',
                'program' => 'Kelas Mengaji Dewasa Hujung Minggu',
                'pengajar' => 'Ustazah Siti Aisyah',
                'mod' => 'Bersemuka',
                'kekosongan' => 0,
            ],
            [
                'hari' => 'Ahad',
                'sesi' => 'Pagi',
                'masa' => '9:00 PG - 11:00 PG',
                'program' => 'Kelas Tahfiz & Murajaah Hujung Minggu',
                'pengajar' => 'Ustaz Muhammad Luqman',
                'mod' => 'Bersemuka',
                'kekosongan' => 4,
            ],
        ];
    }

    /**
     * Senarai tenaga pengajar bertauliah.
     *
     * @return array<int, array{
     *     nama: string,
     *     jawatan: string,
     *     kelayakan: string,
     *     pengalaman: string,
     *     kepakaran: string,
     *     inisial: string
     * }>
     */
    public static function pengajar(): array
    {
        return [
            [
                'nama' => 'Ustaz Ahmad Farhan Al-Hafiz',
                'jawatan' => 'Mudir & Guru Kanan Talaqqi',
                'kelayakan' => 'B.A. Qiraat & Ulum Al-Quran, Universiti Al-Azhar',
                'pengalaman' => '12 Tahun Pengalaman',
                'kepakaran' => 'Sanad Riwayat Hafs \'an \'Asim & Tajwid Lanjutan',
                'inisial' => 'AF',
            ],
            [
                'nama' => 'Ustazah Nurul Hidayah',
                'jawatan' => 'Ketua Jabatan Kanak-Kanak & Muslimat',
                'kelayakan' => 'Ijazah Sarjana Muda Pengajian Al-Quran & Sunnah, USIM',
                'pengalaman' => '9 Tahun Pengalaman',
                'kepakaran' => 'Kaedah Iqra\' Pantas & Bimbingan Dewasa Asas',
                'inisial' => 'NH',
            ],
            [
                'nama' => 'Ustaz Muhammad Luqman Al-Hafiz',
                'jawatan' => 'Penyelaras Program Tahfiz & Remaja',
                'kelayakan' => 'Diploma Tahfiz Al-Quran, Darul Quran JAKIM',
                'pengalaman' => '8 Tahun Pengalaman',
                'kepakaran' => 'Hafazan 30 Juzuk & Teknik Murajaah Efektif',
                'inisial' => 'ML',
            ],
            [
                'nama' => 'Ustazah Siti Aisyah',
                'jawatan' => 'Tenaga Pengajar Tajwid & Online',
                'kelayakan' => 'Ijazah Sarjana Muda Pendidikan Islam, UKM',
                'pengalaman' => '7 Tahun Pengalaman',
                'kepakaran' => 'Tahsin Bacaan & Kelas Interaktif Dalam Talian',
                'inisial' => 'SA',
            ],
        ];
    }

    /**
     * Senarai testimoni ibu bapa dan pelajar.
     *
     * @return array<int, array{
     *     nama: string,
     *     peranan: string,
     *     ulasan: string,
     *     program: string
     * }>
     */
    public static function testimoni(): array
    {
        return [
            [
                'nama' => 'Puan Norazlina Binti Razak',
                'peranan' => 'Ibu Pelajar (Umur 8 & 11 Tahun)',
                'ulasan' => 'Alhamdulillah, selepas 6 bulan di Pusat Pengajian Al-Quran Al-Hidayah, kedua-dua anak saya kini lancar membaca mushaf dengan tajwid yang kemas. Laporan bulanan daripada ustazah sangat membantu kami memantau perkembangan mereka di rumah.',
                'program' => 'Kelas Asas Iqra\' & Al-Quran',
            ],
            [
                'nama' => 'Encik Khairul Anuar',
                'peranan' => 'Jurutera & Pelajar Dewasa',
                'ulasan' => 'Sebelum ini saya agak segan untuk mula belajar semula dari asas. Tetapi suasana kelas dewasa di sini sangat mesra, tidak menghakimi, dan ustaz menerangkan makhraj huruf dengan sangat jelas serta mudah difahami.',
                'program' => 'Kelas Mengaji Dewasa Dari Asas',
            ],
            [
                'nama' => 'Cik Amirah Syafiqah',
                'peranan' => 'Pelajar Talaqqi Online',
                'ulasan' => 'Walaupun saya menyertai kelas secara online dari luar negeri, kualiti semakan bacaan tetap teliti seperti bersemuka. Jadual yang fleksibel memudahkan saya istiqamah bertalaqqi setiap minggu.',
                'program' => 'Talaqqi & Musyafahah Bersanad',
            ],
        ];
    }

    /**
     * Senarai soalan lazim (FAQ).
     *
     * @return array<int, array{soalan: string, jawapan: string}>
     */
    public static function faqs(): array
    {
        return [
            [
                'soalan' => 'Adakah terdapat sesi penilaian tahap bacaan sebelum kelas bermula?',
                'jawapan' => 'Ya, setiap pelajar baharu akan menerima sesi penilaian tahap bacaan secara PERCUMA selama 15 minit bersama guru kami bagi menentukan tahap dan kumpulan yang paling sesuai.',
            ],
            [
                'soalan' => 'Saya seorang dewasa yang tidak tahu langsung membaca Al-Quran. Bolehkah saya sertai?',
                'jawapan' => 'Sangat dialu-alukan. Kelas Mengaji Dewasa Dari Asas direka khusus bermula dari pengenalan huruf hijaiyah dalam suasana yang privasi, selesa, dan berasingan antara Muslimin serta Muslimat.',
            ],
            [
                'soalan' => 'Bagaimana pelaksanaan kelas secara dalam talian (Online)?',
                'jawapan' => 'Kelas online dijalankan secara langsung (live) melalui Google Meet atau Zoom dalam kumpulan kecil atau one-to-one. Pelajar akan dibekalkan paparan skrin mushaf digital dan nota tajwid dalam format PDF.',
            ],
            [
                'soalan' => 'Adakah yuran pendaftaran atau caj tersembunyi dikenakan?',
                'jawapan' => 'Yuran pendaftaran sekali sahaja sebanyak RM50 merangkumi buku rekod prestasi dan modul asas tajwid. Tiada caj tersembunyi lain dan yuran bulanan dibayar pada awal setiap bulan.',
            ],
            [
                'soalan' => 'Bagaimana jika pelajar tidak dapat hadir ke kelas pada hari tertentu?',
                'jawapan' => 'Pelajar boleh memaklumkan kepada penyelaras kelas sekurang-kurangnya 24 jam lebih awal untuk penjadualan semula kelas ganti (tertakluk kepada kekosongan slot pada minggu tersebut).',
            ],
        ];
    }
}
