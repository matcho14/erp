<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();           // رقم مرجعي فريد مثل JE-2025-00001
            $table->date('entry_date');
            $table->string('description');                   // البيان
            $table->enum('type', [
                'manual',           // قيد يدوي
                'sales_invoice',    // فاتورة مبيعات
                'purchase_invoice', // فاتورة مشتريات
                'payment',          // سند قبض/صرف
                'opening',          // قيد افتتاحي
                'depreciation',     // قيد إهلاك
                'adjustment',       // قيد تسوية
            ])->default('manual');
            $table->enum('status', ['draft', 'posted', 'reversed'])->default('draft');
            $table->unsignedBigInteger('fiscal_year_id')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('posted_by')->nullable();
            $table->timestamp('posted_at')->nullable();
            // الربط بالمستند الأصلي (polymorphic)
            $table->nullableMorphs('source');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('fiscal_year_id')->references('id')->on('fiscal_years');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('posted_by')->references('id')->on('users');
            $table->index(['entry_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_entries');
    }
};
