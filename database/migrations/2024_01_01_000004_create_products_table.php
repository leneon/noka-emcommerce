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
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price'); // en plus petite unité (ex: XOF)
            $table->unsignedBigInteger('compare_at')->nullable();
            $table->string('sku')->unique()->nullable();
            $table->unsignedInteger('stock_qty')->default(0);
            $table->enum('status', ['ACTIVE', 'DRAFT'])->default('DRAFT');
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->string('url');
            $table->string('alt')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable(); // ex: "Taille"
            $table->string('value');            // ex: "XL" / "Noir"
            $table->string('sku')->nullable();
            $table->unsignedBigInteger('price')->nullable();
            $table->unsignedInteger('stock_qty')->nullable();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
    }
};
