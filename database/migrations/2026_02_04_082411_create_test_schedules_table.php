<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->date('test_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('location');
            $table->integer('quota')->default(50);
            $table->integer('registered')->default(0);
            $table->boolean('is_available')->default(true);
            $table->date('registration_open')->nullable();
            $table->date('registration_close')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_schedules');
    }
};