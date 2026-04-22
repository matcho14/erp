<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fixed_assets', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('category', [
                'land',           // أراضي
                'buildings',      // مباني
                'machinery',      // آلات ومعدات
                'vehicles',       // سيارات
                'furniture',      // أثاث
                'computers',      // أجهزة حاسب
                'other',          // أخرى
            ]);
            $table->date('purchase_date');
            $table->decimal('purchase_cost', 18, 4);                 // التكلفة الأصلية
            $table->decimal('salvage_value', 18, 4)->default(0);     // القيمة التخريدية
            $table->integer('useful_life_years');                     // العمر الإنتاجي بالسنوات
            $table->enum('depreciation_method', ['straight_line', 'declining_balance'])->default('straight_line');
            $table->decimal('depreciation_rate', 8, 4)->default(0);  // معدل الإهلاك السنوي
            $table->decimal('accumulated_depreciation', 18, 4)->default(0); // الإهلاك المتراكم
            $table->decimal('net_book_value', 18, 4)->default(0);    // القيمة الدفترية الصافية
            $table->enum('status', ['active', 'disposed', 'under_maintenance'])->default('active');
            $table->date('disposal_date')->nullable();
            $table->decimal('disposal_value', 18, 4)->nullable();
            $table->unsignedBigInteger('asset_account_id')->nullable();         // حساب الأصل
            $table->unsignedBigInteger('depreciation_account_id')->nullable();  // حساب مصروف الإهلاك
            $table->unsignedBigInteger('accumulated_dep_account_id')->nullable(); // حساب مجمع الإهلاك
            $table->string('location')->nullable();
            $table->string('serial_number')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('created_by')->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fixed_assets');
    }
};
