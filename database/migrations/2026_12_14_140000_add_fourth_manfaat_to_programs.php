<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('program_manfaat')) {
            return;
        }

        $implIds = Schema::hasTable('program_implementasi')
            ? DB::table('program_implementasi')->pluck('id', 'slug')->all()
            : [];

        $now = now();
        $entries = [
            [
                'program'                 => 'budaya',
                'program_implementasi_id' => $implIds['budaya'] ?? null,
                'program_dokumentasi_id'  => null,
                'urutan'                  => 4,
                'judul'                   => "Memperluas Syiar & Pendidikan Qur'ani",
                'deskripsi'               => "Mendukung pengadaan mushaf, apresiasi guru ngaji, serta kegiatan keislaman yang menumbuhkan nilai Qur'ani di tengah masyarakat.",
            ],
            [
                'program'                 => 'cinta',
                'program_implementasi_id' => $implIds['cinta'] ?? null,
                'program_dokumentasi_id'  => null,
                'urutan'                  => 4,
                'judul'                   => 'Mempererat Solidaritas & Kepedulian Sosial',
                'deskripsi'               => 'Menghubungkan donatur, relawan, dan komunitas untuk bergotong royong menghadirkan harapan bagi keluarga prasejahtera di berbagai wilayah.',
            ],
            [
                'program'                 => 'senyum',
                'program_implementasi_id' => $implIds['senyum'] ?? null,
                'program_dokumentasi_id'  => null,
                'urutan'                  => 4,
                'judul'                   => 'Menumbuhkan Harapan & Masa Depan Cerah',
                'deskripsi'               => 'Pendampingan berkelanjutan serta perhatian penuh kasih membantu anak-anak yatim dan dhuafa tumbuh percaya diri menggapai cita-citanya.',
            ],
        ];

        foreach ($entries as $entry) {
            $exists = DB::table('program_manfaat')
                ->where('program', $entry['program'])
                ->whereNull('program_dokumentasi_id')
                ->where('judul', $entry['judul'])
                ->exists();

            if (!$exists) {
                DB::table('program_manfaat')->insert(array_merge($entry, [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }
        }
    }

    public function down()
    {
        if (!Schema::hasTable('program_manfaat')) {
            return;
        }

        $targets = [
            'budaya' => "Memperluas Syiar & Pendidikan Qur'ani",
            'cinta'  => 'Mempererat Solidaritas & Kepedulian Sosial',
            'senyum' => 'Menumbuhkan Harapan & Masa Depan Cerah',
        ];

        foreach ($targets as $program => $judul) {
            DB::table('program_manfaat')
                ->where('program', $program)
                ->whereNull('program_dokumentasi_id')
                ->where('judul', $judul)
                ->delete();
        }
    }
};
