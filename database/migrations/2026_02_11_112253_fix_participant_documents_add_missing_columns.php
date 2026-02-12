<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participant_documents', function (Blueprint $table) {
            // Cek dan tambah kolom yang belum ada

            if (!Schema::hasColumn('participant_documents', 'ijazah')) {
                $table->string('ijazah')->nullable()->after('photo');
            }

            if (!Schema::hasColumn('participant_documents', 'ijazah_verified')) {
                $table->boolean('ijazah_verified')->default(false)->after('ijazah');
            }

            if (!Schema::hasColumn('participant_documents', 'photo_verified')) {
                $table->boolean('photo_verified')->default(false)->after('photo');
            }

            if (!Schema::hasColumn('participant_documents', 'all_verified')) {
                $table->boolean('all_verified')->default(false);
            }

            if (!Schema::hasColumn('participant_documents', 'verified_at')) {
                $table->timestamp('verified_at')->nullable();
            }

            if (!Schema::hasColumn('participant_documents', 'verified_by')) {
                $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            }

            if (!Schema::hasColumn('participant_documents', 'verification_notes')) {
                $table->text('verification_notes')->nullable();
            }

            // Hapus id_card jika masih ada
            if (Schema::hasColumn('participant_documents', 'id_card')) {
                $table->dropColumn('id_card');
            }

            if (Schema::hasColumn('participant_documents', 'id_card_verified')) {
                $table->dropColumn('id_card_verified');
            }
        });

        // Tambah kolom alumni di registrations jika belum ada
        Schema::table('registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('registrations', 'is_alumni')) {
                $table->boolean('is_alumni')->default(false)->after('test_reason');
            }
            if (!Schema::hasColumn('registrations', 'discount_percentage')) {
                $table->decimal('discount_percentage', 5, 2)->default(0)->after('is_alumni');
            }
            if (!Schema::hasColumn('registrations', 'final_price')) {
                $table->decimal('final_price', 15, 2)->nullable()->after('discount_percentage');
            }
            if (!Schema::hasColumn('registrations', 'alumni_verified')) {
                $table->boolean('alumni_verified')->default(false)->after('final_price');
            }
            if (!Schema::hasColumn('registrations', 'schedule_selected')) {
                $table->boolean('schedule_selected')->default(false)->after('alumni_verified');
            }
        });
    }

    public function down(): void
    {
        Schema::table('participant_documents', function (Blueprint $table) {
            $table->dropColumn(['ijazah', 'ijazah_verified']);
            $table->string('id_card')->nullable();
            $table->boolean('id_card_verified')->default(false);
        });
    }
};