<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number')->unique();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('test_schedule_id')->nullable()->constrained()->nullOnDelete();

            // Data Peserta
            $table->string('full_name');
            $table->enum('id_type', ['KTP', 'SIM', 'Passport'])->default('KTP');
            $table->string('id_number');
            $table->date('id_validity_period');
            $table->string('mobile_number');
            $table->string('email');
            $table->enum('study_level', [
                'High School',
                'Diploma',
                'Bachelor',
                'Master',
                'Doctoral',
                'Other'
            ]);
            $table->text('test_reason');

            // Alumni (hasil update)
            $table->boolean('is_alumni')->default(false);
            $table->decimal('discount_percentage', 5, 2)->default(0);
            $table->decimal('final_price', 15, 2)->nullable();
            $table->boolean('alumni_verified')->default(false);
            $table->boolean('schedule_selected')->default(false);

            // Status & Approval
            $table->enum('status', [
                'pending',
                'awaiting_payment',
                'payment_submitted',
                'payment_verified',
                'approved',
                'rejected',
                'completed',
                'cancelled'
            ])->default('pending');

            $table->boolean('profile_completed')->default(false);
            $table->boolean('documents_uploaded')->default(false);
            $table->boolean('payment_confirmed')->default(false);
            $table->boolean('card_printed')->default(false);
            $table->boolean('test_completed')->default(false);
            $table->boolean('certificate_downloaded')->default(false);

            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('rejection_reason')->nullable();
            $table->text('admin_notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('registration_number');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
