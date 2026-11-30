<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table): void {
            $table->id();
            $table->string('tingkat', 3)->index();
            $table->string('rombel', 5);
            $table->string('ruang', 30);
            $table->unsignedSmallInteger('jumlah_siswa')->default(0);
            $table->foreignId('wali_kelas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedTinyInteger('kehadiran_bulanan')->default(0);
            $table->timestamps();
            $table->unique(['tingkat', 'rombel']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
