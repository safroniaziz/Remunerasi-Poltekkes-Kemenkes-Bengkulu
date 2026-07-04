<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jabatan_ds', function (Blueprint $table) {
            if (! Schema::hasColumn('jabatan_ds', 'maksimum_kelebihan_poin')) {
                $table->string('maksimum_kelebihan_poin')->nullable()->after('gaji_blu');
            }
            if (! Schema::hasColumn('jabatan_ds', 'job_value')) {
                $table->string('job_value')->nullable()->after('maksimum_kelebihan_poin');
            }
        });

        Schema::table('jabatan_dts', function (Blueprint $table) {
            if (! Schema::hasColumn('jabatan_dts', 'maksimum_kelebihan_poin')) {
                $table->string('maksimum_kelebihan_poin')->nullable()->after('gaji_blu');
            }
            if (! Schema::hasColumn('jabatan_dts', 'job_value')) {
                $table->string('job_value')->nullable()->after('maksimum_kelebihan_poin');
            }
        });
    }

    public function down(): void
    {
        Schema::table('jabatan_ds', function (Blueprint $table) {
            $table->dropColumn(['maksimum_kelebihan_poin', 'job_value']);
        });

        Schema::table('jabatan_dts', function (Blueprint $table) {
            $table->dropColumn(['maksimum_kelebihan_poin', 'job_value']);
        });
    }
};
