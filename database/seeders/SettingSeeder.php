<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General Settings
            [
                'key' => 'site_name',
                'value' => 'Pusat Bahasa UNIMED',
                'type' => 'text',
                'group' => 'general',
            ],
            [
                'key' => 'site_tagline',
                'value' => 'Unit Layanan Tes Kemampuan Bahasa Inggris',
                'type' => 'text',
                'group' => 'general',
            ],
            [
                'key' => 'site_description',
                'value' => 'Pusat Bahasa Universitas Negeri Medan menyediakan layanan tes kemampuan bahasa profesional untuk civitas akademika dan masyarakat umum.',
                'type' => 'textarea',
                'group' => 'general',
            ],
            [
                'key' => 'site_logo',
                'value' => null,
                'type' => 'image',
                'group' => 'general',
            ],

            // Contact Information
            [
                'key' => 'contact_address',
                'value' => 'Willem Iskandar Street Blok 5th, Medan',
                'type' => 'text',
                'group' => 'contact',
            ],
            [
                'key' => 'contact_phone',
                'value' => '+62 813 6263 6057',
                'type' => 'text',
                'group' => 'contact',
            ],
            [
                'key' => 'contact_email',
                'value' => 'pusatbahasa@unimed.ac.id',
                'type' => 'text',
                'group' => 'contact',
            ],
            [
                'key' => 'contact_location',
                'value' => 'North Sumatera, Indonesia',
                'type' => 'text',
                'group' => 'contact',
            ],
            [
                'key' => 'contact_map_embed',
                'value' => null,
                'type' => 'textarea',
                'group' => 'contact',
            ],

            // Payment Information
            [
                'key' => 'payment_bank_name',
                'value' => 'BNI',
                'type' => 'text',
                'group' => 'payment',
            ],
            [
                'key' => 'payment_account_number',
                'value' => '0465078955',
                'type' => 'text',
                'group' => 'payment',
            ],
            [
                'key' => 'payment_account_name',
                'value' => 'Sisila Fitriany Damanik',
                'type' => 'text',
                'group' => 'payment',
            ],
            [
                'key' => 'payment_instructions',
                'value' => 'Setelah melakukan pembayaran, upload bukti transfer pada sistem pendaftaran.',
                'type' => 'textarea',
                'group' => 'payment',
            ],

            // Social Media
            [
                'key' => 'social_instagram',
                'value' => 'https://instagram.com/pusatbahasa_unimed',
                'type' => 'text',
                'group' => 'social',
            ],
            [
                'key' => 'social_facebook',
                'value' => 'https://facebook.com/pusatbahasaunimed',
                'type' => 'text',
                'group' => 'social',
            ],
            [
                'key' => 'social_whatsapp',
                'value' => 'https://wa.me/6281362636057',
                'type' => 'text',
                'group' => 'social',
            ],
            [
                'key' => 'social_youtube',
                'value' => 'https://youtube.com/@pusatbahasaunimed',
                'type' => 'text',
                'group' => 'social',
            ],
            [
                'key' => 'social_email',
                'value' => 'mailto:pusatbahasa@unimed.ac.id',
                'type' => 'text',
                'group' => 'social',
            ],

            // SEO Settings
            [
                'key' => 'seo_meta_title',
                'value' => 'Pusat Bahasa UNIMED - Tes TOEFL, TOEIC, ITP',
                'type' => 'text',
                'group' => 'seo',
            ],
            [
                'key' => 'seo_meta_description',
                'value' => 'Layanan tes kemampuan bahasa profesional di Universitas Negeri Medan. TOEFL ITP, TOEIC, dan tes bahasa lainnya.',
                'type' => 'textarea',
                'group' => 'seo',
            ],
            [
                'key' => 'seo_meta_keywords',
                'value' => 'TOEFL, TOEIC, ITP, Tes Bahasa, UNIMED, Pusat Bahasa',
                'type' => 'text',
                'group' => 'seo',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }

        $this->command->info('Settings created successfully!');
    }
}