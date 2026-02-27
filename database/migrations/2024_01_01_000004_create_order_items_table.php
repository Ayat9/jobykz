<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name_snapshot');
            $table->string('sku_snapshot')->nullable();
            $table->decimal('price_per_box_snapshot', 12, 2);
            $table->unsignedInteger('boxes');
            $table->unsignedInteger('units_per_box_snapshot')->default(1);
            $table->unsignedInteger('total_units')->default(0);
            $table->decimal('box_weight_kg_snapshot', 8, 2)->nullable();
            $table->decimal('total_weight_kg', 12, 2)->default(0);
            $table->decimal('box_volume_m3_snapshot', 12, 6)->nullable();
            $table->decimal('total_volume_m3', 12, 6)->default(0);
            $table->decimal('line_total', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
