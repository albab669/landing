<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jaduals', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->string('hari')->index();
            $table->string('sesi')->index();
            $table->string('masa');
            $table->string('nama_kelas');
            $table->string('pengajar');
            $table->string('mod');
            $table->unsignedSmallInteger('kekosongan')->default(0);
            $table->boolean('aktif')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jaduals');
    }
};
