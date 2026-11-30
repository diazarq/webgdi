<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('program_manfaat') && !Schema::hasColumn('program_manfaat', 'icon')) {
            Schema::table('program_manfaat', function (Blueprint $table) {
                $table->string('icon', 150)->nullable()->after('judul');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('program_manfaat') && Schema::hasColumn('program_manfaat', 'icon')) {
            Schema::table('program_manfaat', function (Blueprint $table) {
                $table->dropColumn('icon');
            });
        }
    }
};
