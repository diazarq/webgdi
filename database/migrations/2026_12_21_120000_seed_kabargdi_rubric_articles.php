<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function articles(): array
    {
        return [
            // ================= GDINews (6 artikel) =================
            [
                'slug'         => 'laporan-penyaluran-zakat',
                'title'        => 'Laporan Penyaluran Zakat',
                'featured_img' => 'images/blog/panas.jpg',
                'jenis'        => 'gdinews',
                'kategori'     => 'GDINews',
                'date_publish' => '2026-04-18 09:00:00',
                'content'      => '<p>Transparansi penyaluran zakat, infak, dan sedekah para donatur kepada delapan asnaf di berbagai wilayah sepanjang triwulan ini berjalan sesuai rencana dan amanah syariah.</p><p>Setiap program penyaluran didokumentasikan secara berkala mulai dari proses verifikasi penerima manfaat, distribusi di lapangan, hingga pelaporan publik agar para muzakki dan donatur dapat memantau langsung dampak kebaikan yang ditunaikan melalui LAZ Graha Dhuafa Indonesia.</p>',
            ],
            [
                'slug'         => 'program-pemberdayaan-desa-binaan',
                'title'        => 'Program Pemberdayaan Desa Binaan',
                'featured_img' => 'images/blog/sedekah-ramadhan.jpg',
                'jenis'        => 'gdinews',
                'kategori'     => 'GDINews',
                'date_publish' => '2026-04-25 09:00:00',
                'content'      => '<p>Pelatihan keterampilan dan pemberian modal usaha mikro bagi keluarga dhuafa di desa binaan agar mampu berdiri sendiri secara ekonomi secara berkelanjutan.</p><p>Melalui pendampingan rutin bersama mentor dan relawan, warga desa binaan didorong mengembangkan potensi lokal sehingga taraf hidup keluarga meningkat dan kelak dapat bertransformasi dari mustahik menjadi muzakki.</p>',
            ],
            [
                'slug'         => 'qurban-tahunan-daging-sampai-ke-pelosok',
                'title'        => 'Qurban Tahunan: Daging Sampai ke Pelosok',
                'featured_img' => 'images/blog/wow.jpeg',
                'jenis'        => 'gdinews',
                'kategori'     => 'GDINews',
                'date_publish' => '2026-02-28 09:00:00',
                'content'      => '<p>Penyaluran daging qurban ke desa-desa terpencil yang jarang mendapat jatah qurban, dibagikan tepat pada momen Hari Raya Idul Adha dan hari Tasyrik.</p><p>Sebagian daging qurban juga diolah menjadi pangan tahan lama agar dapat menjangkau masyarakat dhuafa di wilayah pelosok nusantara dalam kondisi segar dan layak konsumsi.</p>',
            ],
            [
                'slug'         => 'donasi-alat-tulis-ke-sekolah-dhuafa',
                'title'        => 'Donasi Alat Tulis ke Sekolah Dhuafa',
                'featured_img' => 'images/blog/rice-learnreliggions-com.jpg',
                'jenis'        => 'gdinews',
                'kategori'     => 'GDINews',
                'date_publish' => '2026-02-05 09:00:00',
                'content'      => '<p>Pengadaan buku, alat tulis, dan tas sekolah bagi siswa-siswi dhuafa agar semangat belajar mereka tidak pernah padam di tengah keterbatasan ekonomi keluarga.</p><p>Dukungan perlengkapan pendidikan ini disalurkan secara bertahap ke sekolah, madrasah, dan rumah belajar mitra di wilayah binaan Graha Dhuafa Indonesia.</p>',
            ],
            [
                'slug'         => 'bantuan-korban-bencana-alam',
                'title'        => 'Bantuan Korban Bencana Alam',
                'featured_img' => 'images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg',
                'jenis'        => 'gdinews',
                'kategori'     => 'GDINews',
                'date_publish' => '2025-12-29 09:00:00',
                'content'      => '<p>Respon cepat penyaluran bantuan logistik, sandang, dan layanan dapur umum bagi warga terdampak bencana alam di berbagai titik prioritas.</p><p>Tim relawan berkoordinasi langsung dengan masyarakat dan pihak terkait di lapangan untuk memastikan kebutuhan pokok serta pemulihan awal penyintas tertangani dengan baik.</p>',
            ],
            [
                'slug'         => 'ambulance-gratis-24-jam',
                'title'        => 'Ambulance Gratis 24 Jam',
                'featured_img' => 'images/blog/panas.jpg',
                'jenis'        => 'gdinews',
                'kategori'     => 'GDINews',
                'date_publish' => '2025-12-21 09:00:00',
                'content'      => '<p>Layanan ambulance gratis siap sedia 24 jam untuk memudahkan akses kesehatan dan mobilitas pasien bagi masyarakat dhuafa yang membutuhkan.</p><p>Dukungan operasional dari para donatur memungkinkan armada kesehatan terus melayani pengantaran pasien, rujukan darurat, maupun layanan kemanusiaan tanpa dipungut biaya.</p>',
            ],

            // ================= GDIJourney (6 artikel) =================
            [
                'slug'         => 'ekspedisi-tebar-al-quran-untuk-pedalaman',
                'title'        => 'Ekspedisi Tebar Al-Quran untuk Pedalaman',
                'featured_img' => 'images/blog/rice-learnreliggions-com.jpg',
                'jenis'        => 'gdijourney',
                'kategori'     => 'GDIJourney',
                'date_publish' => '2026-03-30 09:00:00',
                'content'      => '<p>Menyalurkan ratusan mushaf Al-Quran ke wilayah pedalaman sebagai langkah menumbuhkan generasi Qurani yang tinggi ilmu dan akhlaknya.</p><p>Dalam perjalanan panjang menuju pelosok, tim relawan menyaksikan langsung antusiasme santri dan guru ngaji yang sebelumnya harus bergantian menggunakan mushaf yang sudah lusuh.</p>',
            ],
            [
                'slug'         => 'wakaf-sumur-bersih-untuk-desa-terisolasi',
                'title'        => 'Wakaf Sumur Bersih untuk Desa Terisolasi',
                'featured_img' => 'images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg',
                'jenis'        => 'gdijourney',
                'kategori'     => 'GDIJourney',
                'date_publish' => '2026-03-21 09:00:00',
                'content'      => '<p>Wakaf sumur bor memberikan akses air bersih bagi warga desa terpencil, memudahkan ibadah sekaligus memenuhi kebutuhan harian keluarga.</p><p>Kisah perjuangan warga yang sebelumnya menempuh jarak jauh demi seember air kini berubah menjadi rasa syukur saat aliran air bersih akhirnya hadir di tengah desa.</p>',
            ],
            [
                'slug'         => 'jumat-berkah-berbagi-500-nasi-kotak',
                'title'        => 'Jumat Berkah: Berbagi 500 Nasi Kotak',
                'featured_img' => 'images/blog/cat.jpg',
                'jenis'        => 'gdijourney',
                'kategori'     => 'GDIJourney',
                'date_publish' => '2026-03-14 09:00:00',
                'content'      => '<p>Setiap Jumat, relawan membagikan nasi kotak gratis kepada pekerja harian dan masyarakat dhuafa di sekitar kota sebagai amal jariyah yang berkesinambungan.</p><p>Senyum hangat para penerima manfaat di setiap sudut jalan menjadi pengingat bahwa kebaikan sederhana mampu menghadirkan kelegaan besar.</p>',
            ],
            [
                'slug'         => 'santunan-anak-yatim-dan-dhuafa',
                'title'        => 'Santunan Anak Yatim & Dhuafa',
                'featured_img' => 'images/blog/2e10e7a278d7e5b7b0bf939a2399f97a.jpg',
                'jenis'        => 'gdijourney',
                'kategori'     => 'GDIJourney',
                'date_publish' => '2026-04-10 09:00:00',
                'content'      => '<p>Program santunan rutin untuk anak yatim dan dhuafa sebagai wujud kepedulian bersama dalam merangkul serta meringankan beban saudara kita.</p><p>Kebersamaan yang terjalin selama penyaluran santunan memberikan dorongan semangat baru bagi anak-anak binaan untuk terus tekun belajar dan meraih masa depan yang cerah.</p>',
            ],
            [
                'slug'         => 'pelatihan-menjahit-untuk-ibu-rumah-tangga',
                'title'        => 'Pelatihan Menjahit untuk Ibu Rumah Tangga',
                'featured_img' => 'images/blog/sedekah-ramadhan.jpg',
                'jenis'        => 'gdijourney',
                'kategori'     => 'GDIJourney',
                'date_publish' => '2026-02-12 09:00:00',
                'content'      => '<p>Pelatihan keterampilan menjahit bagi ibu-ibu dhuafa agar mampu menghasilkan pemasukan tambahan bagi keluarga dari rumah.</p><p>Perjalanan belajar dari mengenal pola dasar hingga memproduksi pesanan pertama menjadi bukti nyata bahwa pendampingan yang konsisten melahirkan kemandirian.</p>',
            ],
            [
                'slug'         => 'hidroponik-untuk-ketahanan-pangan',
                'title'        => 'Hidroponik untuk Ketahanan Pangan',
                'featured_img' => 'images/blog/wow.jpeg',
                'jenis'        => 'gdijourney',
                'kategori'     => 'GDIJourney',
                'date_publish' => '2026-01-06 09:00:00',
                'content'      => '<p>Pembuatan kebun hidroponik sederhana untuk keluarga dhuafa sebagai sumber sayur sehat sekaligus peluang nilai ekonomi baru.</p><p>Tim lapangan mendampingi warga sejak tahap perakitan instalasi, penyemaian bibit, hingga panen perdana yang turut mempererat gotong royong antar tetangga.</p>',
            ],

            // ================= GDISalam (6 artikel) =================
            [
                'slug'         => 'kajian-zakat-penghapus-dosa',
                'title'        => 'Kajian: Zakat Penghapus Dosa',
                'featured_img' => 'images/blog/qiyamullail.jpg',
                'jenis'        => 'gdisalam',
                'kategori'     => 'GDISalam',
                'date_publish' => '2026-04-05 09:00:00',
                'content'      => '<p>Membahas hikmah zakat dan kedudukannya sebagai pembersih harta sekaligus penghapus dosa dalam menumbuhkan ketenangan jiwa.</p><p>Melalui pemahaman fiqih zakat yang benar, setiap Muslim diajak menunaikan kewajibannya dengan penuh keikhlasan sehingga harta menjadi lebih berkah dan bermanfaat luas bagi umat.</p>',
            ],
            [
                'slug'         => 'beasiswa-pendidikan-anak-yatim',
                'title'        => 'Beasiswa Pendidikan Anak Yatim',
                'featured_img' => 'images/blog/download (4).jpeg',
                'jenis'        => 'gdisalam',
                'kategori'     => 'GDISalam',
                'date_publish' => '2026-03-07 09:00:00',
                'content'      => '<p>Program beasiswa pendidikan dari jenjang SD hingga SMA bagi anak yatim berprestasi agar tetap semangat meraih cita-cita tinggi.</p><p>Dalam pandangan Islam, memuliakan dan memastikan pendidikan anak yatim merupakan investasi kebaikan yang membawa keberkahan bagi generasi penerus bangsa.</p>',
            ],
            [
                'slug'         => 'pembangunan-mushaf-al-quran-desa',
                'title'        => 'Pembangunan Mushaf Al-Quran Desa',
                'featured_img' => 'images/blog/qiyamullail.jpg',
                'jenis'        => 'gdisalam',
                'kategori'     => 'GDISalam',
                'date_publish' => '2026-02-20 09:00:00',
                'content'      => '<p>Pembangunan mushala dan TPA untuk menghidupkan kembali semangat belajar Al-Quran di lingkungan desa binaan yayasan.</p><p>Menghidupkan majelis ilmu dan rumah Al-Quran menjadi bagian penting dalam menjaga nilai-nilai akhlak mulia serta memperkuat ketahanan spiritual keluarga Muslim.</p>',
            ],
            [
                'slug'         => 'kajian-bulanan-sabar-dan-syukur',
                'title'        => 'Kajian Bulanan: Sabar dan Syukur',
                'featured_img' => 'images/blog/qiyamullail.jpg',
                'jenis'        => 'gdisalam',
                'kategori'     => 'GDISalam',
                'date_publish' => '2026-01-28 09:00:00',
                'content'      => '<p>Kajian rutin bulanan membedah makna sabar dan syukur sebagai kunci ketenangan hati dalam menghadapi lika-liku kehidupan.</p><p>Dengan memadukan kesabaran saat diuji dan rasa syukur ketika diberi kelapangan, seorang mukmin tetap kuat beramal dan menebarkan manfaat kepada sesama.</p>',
            ],
            [
                'slug'         => 'buka-puasa-bersama-anak-yatim',
                'title'        => 'Buka Puasa Bersama Anak Yatim',
                'featured_img' => 'images/blog/cat.jpg',
                'jenis'        => 'gdisalam',
                'kategori'     => 'GDISalam',
                'date_publish' => '2026-01-20 09:00:00',
                'content'      => '<p>Menghadirkan kebersamaan berbuka puasa dan tausiyah hangat bersama anak-anak yatim binaan di momentum penuh berkah.</p><p>Pesan kepedulian dan ukhuwah yang terbangun dalam majelis ini menguatkan hati sekaligus menanamkan nilai berbagi sejak usia dini.</p>',
            ],
            [
                'slug'         => 'lomba-tahfiz-anak-berprestasi',
                'title'        => 'Lomba Tahfiz Anak Berprestasi',
                'featured_img' => 'images/blog/download (4).jpeg',
                'jenis'        => 'gdisalam',
                'kategori'     => 'GDISalam',
                'date_publish' => '2026-01-13 09:00:00',
                'content'      => '<p>Ajang kompetisi hafalan Al-Quran juz 30 bagi anak-anak dalam rangka memotivasi generasi cinta Al-Quran dan berakhlak mulia.</p><p>Melalui apresiasi serta bimbingan para asatidz, peserta diharapkan semakin mencintai murojaah dan mengamalkan nilai-nilai Qurani dalam keseharian.</p>',
            ],
        ];
    }

    public function up()
    {
        if (!Schema::hasTable('blogs')) {
            return;
        }

        $now = now();
        foreach ($this->articles() as $article) {
            $exists = DB::table('blogs')->where('slug', $article['slug'])->exists();
            if (!$exists) {
                DB::table('blogs')->insert(array_merge($article, [
                    'page_type'  => 'page',
                    'status'     => 'publish',
                    'author'     => 'Tim Publikasi LAZ GDI',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }
        }
    }

    public function down()
    {
        if (!Schema::hasTable('blogs')) {
            return;
        }

        $slugs = array_column($this->articles(), 'slug');
        DB::table('blogs')->whereIn('slug', $slugs)->delete();
    }
};
