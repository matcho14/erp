<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Seeder;

class ChartOfAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            // ========== 1. الأصول ==========
            ['code' => '1',     'name' => 'الأصول',                      'type' => 'asset',     'nature' => 'debit',  'level' => 'main',   'allow_posting' => false],
            ['code' => '1-1',   'name' => 'الأصول المتداولة',            'type' => 'asset',     'nature' => 'debit',  'level' => 'sub',    'parent' => '1',   'allow_posting' => false],
            ['code' => '1-1-1', 'name' => 'الخزينة النقدية',             'type' => 'asset',     'nature' => 'debit',  'level' => 'detail', 'parent' => '1-1'],
            ['code' => '1-1-2', 'name' => 'البنوك',                      'type' => 'asset',     'nature' => 'debit',  'level' => 'sub',    'parent' => '1-1', 'allow_posting' => false],
            ['code' => '1-1-2-1','name'=> 'البنك الأهلي',                'type' => 'asset',     'nature' => 'debit',  'level' => 'detail', 'parent' => '1-1-2'],
            ['code' => '1-1-2-2','name'=> 'بنك مصر',                     'type' => 'asset',     'nature' => 'debit',  'level' => 'detail', 'parent' => '1-1-2'],
            ['code' => '1-1-3', 'name' => 'العملاء والمدينون',           'type' => 'asset',     'nature' => 'debit',  'level' => 'sub',    'parent' => '1-1', 'allow_posting' => false],
            ['code' => '1-1-3-1','name'=> 'العملاء',                     'type' => 'asset',     'nature' => 'debit',  'level' => 'detail', 'parent' => '1-1-3'],
            ['code' => '1-1-3-2','name'=> 'أوراق القبض',                 'type' => 'asset',     'nature' => 'debit',  'level' => 'detail', 'parent' => '1-1-3'],
            ['code' => '1-1-4', 'name' => 'المخزون',                     'type' => 'asset',     'nature' => 'debit',  'level' => 'sub',    'parent' => '1-1', 'allow_posting' => false],
            ['code' => '1-1-4-1','name'=> 'مخزون البضاعة',               'type' => 'asset',     'nature' => 'debit',  'level' => 'detail', 'parent' => '1-1-4'],
            ['code' => '1-1-5', 'name' => 'مصروفات مدفوعة مقدماً',      'type' => 'asset',     'nature' => 'debit',  'level' => 'detail', 'parent' => '1-1'],
            ['code' => '1-1-6', 'name' => 'ضريبة القيمة المضافة المدفوعة','type'=> 'asset',     'nature' => 'debit',  'level' => 'detail', 'parent' => '1-1'],

            ['code' => '1-2',   'name' => 'الأصول غير المتداولة',        'type' => 'asset',     'nature' => 'debit',  'level' => 'sub',    'parent' => '1',   'allow_posting' => false],
            ['code' => '1-2-1', 'name' => 'الأصول الثابتة',              'type' => 'asset',     'nature' => 'debit',  'level' => 'sub',    'parent' => '1-2', 'allow_posting' => false],
            ['code' => '1-2-1-1','name'=> 'الأراضي',                     'type' => 'asset',     'nature' => 'debit',  'level' => 'detail', 'parent' => '1-2-1'],
            ['code' => '1-2-1-2','name'=> 'المباني والإنشاءات',          'type' => 'asset',     'nature' => 'debit',  'level' => 'detail', 'parent' => '1-2-1'],
            ['code' => '1-2-1-3','name'=> 'الآلات والمعدات',             'type' => 'asset',     'nature' => 'debit',  'level' => 'detail', 'parent' => '1-2-1'],
            ['code' => '1-2-1-4','name'=> 'السيارات ووسائل النقل',       'type' => 'asset',     'nature' => 'debit',  'level' => 'detail', 'parent' => '1-2-1'],
            ['code' => '1-2-1-5','name'=> 'الأثاث والتجهيزات',           'type' => 'asset',     'nature' => 'debit',  'level' => 'detail', 'parent' => '1-2-1'],
            ['code' => '1-2-1-6','name'=> 'أجهزة الحاسب الآلي',         'type' => 'asset',     'nature' => 'debit',  'level' => 'detail', 'parent' => '1-2-1'],
            ['code' => '1-2-2', 'name' => 'مجمع إهلاك الأصول الثابتة', 'type' => 'asset',     'nature' => 'credit', 'level' => 'sub',    'parent' => '1-2', 'allow_posting' => false],
            ['code' => '1-2-2-1','name'=> 'مجمع إهلاك المباني',          'type' => 'asset',     'nature' => 'credit', 'level' => 'detail', 'parent' => '1-2-2'],
            ['code' => '1-2-2-2','name'=> 'مجمع إهلاك الآلات والمعدات', 'type' => 'asset',     'nature' => 'credit', 'level' => 'detail', 'parent' => '1-2-2'],
            ['code' => '1-2-2-3','name'=> 'مجمع إهلاك السيارات',         'type' => 'asset',     'nature' => 'credit', 'level' => 'detail', 'parent' => '1-2-2'],
            ['code' => '1-2-2-4','name'=> 'مجمع إهلاك الأثاث',           'type' => 'asset',     'nature' => 'credit', 'level' => 'detail', 'parent' => '1-2-2'],
            ['code' => '1-2-2-5','name'=> 'مجمع إهلاك أجهزة الحاسب',    'type' => 'asset',     'nature' => 'credit', 'level' => 'detail', 'parent' => '1-2-2'],

            // ========== 2. الخصوم ==========
            ['code' => '2',     'name' => 'الخصوم',                      'type' => 'liability', 'nature' => 'credit', 'level' => 'main',   'allow_posting' => false],
            ['code' => '2-1',   'name' => 'الخصوم المتداولة',            'type' => 'liability', 'nature' => 'credit', 'level' => 'sub',    'parent' => '2',   'allow_posting' => false],
            ['code' => '2-1-1', 'name' => 'الموردون والدائنون',          'type' => 'liability', 'nature' => 'credit', 'level' => 'sub',    'parent' => '2-1', 'allow_posting' => false],
            ['code' => '2-1-1-1','name'=> 'الموردون',                    'type' => 'liability', 'nature' => 'credit', 'level' => 'detail', 'parent' => '2-1-1'],
            ['code' => '2-1-1-2','name'=> 'أوراق الدفع',                 'type' => 'liability', 'nature' => 'credit', 'level' => 'detail', 'parent' => '2-1-1'],
            ['code' => '2-1-2', 'name' => 'ضريبة القيمة المضافة المحصلة','type'=> 'liability', 'nature' => 'credit', 'level' => 'detail', 'parent' => '2-1'],
            ['code' => '2-1-3', 'name' => 'ضرائب الدخل المستحقة',        'type' => 'liability', 'nature' => 'credit', 'level' => 'detail', 'parent' => '2-1'],
            ['code' => '2-1-4', 'name' => 'مصروفات مستحقة',             'type' => 'liability', 'nature' => 'credit', 'level' => 'detail', 'parent' => '2-1'],
            ['code' => '2-1-5', 'name' => 'إيرادات مقدمة',              'type' => 'liability', 'nature' => 'credit', 'level' => 'detail', 'parent' => '2-1'],
            ['code' => '2-2',   'name' => 'الخصوم طويلة الأجل',         'type' => 'liability', 'nature' => 'credit', 'level' => 'sub',    'parent' => '2',   'allow_posting' => false],
            ['code' => '2-2-1', 'name' => 'القروض طويلة الأجل',         'type' => 'liability', 'nature' => 'credit', 'level' => 'detail', 'parent' => '2-2'],
            ['code' => '2-2-2', 'name' => 'التزامات التأجير التمويلي',   'type' => 'liability', 'nature' => 'credit', 'level' => 'detail', 'parent' => '2-2'],

            // ========== 3. حقوق الملكية ==========
            ['code' => '3',     'name' => 'حقوق الملكية',                'type' => 'equity',    'nature' => 'credit', 'level' => 'main',   'allow_posting' => false],
            ['code' => '3-1',   'name' => 'رأس المال',                   'type' => 'equity',    'nature' => 'credit', 'level' => 'detail', 'parent' => '3'],
            ['code' => '3-2',   'name' => 'الأرباح المحتجزة',            'type' => 'equity',    'nature' => 'credit', 'level' => 'detail', 'parent' => '3'],
            ['code' => '3-3',   'name' => 'صافي الربح / الخسارة',        'type' => 'equity',    'nature' => 'credit', 'level' => 'detail', 'parent' => '3'],
            ['code' => '3-4',   'name' => 'الاحتياطيات',                 'type' => 'equity',    'nature' => 'credit', 'level' => 'detail', 'parent' => '3'],

            // ========== 4. الإيرادات ==========
            ['code' => '4',     'name' => 'الإيرادات',                   'type' => 'revenue',   'nature' => 'credit', 'level' => 'main',   'allow_posting' => false],
            ['code' => '4-1',   'name' => 'إيرادات المبيعات',            'type' => 'revenue',   'nature' => 'credit', 'level' => 'sub',    'parent' => '4',   'allow_posting' => false],
            ['code' => '4-1-1', 'name' => 'المبيعات',                    'type' => 'revenue',   'nature' => 'credit', 'level' => 'detail', 'parent' => '4-1'],
            ['code' => '4-1-2', 'name' => 'مرتجعات المبيعات',            'type' => 'revenue',   'nature' => 'debit',  'level' => 'detail', 'parent' => '4-1'],
            ['code' => '4-1-3', 'name' => 'خصومات المبيعات',             'type' => 'revenue',   'nature' => 'debit',  'level' => 'detail', 'parent' => '4-1'],
            ['code' => '4-2',   'name' => 'إيرادات أخرى',                'type' => 'revenue',   'nature' => 'credit', 'level' => 'sub',    'parent' => '4',   'allow_posting' => false],
            ['code' => '4-2-1', 'name' => 'إيرادات أرباح استثمارات',    'type' => 'revenue',   'nature' => 'credit', 'level' => 'detail', 'parent' => '4-2'],
            ['code' => '4-2-2', 'name' => 'فوائد دائنة',                 'type' => 'revenue',   'nature' => 'credit', 'level' => 'detail', 'parent' => '4-2'],
            ['code' => '4-2-3', 'name' => 'إيرادات أخرى متنوعة',        'type' => 'revenue',   'nature' => 'credit', 'level' => 'detail', 'parent' => '4-2'],

            // ========== 5. المصروفات ==========
            ['code' => '5',     'name' => 'المصروفات',                   'type' => 'expense',   'nature' => 'debit',  'level' => 'main',   'allow_posting' => false],
            ['code' => '5-1',   'name' => 'تكلفة البضاعة المباعة',       'type' => 'expense',   'nature' => 'debit',  'level' => 'sub',    'parent' => '5',   'allow_posting' => false],
            ['code' => '5-1-1', 'name' => 'تكلفة البضاعة المباعة',       'type' => 'expense',   'nature' => 'debit',  'level' => 'detail', 'parent' => '5-1'],
            ['code' => '5-1-2', 'name' => 'مشتريات البضاعة',             'type' => 'expense',   'nature' => 'debit',  'level' => 'detail', 'parent' => '5-1'],
            ['code' => '5-1-3', 'name' => 'مرتجعات المشتريات',           'type' => 'expense',   'nature' => 'credit', 'level' => 'detail', 'parent' => '5-1'],
            ['code' => '5-2',   'name' => 'المصروفات التشغيلية',         'type' => 'expense',   'nature' => 'debit',  'level' => 'sub',    'parent' => '5',   'allow_posting' => false],
            ['code' => '5-2-1', 'name' => 'الرواتب والأجور',             'type' => 'expense',   'nature' => 'debit',  'level' => 'detail', 'parent' => '5-2'],
            ['code' => '5-2-2', 'name' => 'الإيجارات',                   'type' => 'expense',   'nature' => 'debit',  'level' => 'detail', 'parent' => '5-2'],
            ['code' => '5-2-3', 'name' => 'الكهرباء والمياه',            'type' => 'expense',   'nature' => 'debit',  'level' => 'detail', 'parent' => '5-2'],
            ['code' => '5-2-4', 'name' => 'الاتصالات والإنترنت',         'type' => 'expense',   'nature' => 'debit',  'level' => 'detail', 'parent' => '5-2'],
            ['code' => '5-2-5', 'name' => 'مصروفات النقل والمواصلات',    'type' => 'expense',   'nature' => 'debit',  'level' => 'detail', 'parent' => '5-2'],
            ['code' => '5-2-6', 'name' => 'مصروفات الإهلاك',             'type' => 'expense',   'nature' => 'debit',  'level' => 'detail', 'parent' => '5-2'],
            ['code' => '5-2-7', 'name' => 'التأمينات والرسوم',           'type' => 'expense',   'nature' => 'debit',  'level' => 'detail', 'parent' => '5-2'],
            ['code' => '5-3',   'name' => 'المصروفات الإدارية والعمومية','type' => 'expense',   'nature' => 'debit',  'level' => 'sub',    'parent' => '5',   'allow_posting' => false],
            ['code' => '5-3-1', 'name' => 'مصروفات إدارية متنوعة',       'type' => 'expense',   'nature' => 'debit',  'level' => 'detail', 'parent' => '5-3'],
            ['code' => '5-3-2', 'name' => 'مصروفات قرطاسية ومكتبية',    'type' => 'expense',   'nature' => 'debit',  'level' => 'detail', 'parent' => '5-3'],
            ['code' => '5-3-3', 'name' => 'مصروفات الضيافة والترفيه',    'type' => 'expense',   'nature' => 'debit',  'level' => 'detail', 'parent' => '5-3'],
            ['code' => '5-4',   'name' => 'المصروفات التمويلية',          'type' => 'expense',   'nature' => 'debit',  'level' => 'sub',    'parent' => '5',   'allow_posting' => false],
            ['code' => '5-4-1', 'name' => 'فوائد القروض والبنوك',         'type' => 'expense',   'nature' => 'debit',  'level' => 'detail', 'parent' => '5-4'],
            ['code' => '5-4-2', 'name' => 'عمولات بنكية',                'type' => 'expense',   'nature' => 'debit',  'level' => 'detail', 'parent' => '5-4'],
        ];

        // نبني خريطة code => id لإدارة العلاقات
        $codeToId = [];

        foreach ($accounts as $data) {
            $parentId = null;
            if (isset($data['parent'])) {
                $parentId = $codeToId[$data['parent']] ?? null;
            }

            $account = Account::create([
                'code'           => $data['code'],
                'name'           => $data['name'],
                'name_en'        => null,
                'type'           => $data['type'],
                'nature'         => $data['nature'],
                'level'          => $data['level'],
                'parent_id'      => $parentId,
                'is_active'      => true,
                'allow_posting'  => $data['allow_posting'] ?? true,
                'opening_balance'=> 0,
                'balance_side'   => 'debit',
            ]);

            $codeToId[$data['code']] = $account->id;
        }

        $this->command->info('✅ تم إنشاء شجرة الحسابات بنجاح (' . count($accounts) . ' حساب)');
    }
}
