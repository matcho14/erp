<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();            // رمز الحساب مثل 1-1-1
            $table->string('name');                          // اسم الحساب
            $table->string('name_en')->nullable();           // الاسم بالإنجليزية
            $table->enum('type', [
                'asset',       // أصول
                'liability',   // خصوم
                'equity',      // حقوق الملكية
                'revenue',     // إيرادات
                'expense',     // مصروفات
            ]);
            $table->enum('nature', ['debit', 'credit']);     // طبيعة الحساب (مدين/دائن)
            $table->enum('level', ['main', 'sub', 'detail'])->default('detail'); // مستوى الحساب
            $table->unsignedBigInteger('parent_id')->nullable(); // الحساب الأب
            $table->boolean('is_active')->default(true);
            $table->boolean('allow_posting')->default(true);    // هل يقبل قيوداً مباشرة
            $table->decimal('opening_balance', 18, 4)->default(0);
            $table->enum('balance_side', ['debit', 'credit'])->default('debit'); // طرف الرصيد الافتتاحي
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('parent_id')->references('id')->on('accounts')->onDelete('restrict');
            $table->index(['type', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
