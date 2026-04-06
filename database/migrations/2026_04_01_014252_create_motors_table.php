<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('motors', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('brand');
            $table->string('model_name');
            $table->string('plate_number')->unique();
            $table->string('color')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->enum('transmission', ['matic', 'manual']);
            $table->unsignedSmallInteger('engine_cc')->nullable();
            $table->decimal('daily_rate', 12, 2);
            $table->enum('status', ['available', 'booked', 'service'])->default('available');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('motors');
    }
};
