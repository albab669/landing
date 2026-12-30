<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajars', function (Blueprint $table): void {
            $table->id();
            $table->string('nama');
            $table->string('jawatan');
            $table->string('kelayakan');
            $table->string('pengalaman');
            $table->string('kepakaran');
            $table->string('inisial', 5);
            $table->unsignedSmallInteger('susunan')->default(0);
            $table->boolean('aktif')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajars');
    }
};
