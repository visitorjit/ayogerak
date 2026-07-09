<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            $table->string('metode_pembayaran')
                ->nullable()
                ->after('total_bayar');

            $table->string('bukti_pembayaran')
                ->nullable()
                ->after('metode_pembayaran');

            $table->timestamp('tanggal_upload_bukti')
                ->nullable()
                ->after('bukti_pembayaran');

            $table->text('catatan_pembayaran')
                ->nullable()
                ->after('tanggal_upload_bukti');

            $table->timestamp('tanggal_verifikasi')
                ->nullable()
                ->after('catatan_pembayaran');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            $table->dropColumn([
                'metode_pembayaran',
                'bukti_pembayaran',
                'tanggal_upload_bukti',
                'catatan_pembayaran',
                'tanggal_verifikasi',
            ]);

        });
    }
};