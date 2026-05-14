<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('mahasiswa', 'semester')) {
            Schema::table('mahasiswa', function (Blueprint $table) {
                $table->string('semester')->nullable()->after('nama');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('mahasiswa', 'semester')) {
            Schema::table('mahasiswa', function (Blueprint $table) {
                $table->dropColumn('semester');
            });
        }
    }
};