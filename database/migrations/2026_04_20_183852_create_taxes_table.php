<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taxes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('rate', 8, 4);                          // نسبة الضريبة مثل 14.00
            $table->enum('type', ['percentage', 'fixed'])->default('percentage');
            $table->enum('applies_to', ['sales', 'purchases', 'both'])->default('both');
            $table->unsignedBigInteger('sales_account_id')->nullable();
            $table->unsignedBigInteger('purchase_account_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taxes');
    }
};
