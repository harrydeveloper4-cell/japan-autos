<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('make', 50);
            $table->string('model', 50);
            $table->year('year');
            $table->decimal('price', 12, 2);
            $table->integer('mileage')->unsigned();
            $table->enum('fuel_type', ['Petrol', 'Diesel', 'Hybrid', 'Electric', 'CNG', 'LPG'])->default('Petrol');
            $table->enum('transmission', ['Automatic', 'Manual', 'CVT', 'Semi-Automatic'])->default('Automatic');
            $table->string('color', 30)->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['available', 'sold', 'pending'])->default('available');
            $table->boolean('featured')->default(false);
            $table->integer('views')->unsigned()->default(0);
            $table->timestamps();

            $table->index(['make', 'model']);
            $table->index(['price', 'year']);
            $table->index(['status', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
