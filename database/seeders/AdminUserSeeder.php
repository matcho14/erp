<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'      => 'مدير النظام',
            'email'     => 'admin@erp.com',
            'password'  => Hash::make('password'),
            'phone'     => '01000000000',
            'role'      => 'superadmin',
            'is_active' => true,
            'job_title' => 'مدير النظام',
        ]);

        $this->command->info('✅ تم إنشاء مستخدم المدير بنجاح - البريد: admin@erp.com - كلمة المرور: password');
    }
}
