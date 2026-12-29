<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $table): void {
            $table->id();
            $table->string('no_rujukan')->unique();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->string('nama_penuh');
            $table->string('no_telefon', 30);
            $table->string('emel');
            $table->string('kategori_umur');
            $table->string('mod_pengajian', 30);
            $table->string('tahap_bacaan');
            $table->unsignedInteger('yuran_bulanan');
            $table->text('catatan')->nullable();
            $table->string('status', 30)->default('baharu')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
