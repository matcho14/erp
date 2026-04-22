<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->enum('type', ['receipt', 'payment']);    // سند قبض أو سند صرف
            $table->date('payment_date');
            $table->decimal('amount', 18, 4);
            $table->enum('payment_method', ['cash', 'bank_transfer', 'cheque', 'other'])->default('cash');
            $table->unsignedBigInteger('bank_account_id')->nullable();   // البنك أو الخزينة
            $table->string('cheque_number')->nullable();
            $table->date('cheque_date')->nullable();
            $table->unsignedBigInteger('contact_id')->nullable();        // العميل أو المورد
            $table->string('description');
            $table->nullableMorphs('source');                            // مصدر الدفع (فاتورة مبيعات/مشتريات)
            $table->enum('status', ['draft', 'posted', 'cancelled'])->default('draft');
            $table->unsignedBigInteger('journal_entry_id')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('bank_account_id')->references('id')->on('bank_accounts');
            $table->foreign('contact_id')->references('id')->on('contacts');
            $table->foreign('journal_entry_id')->references('id')->on('journal_entries');
            $table->foreign('created_by')->references('id')->on('users');
            $table->index(['type', 'payment_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_vouchers');
    }
};
