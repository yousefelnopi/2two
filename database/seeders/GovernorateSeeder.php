<?php

namespace Database\Seeders;

use App\Models\Governorate;
use Illuminate\Database\Seeder;

class GovernorateSeeder extends Seeder
{
    public function run(): void
    {
        $governorates = [
            'القاهرة',
            'الجيزة',
            'القليوبية',
            'الإسكندرية',
            'البحيرة',
            'مطروح',
            'دمياط',
            'الدقهلية',
            'كفر الشيخ',
            'الغربية',
            'المنوفية',
            'الشرقية',
            'بورسعيد',
            'الإسماعيلية',
            'السويس',
            'شمال سيناء',
            'جنوب سيناء',
            'بني سويف',
            'الفيوم',
            'المنيا',
            'أسيوط',
            'سوهاج',
            'قنا',
            'الأقصر',
            'أسوان',
            'البحر الأحمر',
            'الوادي الجديد',
        ];

        foreach ($governorates as $name) {
            Governorate::firstOrCreate(['name' => $name]);
        }
    }
}
