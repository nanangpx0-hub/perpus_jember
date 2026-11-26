<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\BeritaCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoriesData = [
            [
                'name' => 'Rilis Statistik',
                'slug' => 'rilis-statistik',
                'description' => 'Publikasi Berita Resmi Statistik (BRS), inflasi, PDRB, IPM, dan indikator makro Kabupaten Jember.',
                'badge_color' => 'blue',
            ],
            [
                'name' => 'Survei & Sensus',
                'slug' => 'survei-sensus',
                'description' => 'Pelatihan petugas, apel siaga, serta supervisi pelaksanaan sensus dan survei nasional.',
                'badge_color' => 'emerald',
            ],
            [
                'name' => 'Sosialisasi & Edukasi',
                'slug' => 'sosialisasi-edukasi',
                'description' => 'Pojok Statistik, BPS Goes to School, kuliah umum, dan kunjungan edukatif literasi data.',
                'badge_color' => 'amber',
            ],
            [
                'name' => 'Pembinaan Sektoral',
                'slug' => 'pembinaan-sektoral',
                'description' => 'Desa Cinta Statistik (Desa Cantik), EPSS, Romantik Online, dan pembinaan OPD.',
                'badge_color' => 'indigo',
            ],
            [
                'name' => 'Agenda Kedinasan',
                'slug' => 'agenda-kedinasan',
                'description' => 'FGD, forum konsultasi publik, penghargaan insan statistik, dan layanan PST.',
                'badge_color' => 'slate',
            ],
        ];

        $categoryMap = [];
        foreach ($categoriesData as $cat) {
            $model = BeritaCategory::firstOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
            $categoryMap[$cat['slug']] = $model->id;
        }

        $beritas = [
            [
                'nama_kegiatan' => 'Rilis Berita Resmi Statistik (BRS) Perkembangan Inflasi Kabupaten Jember',
                'category_slug' => 'rilis-statistik',
                'tanggal_kegiatan' => '2026-02-02',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Badan Pusat Statistik (BPS) Kabupaten Jember menyelenggarakan konferensi pers rilis Berita Resmi Statistik (BRS) terkait perkembangan Indeks Harga Konsumen (IHK) dan inflasi terkini.</p><p>Kepala BPS Kabupaten Jember memaparkan komoditas utama yang memberikan andil terhadap pembentukan inflasi, termasuk kelompok makanan, minuman, dan tembakau. Acara ini dihadiri oleh awak media lokal, perwakilan Bank Indonesia, dan jajaran dinas terkait guna menyelaraskan kebijakan pengendalian inflasi daerah.</p>',
            ],
            [
                'nama_kegiatan' => 'Pelatihan Petugas Survei Sosial Ekonomi Nasional (Susenas) Tahun 2026',
                'category_slug' => 'survei-sensus',
                'tanggal_kegiatan' => '2026-02-10',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Sebanyak puluhan petugas pencacah dan pengawas lapangan mengikuti pelatihan intensif Survei Sosial Ekonomi Nasional (Susenas). Pelatihan difokuskan pada penguasaan kuesioner konsumsi/pengeluaran serta kor sosial budaya dan kesehatan.</p><p>Melalui pembekalan konsep dan simulasi wawancara ini, diharapkan data yang dikumpulkan di lapangan benar-benar akurat serta menggambarkan kondisi kesejahteraan masyarakat Jember secara nyata.</p>',
            ],
            [
                'nama_kegiatan' => 'Pembinaan Desa Cinta Statistik (Desa Cantik) di Desa Sukorejo',
                'category_slug' => 'pembinaan-sektoral',
                'tanggal_kegiatan' => '2026-02-18',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Tim Pembina Desa Cantik BPS Kabupaten Jember melaksanakan kunjungan dan pembinaan lanjutan bagi perangkat desa di Desa Sukorejo. Program ini bertujuan meningkatkan literasi data di level desa, tata kelola data kependudukan dan kemiskinan berbasis monografi desa, serta optimalisasi website desa dalam menyajikan data statistik sektoral yang transparan bagi warga.</p>',
            ],
            [
                'nama_kegiatan' => 'Forum Group Discussion (FGD) Penyusunan Publikasi Jember Dalam Angka 2026',
                'category_slug' => 'agenda-kedinasan',
                'tanggal_kegiatan' => '2026-02-25',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Bertempat di aula kantor BPS Kabupaten Jember, diselenggarakan Forum Group Discussion (FGD) bersama seluruh Organisasi Perangkat Daerah (OPD) dan instansi vertikal di Kabupaten Jember. FGD ini membahas kompilasi data sektoral tahunan serta proses validasi indikator utama sebelum publikasi resmi master buku Daerah Dalam Angka diterbitkan.</p>',
            ],
            [
                'nama_kegiatan' => 'Sosialisasi Hasil Sensus Pertanian Lanjutan Bersama Kontak Tani Nelayan Andalan',
                'category_slug' => 'sosialisasi-edukasi',
                'tanggal_kegiatan' => '2026-03-05',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>BPS Kabupaten Jember menggelar sarasehan dan sosialisasi diseminasi data hasil sensus pertanian lanjutan kepada pengurus KTNA dan kelompok tani. Kegiatan ini menyoroti struktur demografi petani, adopsi teknologi pertanian presisi, dan luasan lahan garapan guna mendukung program ketahanan pangan daerah Jember.</p>',
            ],
            [
                'nama_kegiatan' => 'Peringatan Hari Statistik Nasional (HSN): BPS Jember Gelar Edukasi dan Aksi Sosial',
                'category_slug' => 'agenda-kedinasan',
                'tanggal_kegiatan' => '2026-09-26',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Dalam rangka memperingati Hari Statistik Nasional (HSN), keluarga besar BPS Kabupaten Jember mengadakan rangkaian kegiatan jalan sehat statistik, donor darah, serta penyerahan bantuan buku bacaan edukatif untuk pojok literasi desa. Semangat HSN kali ini membawa pesan "Statistik Berkualitas untuk Indonesia Maju".</p>',
            ],
            [
                'nama_kegiatan' => 'Sosialisasi Literasi Statistik dan Pemanfaatan Pojok Statistik di Universitas Jember',
                'category_slug' => 'sosialisasi-edukasi',
                'tanggal_kegiatan' => '2026-03-15',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Tim Diseminasi dan Layanan BPS Jember menyapa civitas akademika Universitas Jember (UNEJ) dalam kuliah umum literasi data. Mahasiswa diajak memanfaatkan portal Pojok Statistik untuk kebutuhan riset skripsi, tesis, dan kajian ilmiah lainnya menggunakan data mikro dan publikasi resmi BPS yang dapat diakses secara cuma-cuma.</p>',
            ],
            [
                'nama_kegiatan' => 'Evaluasi Penyelenggaraan Statistik Sektoral (EPSS) Bersama Diskominfo Jember',
                'category_slug' => 'pembinaan-sektoral',
                'tanggal_kegiatan' => '2026-03-22',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>BPS Kabupaten Jember selaku Pembina Data Statistik mengadakan rapat evaluasi penilaian mandiri EPSS bersama Diskominfo sebagai Walidata Daerah. Pertemuan ini menitikberatkan pada pemenuhan prinsip Satu Data Indonesia (SDI), standar data statistik, serta ketersediaan metadata kegiatan statistik pemerintah daerah.</p>',
            ],
            [
                'nama_kegiatan' => 'Apel Siaga dan Pelepasan Petugas Survei Angkatan Kerja Nasional (Sakernas)',
                'category_slug' => 'survei-sensus',
                'tanggal_kegiatan' => '2026-08-01',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Kepala BPS Kabupaten Jember memimpin apel siaga dimulainya pendataan Sakernas. Petugas dibekali komitmen integritas, standar operasional prosedur penjaminan kualitas data ketenagakerjaan, tingkat pengangguran terbuka (TPT), dan serapan tenaga kerja informal di 31 kecamatan di Jember.</p>',
            ],
            [
                'nama_kegiatan' => 'Kunjungan Edukatif Siswa SMK Negeri 1 Jember ke Perpustakaan dan Layanan BPS',
                'category_slug' => 'sosialisasi-edukasi',
                'tanggal_kegiatan' => '2026-04-05',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Sebanyak 40 siswa kejuruan didampingi guru pembimbing mengunjungi fasilitas Pelayanan Statistik Terpadu (PST) dan Perpustakaan BPS Jember. Siswa mendapatkan pengenalan tentang jenis-jenis sensus, cara membaca infografis data statistik, serta simulasi pencarian data online di portal resmi.</p>',
            ],
            [
                'nama_kegiatan' => 'Workshop Tata Kelola Metadata Statistik Sektoral bagi Admin Data OPD',
                'category_slug' => 'pembinaan-sektoral',
                'tanggal_kegiatan' => '2026-04-12',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Untuk meningkatkan pemahaman aparatur sipil negara di lingkungan Pemkab Jember mengenai metadata kegiatan, indikator, dan variabel statistik, BPS mengadakan bimbingan teknis intensif. Peserta langsung mempraktikkan penginputan formulir metadata melalui aplikasi Romantik Online.</p>',
            ],
            [
                'nama_kegiatan' => 'Supervisi Lapangan Pendataan Survei Biaya Hidup (SBH) di Pasar Tradisional',
                'category_slug' => 'survei-sensus',
                'tanggal_kegiatan' => '2026-04-20',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Tim Pengendalian Mutu BPS Kabupaten Jember melakukan uji petik dan supervisi langsung terhadap pencacahan harga komoditas pangan pokok di Pasar Tanjung dan Pasar Gebang. Langkah ini guna menjamin validitas dan konsistensi catatan harga yang diambil petugas lapangan.</p>',
            ],
            [
                'nama_kegiatan' => 'Diseminasi Hasil Analisis Kemiskinan dan Ketimpangan Pendapatan Kabupaten Jember',
                'category_slug' => 'rilis-statistik',
                'tanggal_kegiatan' => '2026-04-28',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>BPS Jember menyajikan paparan analitis terkait garis kemiskinan, angka kedalaman, dan keparahan kemiskinan serta rasio gini di hadapan Bappeda Jember. Hasil analisis ini menjadi rujukan utama bagi penyusunan RPJMD dan penajaman sasaran bantuan sosial daerah.</p>',
            ],
            [
                'nama_kegiatan' => 'Peresmian Ruang Pelayanan Statistik Terpadu (PST) Inklusif dan Ramah Lansia',
                'category_slug' => 'agenda-kedinasan',
                'tanggal_kegiatan' => '2026-05-08',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Dalam rangka mewujudkan Zona Integritas menuju Wilayah Bebas dari Korupsi (WBK), BPS Kabupaten Jember meresmikan renovasi loket Pelayanan Statistik Terpadu. Fasilitas baru kini dilengkapi jalur landai disabilitas, sudut baca audio, serta konsultasi data cepat berbantuan AI chatbot.</p>',
            ],
            [
                'nama_kegiatan' => 'BPS Goes to School: Sosialisasi Sensus Pertanian dan Edukasi Statistik di SMA',
                'category_slug' => 'sosialisasi-edukasi',
                'tanggal_kegiatan' => '2026-05-15',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Tim humas BPS Kabupaten Jember menggelar roadshow "BPS Goes to School" di SMAN 1 Jember. Kegiatan ini mengemas statistik menjadi materi yang interaktif dan menyenangkan melalui kuis data cerdas cermat, visualisasi grafik interaktif, dan pengenalan Politeknik Statistika STIS.</p>',
            ],
            [
                'nama_kegiatan' => 'Rapat Koordinasi Penghitungan Produk Domestik Regional Bruto (PDRB) Triwulan I',
                'category_slug' => 'rilis-statistik',
                'tanggal_kegiatan' => '2026-05-22',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Tim Neraca Wilayah dan Analisis Statistik menyelenggarakan rapat koordinasi konsolidasi data PDRB menurut 17 lapangan usaha. Pertemuan menelaah fenomena ekonomi sektoral seperti panen raya tembakau dan kopi yang menjadi penggerak ekonomi unggulan Jember.</p>',
            ],
            [
                'nama_kegiatan' => 'Pelatihan Petugas Survei Industri Manufaktur Skala Menengah dan Besar',
                'category_slug' => 'survei-sensus',
                'tanggal_kegiatan' => '2026-06-02',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Guna memotret dinamika sektor sekunder di Kabupaten Jember, BPS menyelenggarakan pelatihan khusus bagi pencacah survei tahunan perusahaan industri manufaktur. Pelatihan menitikberatkan pada pemahaman nilai tambah bruto, biaya input, dan penyerapan tenaga kerja pabrik.</p>',
            ],
            [
                'nama_kegiatan' => 'Uji Petik dan Pengukuran Ubinan Produktivitas Tanaman Pangan di Balung',
                'category_slug' => 'survei-sensus',
                'tanggal_kegiatan' => '2026-06-10',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Koordinator Statistik Kecamatan (KSK) bersama mantri tani desa melakukan kegiatan ubinan padi sawah di area persawahan Kecamatan Balung. Metode sampling ubinan ini digunakan untuk mengestimasi produksi gabah kering panen per hektare di wilayah sentra beras Jember.</p>',
            ],
            [
                'nama_kegiatan' => 'Konsultasi Publik Standar Pelayanan Statistik Terpadu BPS Jember',
                'category_slug' => 'agenda-kedinasan',
                'tanggal_kegiatan' => '2026-06-18',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Forum konsultasi publik digelar dengan mengundang berbagai unsur pengguna data, termasuk akademisi, jurnalis, perwakilan LSM, dan pengusaha. Forum ini bertujuan menyerap masukan untuk meningkatkan kecepatan, transparansi tarif PNBP nol rupiah untuk mahasiswa, dan keramahan layanan.</p>',
            ],
            [
                'nama_kegiatan' => 'Pelatihan Pemetaan dan Pemutakhiran Kerangka Geospasial Wilkerstat',
                'category_slug' => 'survei-sensus',
                'tanggal_kegiatan' => '2026-06-25',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>BPS Kabupaten Jember memberikan pembekalan teknis penggunaan aplikasi pemetaan mobile kepada puluhan surveyor pemetaan. Pemutakhiran batas satuan lingkungan setempat (SLS) berbasis GPS ini menjadi pondasi spasial penting bagi sensus dan survei nasional berikutnya.</p>',
            ],
            [
                'nama_kegiatan' => 'Rilis Publikasi Statistik Daerah Kabupaten Jember Tahun 2026',
                'category_slug' => 'rilis-statistik',
                'tanggal_kegiatan' => '2026-07-05',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>BPS Jember secara resmi menerbitkan publikasi tematik "Statistik Daerah Kabupaten Jember 2026". Publikasi ini dirancang dengan gaya penyajian infografis ringkas dan ulasan deskriptif populer agar mudah dipahami oleh perencana kebijakan maupun masyarakat awam.</p>',
            ],
            [
                'nama_kegiatan' => 'Studi Banding Pengelolaan Pojok Statistik Bersama BPS Kabupaten Banyuwangi',
                'category_slug' => 'agenda-kedinasan',
                'tanggal_kegiatan' => '2026-07-14',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Delegasi BPS Kabupaten Banyuwangi melakukan kunjungan kerja ke kantor BPS Jember guna mempelajari strategi inovasi pengelolaan perpustakaan digital, pemanfaatan bot pelayanan data mandiri, dan sinergi kemitraan kampus mitra Pojok Statistik.</p>',
            ],
            [
                'nama_kegiatan' => 'Sosialisasi Survei Kepuasan Konsumen Terhadap Layanan Publik BPS',
                'category_slug' => 'sosialisasi-edukasi',
                'tanggal_kegiatan' => '2026-07-22',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>BPS Jember memaparkan capaian Indeks Kepuasan Konsumen (IKK) dan Indeks Persepsi Anti Korupsi (IPAK) semesteran yang mencatatkan hasil kategori "Sangat Baik". Pihak internal BPS berkomitmen terus menjaga integritas pelayanan publik tanpa pungli dan gratifikasi.</p>',
            ],
            [
                'nama_kegiatan' => 'FGD Penyusunan Indikator Ketenagakerjaan dan Kualitas SDM Jember',
                'category_slug' => 'rilis-statistik',
                'tanggal_kegiatan' => '2026-08-11',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>BPS bersama Dinas Tenaga Kerja dan Bappeda menggelar diskusi mendalam terkait pergeseran tren serapan tenaga kerja sektor pertanian ke sektor jasa di perkotaan Jember. Data ini dijadikan pijakan penyusunan program pelatihan vokasi tenaga kerja muda.</p>',
            ],
            [
                'nama_kegiatan' => 'Bimtek Pemanfaatan Aplikasi Romantik Online untuk Pengusulan Kegiatan Statistik',
                'category_slug' => 'pembinaan-sektoral',
                'tanggal_kegiatan' => '2026-08-20',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Guna mempermudah pengusulan rekomendasi survei sektoral oleh instansi pemkab, tim sistem informasi BPS memberikan bimbingan teknis tahap dua aplikasi Rekomendasi Kegiatan Statistik (Romantik) sehingga tidak ada lagi duplikasi survei antarinstansi.</p>',
            ],
            [
                'nama_kegiatan' => 'Pemberian Penghargaan Insan Statistik Berprestasi dan Agen Perubahan BPS Jember',
                'category_slug' => 'agenda-kedinasan',
                'tanggal_kegiatan' => '2026-09-02',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Manajemen BPS Kabupaten Jember memberikan apresiasi penghargaan kepada pegawai teladan, pencacah mitra terbaik, dan agen perubahan terpilih. Penghargaan ini menjadi pemicu motivasi untuk terus meningkatkan etos kerja BerAKHLAK dalam pengabdian kepada negeri.</p>',
            ],
            [
                'nama_kegiatan' => 'Survei Pola Distribusi Perdagangan Komoditas Strategis Cabai dan Beras',
                'category_slug' => 'survei-sensus',
                'tanggal_kegiatan' => '2026-09-12',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Tim Statistik Distribusi melakukan penelusuran rantai pasok dan marjin perdagangan komoditas cabai rawit dan beras dari tingkat produsen, pedagang pengumpul, grosir hingga pengecer akhir di wilayah Jember bagian selatan.</p>',
            ],
            [
                'nama_kegiatan' => 'BPS Jember Luncurkan Dashboard Interaktif Indikator Makro Ekonomi Daerah',
                'category_slug' => 'rilis-statistik',
                'tanggal_kegiatan' => '2026-09-19',
                'status' => Berita::STATUS_PUBLISHED,
                'narasi' => '<p>Sebagai wujud kemudahan akses publik, BPS merilis dashboard visualisasi real-time yang memuat indikator makro: IPM, inflasi, PDRB, kemiskinan, dan ketenagakerjaan. Dashboard ini dapat diakses langsung oleh warga melalui perangkat ponsel pintar.</p>',
            ],
            [
                'nama_kegiatan' => 'Bincang Statistik: Membedah Indeks Pembangunan Manusia (IPM) Kabupaten Jember',
                'category_slug' => 'sosialisasi-edukasi',
                'tanggal_kegiatan' => '2026-10-08',
                'status' => Berita::STATUS_DRAFT,
                'narasi' => '<p>Acara podcast live interaktif "Bincang Statistik" membahas capaian Indeks Pembangunan Manusia Jember, meliputi aspek angka harapan hidup, harapan lama sekolah, dan rata-rata pengeluaran per kapita. Dialog mengundang antusiasme pertanyaan warganet di kanal media sosial BPS.</p>',
            ],
            [
                'nama_kegiatan' => 'Pelepasan Mahasiswa Magang Merdeka Belajar Kampus Merdeka (MBKM) Tahun 2026',
                'category_slug' => 'agenda-kedinasan',
                'tanggal_kegiatan' => '2026-10-25',
                'status' => Berita::STATUS_DRAFT,
                'narasi' => '<p>Kepala BPS Kabupaten Jember secara resmi menutup program magang MBKM mahasiswa jurusan Matematika, Sistem Informasi, dan Agribisnis. Mahasiswa telah sukses membantu digitalisasi metadata, penyusunan infografis publikasi, dan verifikasi lapangan statistik daerah.</p>',
            ],
        ];

        foreach ($beritas as $item) {
            $slug = Str::slug($item['nama_kegiatan']);
            $categoryId = $categoryMap[$item['category_slug']] ?? null;
            $excerpt = Str::limit(strip_tags($item['narasi']), 150);

            $existing = Berita::where('slug', $slug)
                ->orWhere('nama_kegiatan', $item['nama_kegiatan'])
                ->first();

            $payload = [
                'nama_kegiatan' => $item['nama_kegiatan'],
                'slug' => $slug,
                'berita_category_id' => $categoryId,
                'foto_kegiatan' => 'assets/images/bg-berita.webp',
                'tanggal_kegiatan' => $item['tanggal_kegiatan'],
                'excerpt' => $excerpt,
                'narasi' => $item['narasi'],
                'status' => $item['status'],
            ];

            if ($existing) {
                $existing->update($payload);
            } else {
                Berita::create($payload);
            }
        }
    }
}
