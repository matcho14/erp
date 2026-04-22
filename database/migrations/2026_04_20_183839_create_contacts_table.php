<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['customer', 'supplier', 'both']);
            $table->string('code')->unique();                // رمز مميز
            $table->string('name');
            $table->string('commercial_name')->nullable();   // الاسم التجاري
            $table->string('tax_number')->nullable();        // الرقم الضريبي
            $table->string('commercial_register')->nullable();
            $table->string('phone')->nullable();
            $table->string('mobile')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->default('مصر');
            $table->decimal('credit_limit', 18, 4)->default(0);      // الحد الائتماني
            $table->integer('credit_days')->default(0);               // أيام الائتمان
            $table->decimal('opening_balance', 18, 4)->default(0);   // الرصيد الافتتاحي
            $table->enum('opening_balance_type', ['debit', 'credit'])->default('debit');
            $table->unsignedBigInteger('account_id')->nullable();     // الحساب في شجرة الحسابات
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('account_id')->references('id')->on('accounts')->onDelete('set null');
            $table->index(['type', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
