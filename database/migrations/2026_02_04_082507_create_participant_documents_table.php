<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participant_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained()->onDelete('cascade');
            
            $table->string('photo')->nullable(); // Pas foto
            $table->string('id_card')->nullable(); // KTP/SIM/Passport
            $table->string('student_card')->nullable(); // Kartu mahasiswa (optional)
            $table->string('supporting_document')->nullable(); // Dokumen pendukung lain
            
            $table->boolean('photo_verified')->default(false);
            $table->boolean('id_card_verified')->default(false);
            $table->boolean('all_verified')->default(false);
            
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('verification_notes')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participant_documents');
    }
};