<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('phone');
            $table->string('address');
            $table->timestamps();
            $table->index('phone');
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->enum('status', [
                'A_TRAITER', 'CONFIRME', 'ANNULE', 'REPORTE', 'ERRONE', 'INJOIGNABLE',
                'EN_LIVRAISON', 'LIVRE', 'LIVRAISON_ANNULEE', 'LIVRAISON_REPORTEE', 'LIVRAISON_INJOIGNABLE',
                'SUIVI_EN_COURS', 'SUIVI_TERMINE', 'SAV_EFFECTUE', 'SAV_NON_EFFECTUE',
            ])->default('A_TRAITER');
            $table->string('status_comment')->nullable();
            $table->unsignedBigInteger('total')->default(0);
            $table->foreignId('customer_id')->constrained('customers');
            // Assignations
            $table->foreignId('assigned_closer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('assigned_courier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('assigned_service_id')->nullable()->constrained('users')->nullOnDelete();
            // Réduction appliquée
            $table->string('applied_discount_code')->nullable();
            $table->unsignedBigInteger('discount_amount')->default(0);
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products');
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('unit_price');
            $table->timestamps();
        });

        Schema::create('order_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->text('comment')->nullable();
            $table->foreignId('changed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['order_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_logs');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('customers');
    }
};
