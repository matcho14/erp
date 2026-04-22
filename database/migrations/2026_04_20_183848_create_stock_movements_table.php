<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('warehouse_id');
            $table->enum('type', [
                'purchase_in',     // وارد من مشتريات
                'sales_out',       // صادر لمبيعات
                'purchase_return', // مرتجع مشتريات
                'sales_return',    // مرتجع مبيعات
                'transfer_in',     // وارد من تحويل
                'transfer_out',    // صادر لتحويل
                'adjustment_in',   // تسوية مخزنية +
                'adjustment_out',  // تسوية مخزنية -
                'opening',         // رصيد افتتاحي
            ]);
            $table->decimal('quantity', 18, 4);
            $table->decimal('unit_cost', 18, 4)->default(0);
            $table->decimal('total_cost', 18, 4)->default(0);
            $table->decimal('quantity_before', 18, 4)->default(0);   // الرصيد قبل الحركة
            $table->decimal('quantity_after', 18, 4)->default(0);    // الرصيد بعد الحركة
            $table->date('movement_date');
            $table->nullableMorphs('source');                         // ربط بالمستند الأصلي
            $table->string('notes')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('warehouse_id')->references('id')->on('warehouses');
            $table->foreign('created_by')->references('id')->on('users');
            $table->index(['product_id', 'warehouse_id', 'movement_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
