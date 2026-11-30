<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leave_requests', function (Blueprint $table): void {
            $table->foreignId('jadwal_id')->nullable()->after('user_id')->constrained('jadwal_pelajaran')->nullOnDelete();
            $table->string('reason_category', 40)->nullable()->after('reason');
        });
    }

    public function down(): void
    {
        Schema::table('leave_requests', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('jadwal_id');
            $table->dropColumn('reason_category');
        });
    }
};
