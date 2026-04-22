<?php

namespace Database\Seeders;

use App\Models\FiscalYear;
use Illuminate\Database\Seeder;

class FiscalYearSeeder extends Seeder
{
    public function run(): void
    {
        FiscalYear::create([
            'name'       => 'السنة المالية 2025',
            'start_date' => '2025-01-01',
            'end_date'   => '2025-12-31',
            'status'     => 'closed',
            'is_current' => false,
        ]);

        FiscalYear::create([
            'name'       => 'السنة المالية 2026',
            'start_date' => '2026-01-01',
            'end_date'   => '2026-12-31',
            'status'     => 'open',
            'is_current' => true,
        ]);

        $this->command->info('✅ تم إنشاء السنوات المالية بنجاح');
    }
}
