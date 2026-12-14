<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('transaksi_peminjamen', 'tanggal_kembali')) {
            Schema::table('transaksi_peminjamen', function (Blueprint $table) {
                $table->date('tanggal_kembali')->nullable()->after('tanggal_peminjaman');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('transaksi_peminjamen', 'tanggal_kembali')) {
            Schema::table('transaksi_peminjamen', function (Blueprint $table) {
                $table->dropColumn('tanggal_kembali');
            });
        }
    }
};
