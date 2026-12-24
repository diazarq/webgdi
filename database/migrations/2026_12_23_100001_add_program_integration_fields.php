<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('program_implementasi')) {
            Schema::table('program_implementasi', function (Blueprint $table) {
                if (!Schema::hasColumn('program_implementasi', 'pic_name')) {
                    $table->string('pic_name', 120)->nullable()->after('url_program');
                }
                if (!Schema::hasColumn('program_implementasi', 'pic_phone')) {
                    $table->string('pic_phone', 40)->nullable()->after('pic_name');
                }
                if (!Schema::hasColumn('program_implementasi', 'instagram_handle')) {
                    $table->string('instagram_handle', 80)->nullable()->after('pic_phone');
                }
                if (!Schema::hasColumn('program_implementasi', 'cover_image')) {
                    $table->string('cover_image', 255)->nullable()->after('logo_image');
                }
            });
        }

        if (Schema::hasTable('program_dokumentasi')) {
            Schema::table('program_dokumentasi', function (Blueprint $table) {
                if (!Schema::hasColumn('program_dokumentasi', 'pic_name')) {
                    $table->string('pic_name', 120)->nullable()->after('ashnaf');
                }
                if (!Schema::hasColumn('program_dokumentasi', 'pic_phone')) {
                    $table->string('pic_phone', 40)->nullable()->after('pic_name');
                }
            });
        }

        if (Schema::hasTable('program_timelines')) {
            Schema::table('program_timelines', function (Blueprint $table) {
                if (!Schema::hasColumn('program_timelines', 'program_dokumentasi_id')) {
                    $table->unsignedBigInteger('program_dokumentasi_id')->nullable()->after('program')->index();
                }
                if (!Schema::hasColumn('program_timelines', 'date_label')) {
                    $table->string('date_label', 60)->nullable()->after('program_dokumentasi_id');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('program_implementasi')) {
            Schema::table('program_implementasi', function (Blueprint $table) {
                foreach (['pic_name', 'pic_phone', 'instagram_handle', 'cover_image'] as $col) {
                    if (Schema::hasColumn('program_implementasi', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('program_dokumentasi')) {
            Schema::table('program_dokumentasi', function (Blueprint $table) {
                foreach (['pic_name', 'pic_phone'] as $col) {
                    if (Schema::hasColumn('program_dokumentasi', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('program_timelines')) {
            Schema::table('program_timelines', function (Blueprint $table) {
                foreach (['program_dokumentasi_id', 'date_label'] as $col) {
                    if (Schema::hasColumn('program_timelines', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
