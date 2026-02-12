<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participant_documents', function (Blueprint $table) {
            $table->string('ijazah')->nullable(); // Menambahkan kolom ijazah
        });
    }

    public function down(): void
    {
        Schema::table('participant_documents', function (Blueprint $table) {
            $table->dropColumn('ijazah'); // Menghapus kolom ijazah jika rollback migrasi
        });
    }
};
