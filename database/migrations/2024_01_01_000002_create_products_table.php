<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price_per_box', 12, 2);
            $table->unsignedInteger('units_per_box')->default(1);
            $table->decimal('box_length_cm', 8, 2)->nullable();
            $table->decimal('box_width_cm', 8, 2)->nullable();
            $table->decimal('box_height_cm', 8, 2)->nullable();
            $table->decimal('box_weight_kg', 8, 2)->nullable();
            $table->json('images')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
