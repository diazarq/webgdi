<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateProgramTimelinesTable extends Migration
{
    public function up()
    {
        Schema::create('program_timelines', function (Blueprint $table) {
            $table->id();
            $table->string('program', 50)->index();
            $table->string('metric', 60);
            $table->string('unit', 80);
            $table->string('title', 255);
            $table->text('desc');
            $table->string('photo_url', 255)->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->char('status', 1)->default('A');
            $table->timestamps();
        });

        $now = now();
        $rows = [
            // Budaya
            ['program' => 'budaya', 'metric' => '1.200+', 'unit' => 'PELAJAR & SANTRI', 'title' => 'Beasiswa & Perlengkapan Sekolah', 'desc' => 'Beasiswa pendidikan dan perlengkapan sekolah telah tersalurkan ke puluhan madrasah serta sekolah mitra di Bandung Raya dan sekitarnya.', 'urutan' => 1],
            ['program' => 'budaya', 'metric' => '45+',    'unit' => 'MAJELIS & TPQ',    'title' => 'Pembinaan Literasi Qurani', 'desc' => 'Ratusan mushaf Al-Qur\'an baru dan pembinaan literasi Qurani berjalan rutin bersama guru ngaji serta relawan pengajar.', 'urutan' => 2],
            ['program' => 'budaya', 'metric' => '300+',   'unit' => 'GURU NGAJI',       'title' => 'Apresiasi Pendidik Pelosok', 'desc' => 'Dukungan santunan dan paket sembako rutin menguatkan semangat para pengajar Al-Qur\'an di wilayah terpencil.', 'urutan' => 3],
            ['program' => 'budaya', 'metric' => 'NYATA',  'unit' => 'BERKELANJUTAN',    'title' => 'Generasi Unggul & Berkarakter', 'desc' => 'Peningkatan prestasi belajar serta kemandirian santri binaan menjadi bukti nyata dampak keberlanjutan Program Budaya.', 'urutan' => 4],

            // Cinta
            ['program' => 'cinta', 'metric' => '3.500+', 'unit' => 'PAKET PANGAN',     'title' => 'Keluarga Prasejahtera Terbantu', 'desc' => 'Keluarga prasejahtera, lansia, dan janda dhuafa di berbagai titik prioritas telah menerima dukungan pangan pokok secara langsung.', 'urutan' => 1],
            ['program' => 'cinta', 'metric' => '1.800+', 'unit' => 'WARGA TERLAYANI',  'title' => 'Layanan Kesehatan & Gizi Gratis', 'desc' => 'Pemeriksaan medis, konsultasi dokter, dan pemenuhan gizi anak berhasil menjangkau warga rentan di desa binaan.', 'urutan' => 2],
            ['program' => 'cinta', 'metric' => '18',     'unit' => 'TITIK BENCANA',    'title' => 'Aksi Cepat Tanggap Bencana', 'desc' => 'Tim relawan sigap menyalurkan logistik darurat dan dapur umum bagi penyintas bencana di Jawa Barat dan sekitarnya.', 'urutan' => 3],
            ['program' => 'cinta', 'metric' => 'LUAS',   'unit' => 'HINGGA PELOSOK',   'title' => 'Kepedulian yang Menguatkan', 'desc' => 'Jejaring kebaikan Cinta terus menghadirkan senyum harapan bagi anak yatim dan masyarakat yang membutuhkan.', 'urutan' => 4],

            // Senyum
            ['program' => 'senyum', 'metric' => '250+',   'unit' => 'USAHA MIKRO',      'title' => 'Pelaku Usaha Dhuafa Terbina', 'desc' => 'Pedagang kecil dan pengrajin dhuafa telah mendapatkan pendampingan awal serta pemetaan penguatan usaha keluarga.', 'urutan' => 1],
            ['program' => 'senyum', 'metric' => '85%',    'unit' => 'TERAMPIL KELOLA',  'title' => 'Manajemen Keuangan Tertata', 'desc' => 'Pelatihan manajemen keuangan dan pemasaran membuat usaha mitra lebih tertata dan siap berkembang.', 'urutan' => 2],
            ['program' => 'senyum', 'metric' => '180+',   'unit' => 'MODAL PRODUKTIF',  'title' => 'Kapasitas Usaha Meningkat', 'desc' => 'Kapasitas produksi dan omzet harian keluarga binaan meningkat signifikan setelah menerima dukungan sarana usaha.', 'urutan' => 3],
            ['program' => 'senyum', 'metric' => 'MANDIRI','unit' => 'MENUJU MUZAKKI',   'title' => 'Kemandirian Ekonomi Keluarga', 'desc' => 'Semakin banyak keluarga binaan yang mandiri secara ekonomi dan mulai ikut berbagi manfaat bagi sesama.', 'urutan' => 4],
        ];

        foreach ($rows as $row) {
            DB::table('program_timelines')->insert(array_merge($row, [
                'photo_url'  => null,
                'status'     => 'A',
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }

    public function down()
    {
        Schema::dropIfExists('program_timelines');
    }
}
