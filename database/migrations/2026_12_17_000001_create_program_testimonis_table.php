<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateProgramTestimonisTable extends Migration
{
    public function up()
    {
        Schema::create('program_testimonis', function (Blueprint $table) {
            $table->id();
            $table->string('program', 50)->index();
            $table->string('subprogram_slug', 80)->nullable()->index();
            $table->string('program_name', 120);
            $table->string('name', 150);
            $table->string('role', 180)->nullable();
            $table->text('quote');
            $table->string('photo_url', 255)->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->char('status', 1)->default('A');
            $table->timestamps();
        });

        $now = now();
        $rows = [
            // Budaya
            [
                'program'         => 'budaya',
                'subprogram_slug' => 'wakaf-hibah',
                'program_name'    => 'Wakaf & Hibah',
                'name'            => 'Ustadz Hendra Kurniawan',
                'role'            => 'Pengurus Majelis & Madrasah Binaan Bandung',
                'quote'           => 'Alhamdulillah, wakaf produktif dan hibah sarana pendidikan yang disalurkan melalui LAZ Graha Dhuafa Indonesia membuat majelis taklim kami kini jauh lebih layak dan nyaman untuk belajar anak-anak sekitar.',
                'photo_url'       => 'website/assets/images/testimonial/testimonial-two-client-img-1.jpg',
                'urutan'          => 1,
            ],
            [
                'program'         => 'budaya',
                'subprogram_slug' => 'peace-qurban',
                'program_name'    => 'Peace Qurban',
                'name'            => 'Ibu Siti Aminah',
                'role'            => 'Warga Penerima Manfaat Daerah Pelosok',
                'quote'           => 'Di kampung kami jarang sekali masyarakat bisa mencicipi daging qurban. Hadirnya paket rendang dan bakso siap saji dari Peace Qurban benar-benar menghadirkan kebahagiaan sampai ke pelosok.',
                'photo_url'       => 'website/assets/images/testimonial/testimonial-two-client-img-2.jpg',
                'urutan'          => 2,
            ],
            [
                'program'         => 'budaya',
                'subprogram_slug' => 'hadiah-guru-ngaji',
                'program_name'    => 'Hadiah Guru Ngaji & Honorer',
                'name'            => 'Ustadz Abdul Rohman',
                'role'            => 'Guru Ngaji TPQ / Madrasah Pelosok',
                'quote'           => 'Perhatian serta paket hadiah sembako dan santunan ini sangat menguatkan langkah kami. Rasanya perjuangan mengajar anak-anak mengaji setiap sore benar-benar dihargai dan diperhatikan.',
                'photo_url'       => 'website/assets/images/team/team-1-1.jpg',
                'urutan'          => 3,
            ],
            [
                'program'         => 'budaya',
                'subprogram_slug' => 'sedekah-alquran',
                'program_name'    => "Sedekah Al-Qur'an",
                'name'            => 'Ibu Nurhayati',
                'role'            => 'Pembina Rumah Mengaji Desa Binaan',
                'quote'           => 'Sebelumnya banyak mushaf di musholla kami yang sudah sobek dan lapuk. Setelah menerima mushaf baru dari program Sedekah Al-Qur\'an, para santri semakin bersemangat menghafal setiap hari.',
                'photo_url'       => 'website/assets/images/testimonial/testimonial-two-client-img-3.jpg',
                'urutan'          => 4,
            ],
            [
                'program'         => 'budaya',
                'subprogram_slug' => 'bandung-berdzikir',
                'program_name'    => 'Bandung Berdzikir',
                'name'            => 'Bapak Ridwan Fauzi',
                'role'            => 'Jamaah Bandung Berdzikir',
                'quote'           => 'Acara Bandung Berdzikir menjadi malam pergantian tahun paling menenteramkan hati bagi keluarga kami—mengganti hiruk pikuk dengan dzikir akbar, muhasabah, dan kepedulian sosial.',
                'photo_url'       => 'website/assets/images/team/team-1-2.jpg',
                'urutan'          => 5,
            ],

            // Cinta
            [
                'program'         => 'cinta',
                'subprogram_slug' => 'cinta-bersama',
                'program_name'    => 'Cinta Bersama',
                'name'            => 'Sir Lewis Carl Davidson Hamilton',
                'role'            => 'Pembalap Mobil Britania Raya',
                'quote'           => 'Melihat senyum mereka kembali merekah adalah pengalaman yang tidak bisa dibeli dengan apa pun. Saya sudah merasakan sendiri betapa hangatnya berbagi dan turun tangan langsung di sini. Mereka tidak membutuhkan kita yang sempurna, mereka hanya butuh kita yang peduli. Mari ulurkan tangan dan satukan langkah. Karena bersama, kita bisa jadi alasan seseorang tersenyum hari ini.',
                'photo_url'       => 'website/assets/images/testimonial/testimonial-two-client-img-2.jpg',
                'urutan'          => 1,
            ],
            [
                'program'         => 'cinta',
                'subprogram_slug' => 'cinta-bersatu',
                'program_name'    => 'Cinta Bersatu',
                'name'            => 'Bapak Dadan Darmawan',
                'role'            => 'Warga Penyintas Bencana Banjir',
                'quote'           => 'Ketika banjir melanda lingkungan kami, relawan Cinta Bersatu menjadi yang paling sigap datang membawa logistik darurat, air bersih, dan paket kebutuhan keluarga terdampak.',
                'photo_url'       => 'website/assets/images/testimonial/testimonial-two-client-img-1.jpg',
                'urutan'          => 2,
            ],
            [
                'program'         => 'cinta',
                'subprogram_slug' => 'cinta-bergerak',
                'program_name'    => 'Cinta Bergerak',
                'name'            => 'Bapak Ahmad Suryana',
                'role'            => 'Penerima Manfaat Sembako Dhuafa',
                'quote'           => 'Paket sembako dari Cinta Bergerak selalu datang di saat yang tepat dan membantu meringankan kebutuhan dapur kami para lansia dan keluarga prasejahtera.',
                'photo_url'       => 'website/assets/images/team/team-1-2.jpg',
                'urutan'          => 3,
            ],
            [
                'program'         => 'cinta',
                'subprogram_slug' => 'insan-kreatif',
                'program_name'    => 'Insan Kreatif',
                'name'            => 'Bapak Sutarman',
                'role'            => 'Mitra Binaan UMKM Insan Kreatif',
                'quote'           => 'Bantuan gerobak usaha, modal kerja, dan pembinaan rutin dari Insan Kreatif mengubah penghasilan harian kami menjadi jauh lebih stabil untuk memenuhi kebutuhan anak sekolah.',
                'photo_url'       => 'website/assets/images/testimonial/testimonial-two-client-img-4.jpg',
                'urutan'          => 4,
            ],

            // Senyum
            [
                'program'         => 'senyum',
                'subprogram_slug' => 'senyum-bahagia',
                'program_name'    => 'Senyum Bahagia',
                'name'            => 'Ibu Rahmawati',
                'role'            => 'Pendamping Anak Yatim Dhuafa',
                'quote'           => 'Berkat bantuan pendidikan, kesehatan, dan bingkisan dari Senyum Bahagia, adik-adik yatim binaan kami bisa terus bersekolah dengan perlengkapan layak dan penuh percaya diri.',
                'photo_url'       => 'website/assets/images/team/team-1-3.jpg',
                'urutan'          => 1,
            ],
            [
                'program'         => 'senyum',
                'subprogram_slug' => 'senyum-taqwa',
                'program_name'    => 'Senyum Taqwa',
                'name'            => 'Ustadzah Halimah',
                'role'            => 'Pengasuh Pondok Tahfidz Yatim',
                'quote'           => 'Program Senyum Taqwa memberi perhatian besar bagi santri tahfidz—dari nutrisi sehat hingga kebutuhan belajar—sehingga anak-anak bisa fokus menjaga hafalan Al-Qur\'annya.',
                'photo_url'       => 'website/assets/images/testimonial/testimonial-two-client-img-3.jpg',
                'urutan'          => 2,
            ],
            [
                'program'         => 'senyum',
                'subprogram_slug' => 'jumat-berbagi',
                'program_name'    => 'Jumat Berbagi',
                'name'            => 'Kak Fajar Nugraha',
                'role'            => 'Koordinator Relawan Jumat Berbagi',
                'quote'           => 'Setiap hari Jumat menjadi momen yang paling ditunggu anak-anak. Sesi storytelling, murojaah hafalan surat, makanan hangat, serta paket ATK membuat mereka ceria dan termotivasi.',
                'photo_url'       => 'website/assets/images/team/team-1-1.jpg',
                'urutan'          => 3,
            ],
        ];

        foreach ($rows as $row) {
            DB::table('program_testimonis')->insert(array_merge($row, [
                'status'     => 'A',
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }

    public function down()
    {
        Schema::dropIfExists('program_testimonis');
    }
}
