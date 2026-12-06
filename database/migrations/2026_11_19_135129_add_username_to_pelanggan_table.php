<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('pelanggan', 'username')) {
            Schema::table('pelanggan', function (Blueprint $table) {
                $table->string('username')->nullable()->after('nama_pelanggan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pelanggan', 'username')) {
            Schema::table('pelanggan', function (Blueprint $table) {
                $table->dropColumn('username');
            });
        }
    }
};