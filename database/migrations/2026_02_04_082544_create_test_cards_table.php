<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained()->onDelete('cascade');
            
            $table->string('card_number')->unique();
            $table->string('qr_code')->nullable();
            $table->timestamp('generated_at')->nullable();
            $table->timestamp('printed_at')->nullable();
            $table->integer('print_count')->default(0);
            
            $table->timestamps();
            
            $table->index('card_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_cards');
    }
};