<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateProgramSponsorsTable extends Migration
{
    public function up()
    {
        Schema::create('program_sponsors', function (Blueprint $table) {
            $table->id();
            $table->string('program', 50)->default('all')->index();
            $table->string('name', 255);
            $table->string('badge', 100)->nullable();
            $table->string('sub', 255)->nullable();
            $table->string('logo_url', 255)->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->char('status', 1)->default('A');
            $table->timestamps();
        });

        $now = now();
        $rows = [
            ['program' => 'all', 'name' => 'Bank Syariah Indonesia', 'badge' => 'MITRA SYARIAH',    'sub' => 'Dukungan Perbankan Syariah', 'logo_url' => 'images/payment/bsi.png',      'urutan' => 1],
            ['program' => 'all', 'name' => 'Bank Muamalat',          'badge' => 'SPONSOR UTAMA',    'sub' => 'Mitra Penghimpunan ZIS',     'logo_url' => 'images/payment/muamalat.png', 'urutan' => 2],
            ['program' => 'all', 'name' => 'Bank Mandiri',           'badge' => 'MITRA KOLABORASI', 'sub' => 'Sponsor Aktivitas Program',  'logo_url' => 'images/payment/Mandiri.svg',  'urutan' => 3],
            ['program' => 'all', 'name' => 'Bank BCA',               'badge' => 'MITRA PENYALURAN', 'sub' => 'Dukungan Layanan Donasi',    'logo_url' => 'images/payment/bca.png',      'urutan' => 4],
            ['program' => 'all', 'name' => 'Bank BNI',               'badge' => 'MITRA KEBAIKAN',   'sub' => 'Sinergi Program Sosial',     'logo_url' => 'images/payment/bni.png',      'urutan' => 5],
        ];

        foreach ($rows as $row) {
            DB::table('program_sponsors')->insert(array_merge($row, [
                'status'     => 'A',
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }

    public function down()
    {
        Schema::dropIfExists('program_sponsors');
    }
}
