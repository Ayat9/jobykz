<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();
            $table->string('customer_name');
            $table->string('company_name')->nullable();
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('city')->nullable();
            $table->text('address')->nullable();
            $table->text('comment')->nullable();
            $table->unsignedInteger('total_boxes')->default(0);
            $table->unsignedInteger('total_units')->default(0);
            $table->decimal('total_weight_kg', 12, 2)->default(0);
            $table->decimal('total_volume_m3', 12, 6)->default(0);
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->string('status')->default('new');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
