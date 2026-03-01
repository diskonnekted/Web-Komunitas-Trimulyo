<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AppSetting;

class AppSettingsSeeder extends Seeder
{
    public function run()
    {
        $defaults = [
            'app_name' => 'Komunitas Kalurahan Trimulyo',
            'app_address' => 'Kalurahan Trimulyo, Kapanewon Sleman, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55513',
            'app_description' => 'Wadah komunikasi dan informasi bagi warga Kalurahan Trimulyo.',
            'app_theme' => 'default',
        ];

        foreach ($defaults as $key => $value) {
            AppSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
