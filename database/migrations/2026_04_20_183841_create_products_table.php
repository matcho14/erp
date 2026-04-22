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
            $table->string('code')->unique();
            $table->string('barcode')->nullable()->unique();
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->enum('type', ['product', 'service'])->default('product');
            $table->string('unit');                                   // وحدة القياس (قطعة، كجم، متر...)
            $table->decimal('cost_price', 18, 4)->default(0);        // سعر التكلفة (متوسط متحرك)
            $table->decimal('selling_price', 18, 4)->default(0);     // سعر البيع الأساسي
            $table->decimal('current_stock', 18, 4)->default(0);     // المخزون الحالي (يتحدث تلقائياً)
            $table->decimal('min_stock', 18, 4)->default(0);         // الحد الأدنى للمخزون
            $table->decimal('max_stock', 18, 4)->default(0);         // الحد الأقصى للمخزون
            $table->unsignedBigInteger('inventory_account_id')->nullable();  // حساب المخزون
            $table->unsignedBigInteger('sales_account_id')->nullable();      // حساب إيراد المبيعات
            $table->unsignedBigInteger('cogs_account_id')->nullable();       // حساب تكلفة البضاعة المباعة
            $table->unsignedBigInteger('purchase_account_id')->nullable();   // حساب المشتريات
            $table->unsignedBigInteger('tax_id')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('track_inventory')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('category_id')->references('id')->on('product_categories')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
