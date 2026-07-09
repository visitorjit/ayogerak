<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_mitras', function (Blueprint $table) {

            $table->id();

            $table->string('nama_pemilik');

            $table->string('email');

            $table->string('telepon');

            $table->string('nama_lapangan');

            $table->string('olahraga');

            $table->text('alamat');

            $table->text('deskripsi')->nullable();

            $table->enum('status', [
                'pending',
                'approved',
                'rejected'
            ])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_mitras');
    }
};