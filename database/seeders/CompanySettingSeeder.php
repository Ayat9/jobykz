<?php

namespace Database\Seeders;

use App\Models\CompanySetting;
use Illuminate\Database\Seeder;

class CompanySettingSeeder extends Seeder
{
    public function run(): void
    {
        if (CompanySetting::exists()) {
            return;
        }
        CompanySetting::create([
                'company_name' => 'ООО «Пример»',
                'bin' => '123456789012',
                'address' => 'г. Алматы, ул. Примерная, 1',
                'phone' => '+7 (777) 123-45-67',
                'email' => 'info@example.kz',
                'instagram_url' => 'https://instagram.com/example',
                'tiktok_url' => null,
                'whatsapp_url' => 'https://wa.me/77771234567',
                'map_iframe' => null,
                'admin_order_email' => 'admin@example.kz',
            ]);
    }
}
