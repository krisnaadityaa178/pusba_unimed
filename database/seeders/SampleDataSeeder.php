<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\TestSchedule;
use App\Models\News;
use App\Models\Gallery;
use App\Models\AboutUs;
use Illuminate\Support\Str;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create Services
        $services = [
            [
                'name' => 'TOEFL ITP',
                'description' => 'Test of English as a Foreign Language - Institutional Testing Program. Widely recognized for academic purposes.',
                'requirements' => '<ul><li>Valid ID (KTP/SIM/Passport)</li><li>Passport-sized photo (3x4 or 4x6 cm)</li><li>Registration fee payment</li></ul>',
                'price' => 250000,
                'is_active' => true,
                'order' => 1,
            ],
            [
                'name' => 'TOEIC',
                'description' => 'Test of English for International Communication. Designed for business and professional settings.',
                'requirements' => '<ul><li>Valid ID (KTP/SIM/Passport)</li><li>Passport-sized photo (3x4 or 4x6 cm)</li><li>Registration fee payment</li></ul>',
                'price' => 300000,
                'is_active' => true,
                'order' => 2,
            ],
            [
                'name' => 'TOEIC Speaking & Writing',
                'description' => 'Comprehensive test for spoken and written English proficiency in business contexts.',
                'requirements' => '<ul><li>Valid ID (KTP/SIM/Passport)</li><li>Passport-sized photo (3x4 or 4x6 cm)</li><li>Registration fee payment</li><li>Computer with microphone and webcam</li></ul>',
                'price' => 350000,
                'is_active' => true,
                'order' => 3,
            ],
            [
                'name' => 'TEAP',
                'description' => 'Test of English for Academic Purposes. Standard test aligned with TOEFL standards.',
                'requirements' => '<ul><li>Valid ID (KTP/SIM/Passport)</li><li>Passport-sized photo (3x4 or 4x6 cm)</li><li>Registration fee payment</li></ul>',
                'price' => 200000,
                'is_active' => true,
                'order' => 4,
            ],
            [
                'name' => 'UKBI',
                'description' => 'Uji Kemampuan Bahasa Indonesia. Standard test for Indonesian language proficiency.',
                'requirements' => '<ul><li>Valid ID (KTP/SIM/Passport)</li><li>Passport-sized photo (3x4 or 4x6 cm)</li><li>Registration fee payment</li></ul>',
                'price' => 150000,
                'is_active' => true,
                'order' => 5,
            ],
        ];

        foreach ($services as $serviceData) {
            Service::create($serviceData);
        }

        // Create Test Schedules
        $now = now();
        foreach (Service::all() as $service) {
            for ($i = 1; $i <= 3; $i++) {
                TestSchedule::create([
                    'service_id' => $service->id,
                    'test_date' => $now->copy()->addWeeks($i * 2),
                    'start_time' => $now->copy()->setTime(9, 0, 0),
                    'end_time' => $now->copy()->setTime(12, 0, 0),
                    'location' => 'Ruang Tes Bahasa, Gedung UNIMED Lt. 3',
                    'quota' => 30,
                    'registered' => rand(5, 15),
                    'is_available' => true,
                    'registration_open' => $now->copy()->subWeeks(2),
                    'registration_close' => $now->copy()->addWeeks($i * 2)->subDays(3),
                ]);
            }
        }

        // Create News
        $newsItems = [
            [
                'title' => 'Pembukaan Pendaftaran TOEFL ITP Batch 1 2026',
                'excerpt' => 'Pusat Bahasa UNIMED membuka pendaftaran untuk TOEFL ITP periode Januari - Februari 2026.',
                'content' => '<p>Pusat Bahasa Universitas Negeri Medan dengan bangga mengumumkan pembukaan pendaftaran TOEFL ITP untuk batch pertama tahun 2026.</p><p>Pendaftaran dibuka mulai tanggal 15 Januari 2026 dan akan ditutup pada 10 Februari 2026. Tes akan dilaksanakan pada tanggal 20 Februari 2026.</p><p>Untuk informasi lebih lanjut dan pendaftaran, silakan kunjungi website kami atau hubungi kontak yang tersedia.</p>',
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Tips Sukses Menghadapi TOEFL Test',
                'excerpt' => 'Beberapa tips dan strategi untuk mempersiapkan diri menghadapi tes TOEFL dengan baik.',
                'content' => '<p>Persiapan yang matang adalah kunci sukses dalam menghadapi tes TOEFL. Berikut beberapa tips yang dapat membantu Anda:</p><ul><li>Perbanyak latihan soal listening</li><li>Baca berbagai jenis teks dalam bahasa Inggris</li><li>Praktikkan grammar secara konsisten</li><li>Biasakan menulis essay dalam bahasa Inggris</li></ul><p>Dengan persiapan yang tepat, Anda dapat mencapai skor yang diinginkan.</p>',
                'is_published' => true,
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Kerjasama Pusat Bahasa dengan Institusi Internasional',
                'excerpt' => 'Pusat Bahasa UNIMED menjalin kerjasama dengan beberapa institusi internasional untuk meningkatkan kualitas layanan.',
                'content' => '<p>Dalam upaya meningkatkan kualitas layanan dan standar tes, Pusat Bahasa UNIMED telah menjalin kerjasama strategis dengan beberapa institusi internasional terkemuka.</p><p>Kerjasama ini mencakup pelatihan penguji, pengembangan materi tes, dan sertifikasi standar internasional.</p>',
                'is_published' => true,
                'published_at' => now()->subDays(15),
            ],
        ];

        foreach ($newsItems as $newsData) {
            News::create(array_merge($newsData, [
                'created_by' => 1, // Admin user
            ]));
        }

        // Create Gallery Items
        $galleryItems = [
            ['title' => 'Ruang Tes Bahasa', 'category' => 'facility', 'order' => 1],
            ['title' => 'Test Center Facilities', 'category' => 'facility', 'order' => 2],
            ['title' => 'TOEFL Test Session', 'category' => 'event', 'order' => 3],
            ['title' => 'Workshop Preparation', 'category' => 'activity', 'order' => 4],
            ['title' => 'Student Registration', 'category' => 'activity', 'order' => 5],
            ['title' => 'Certificate Ceremony', 'category' => 'event', 'order' => 6],
        ];

        foreach ($galleryItems as $galleryData) {
            Gallery::create(array_merge($galleryData, [
                'description' => 'Sample gallery item for ' . $galleryData['title'],
                'image' => 'galleries/default.jpg',
                'is_active' => true,
            ]));
        }        

        // Create About Us Content
        $aboutUsData = [
            [
                'section' => AboutUs::SECTION_VISION,
                'title' => 'Visi Pusat Bahasa UNIMED',
                'content' => '<p>Menjadi pusat layanan tes kemampuan bahasa yang berkualitas, terpercaya, dan diakui secara nasional maupun internasional.</p>',
                'order' => 1,
            ],
            [
                'section' => AboutUs::SECTION_MISSION,
                'title' => 'Misi 1: Pelayanan Berkualitas',
                'content' => '<p>Memberikan layanan tes bahasa yang profesional dan berkualitas tinggi kepada civitas akademika dan masyarakat umum.</p>',
                'order' => 1,
            ],
            [
                'section' => AboutUs::SECTION_MISSION,
                'title' => 'Misi 2: Pengembangan Berkelanjutan',
                'content' => '<p>Mengembangkan dan memperbarui sistem pengujian sesuai dengan standar internasional.</p>',
                'order' => 2,
            ],
            [
                'section' => AboutUs::SECTION_MISSION,
                'title' => 'Misi 3: Kerjasama Strategis',
                'content' => '<p>Menjalin kerjasama dengan berbagai institusi pendidikan dan lembaga sertifikasi internasional.</p>',
                'order' => 3,
            ],
            [
                'section' => AboutUs::SECTION_HISTORY,
                'title' => 'Sejarah Pusat Bahasa UNIMED',
                'content' => '<p>Pusat Bahasa Universitas Negeri Medan didirikan pada tahun 2010 sebagai unit layanan tes kemampuan bahasa untuk mendukung sivitas akademika dan masyarakat umum.</p><p>Sejak berdiri, Pusat Bahasa telah melayani ribuan peserta tes dan terus berkembang menjadi salah satu pusat tes bahasa terkemuka di Sumatera Utara.</p>',
                'order' => 1,
            ],
        ];

        foreach ($aboutUsData as $aboutData) {
            AboutUs::create($aboutData);
        }

        $this->command->info('Sample data created successfully!');
    }
}