<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ExperienceHighlightsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('experience_highlights')->delete();
        
        \DB::table('experience_highlights')->insert(array (
            0 => 
            array (
                'id' => 3,
                'experience_id' => 2,
                'content' => 'System Development: Mengembangkan sistem manajemen Brand Guidelines berbasis web menggunakan Laravel.',
                'sort_order' => 1,
                'created_at' => '2026-11-30 17:43:45',
                'updated_at' => '2026-11-30 18:21:13',
            ),
            1 => 
            array (
                'id' => 4,
                'experience_id' => 2,
                'content' => 'System Analysis & Design: Menghasilkan dokumentasi sistem berupa Flowchart, ERD, UML, dan rancangan database.',
                'sort_order' => 2,
                'created_at' => '2026-11-30 17:43:45',
                'updated_at' => '2026-11-30 18:21:13',
            ),
            2 => 
            array (
                'id' => 5,
                'experience_id' => 1,
                'content' => 'Melaksanakan pengujian fungsional website secara manual untuk memastikan fitur berjalan sesuai kebutuhan.',
                'sort_order' => 1,
                'created_at' => '2026-11-30 18:03:01',
                'updated_at' => '2026-11-30 18:03:01',
            ),
            3 => 
            array (
                'id' => 6,
                'experience_id' => 1,
                'content' => 'Memahami dan menerapkan alur kerja pengembangan serta pengujian perangkat lunak dalam lingkungan kerja profesional.',
                'sort_order' => 2,
                'created_at' => '2026-11-30 18:03:01',
                'updated_at' => '2026-11-30 18:03:01',
            ),
            4 => 
            array (
                'id' => 7,
                'experience_id' => 1,
                'content' => 'Berkontribusi dalam pengembangan aplikasi berbasis web menggunakan PHP, JavaScript, Laravel, dan Bootstrap.',
                'sort_order' => 3,
                'created_at' => '2026-11-30 18:03:01',
                'updated_at' => '2026-11-30 18:03:01',
            ),
            5 => 
            array (
                'id' => 8,
                'experience_id' => 2,
                'content' => 'Full Stack Development: Mengimplementasikan dan menyesuaikan fitur aplikasi berdasarkan kebutuhan perusahaan.',
                'sort_order' => 3,
                'created_at' => '2026-11-30 18:21:13',
                'updated_at' => '2026-11-30 18:21:13',
            ),
            6 => 
            array (
                'id' => 9,
                'experience_id' => 2,
                'content' => 'Testing & Documentation: Melakukan pengujian sistem serta menyusun User Manual Book.',
                'sort_order' => 4,
                'created_at' => '2026-11-30 18:21:13',
                'updated_at' => '2026-11-30 18:21:13',
            ),
            7 => 
            array (
                'id' => 10,
                'experience_id' => 2,
                'content' => 'Team Collaboration: Berkolaborasi dengan mentor dan client dalam evaluasi serta pengembangan sistem.',
                'sort_order' => 5,
                'created_at' => '2026-11-30 18:21:13',
                'updated_at' => '2026-11-30 18:21:13',
            ),
            8 => 
            array (
                'id' => 11,
                'experience_id' => 3,
                'content' => 'Berkontribusi dalam persiapan dan pelaksanaan kegiatan sosialisasi kampus.',
                'sort_order' => 1,
                'created_at' => '2026-11-30 18:41:44',
                'updated_at' => '2026-11-30 18:41:44',
            ),
            9 => 
            array (
                'id' => 12,
                'experience_id' => 3,
                'content' => 'Membantu memperkenalkan informasi akademik dan lingkungan kampus kepada calon mahasiswa.',
                'sort_order' => 2,
                'created_at' => '2026-11-30 18:41:44',
                'updated_at' => '2026-11-30 18:41:44',
            ),
            10 => 
            array (
                'id' => 13,
                'experience_id' => 3,
                'content' => 'Mengembangkan kemampuan komunikasi, kerja sama tim, dan manajemen kegiatan.',
                'sort_order' => 3,
                'created_at' => '2026-11-30 18:41:44',
                'updated_at' => '2026-11-30 18:41:44',
            ),
        ));
        
        
    }
}