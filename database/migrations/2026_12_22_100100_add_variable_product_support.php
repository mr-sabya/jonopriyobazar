<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('type', 20)->default('simple')->after('slug');
            $table->unsignedBigInteger('attribute_set_id')->nullable()->after('type');
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('sku')->nullable();
            $table->integer('sale_price')->default(0);
            $table->integer('actual_price')->nullable();
            $table->integer('quantity')->default(0);
            $table->boolean('is_stock')->default(true);
            $table->integer('point')->default(0);
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('product_variant_values', function (Blueprint $table) {
            $table->foreignId('product_variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->foreignId('attribute_value_id')->constrained('attribute_values')->cascadeOnDelete();
            $table->primary(['product_variant_id', 'attribute_value_id']);
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->unsignedBigInteger('variant_id')->nullable()->after('product_id');
        });

        Schema::table('orderitems', function (Blueprint $table) {
            $table->unsignedBigInteger('variant_id')->nullable()->after('product_id');
            $table->string('variant_label')->nullable()->after('variant_id');
        });
    }

    public function down(): void
    {
        Schema::table('orderitems', function (Blueprint $table) {
            $table->dropColumn(['variant_id', 'variant_label']);
        });
        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn('variant_id');
        });
        Schema::dropIfExists('product_variant_values');
        Schema::dropIfExists('product_variants');
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['type', 'attribute_set_id']);
        });
    }
};
