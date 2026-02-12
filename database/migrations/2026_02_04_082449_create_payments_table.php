<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_code')->unique();
            $table->foreignId('registration_id')->constrained()->onDelete('cascade');
            
            $table->decimal('amount', 10, 2);
            $table->enum('payment_method', [
                'bank_transfer',
                'cash',
                'other'
            ])->default('bank_transfer');
            
            $table->string('bank_name')->nullable();
            $table->string('account_name')->nullable();
            $table->string('account_number')->nullable();
            
            $table->string('proof_image')->nullable();
            $table->timestamp('payment_date')->nullable();
            
            $table->enum('status', [
                'pending',
                'submitted',
                'verified',
                'rejected'
            ])->default('pending');
            
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('verification_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            
            $table->string('receipt_number')->nullable()->unique();
            $table->timestamp('receipt_printed_at')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('payment_code');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};