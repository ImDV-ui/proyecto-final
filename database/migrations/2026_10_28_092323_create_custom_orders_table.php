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
        Schema::create('custom_orders', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('material')->default('PLA');
            $table->string('color')->default('Negro');
            $table->string('approx_dimensions')->nullable();
            $table->integer('infill_percentage')->default(20);
            $table->string('layer_height')->default('0.20 mm');
            $table->string('file_path')->nullable();
            $table->string('file_original_name')->nullable();
            $table->decimal('estimated_price', 8, 2)->nullable();
            $table->decimal('shipping_cost', 8, 2)->default(4.95);
            $table->decimal('total_price', 8, 2)->nullable();
            $table->string('status')->default('solicitud_recibida');
            $table->string('payment_status')->default('pendiente');
            $table->string('payment_method')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->string('tracking_number')->nullable();
            $table->string('shipping_address')->nullable();
            $table->string('shipping_city')->nullable();
            $table->string('shipping_postal_code')->nullable();
            $table->string('shipping_phone')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_orders');
    }
};
