<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('nama');
            $table->string('kategori')->index();
            $table->string('tahap');
            $table->json('mod');
            $table->unsignedInteger('yuran');
            $table->string('kekerapan');
            $table->string('tempoh');
            $table->string('ikon')->default('bi-book-half');
            $table->text('ringkasan');
            $table->json('sorotan');
            $table->boolean('popular')->default(false);
            $table->boolean('aktif')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
