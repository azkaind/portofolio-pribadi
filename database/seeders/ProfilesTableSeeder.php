<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProfilesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('profiles')->delete();
        
        \DB::table('profiles')->insert(array (
            0 => 
            array (
                'id' => 1,
                'user_id' => 1,
                'full_name' => 'Azka Kasmito Putra',
                'headline' => 'Software Engineer & System Analyst ',
            'tagline' => 'Fresh graduate Sarjana Terapan Teknik Informatika dengan kemampuan analitis dan ketertarikan pada analisis proses kerja, pengolahan data, serta peningkatan efisiensi operasional. Memiliki pemahaman dalam analisis dan pemodelan sistem, identifikasi alur proses, serta pengolahan basis data menggunakan SQL dan MySQL. Terbiasa berpikir sistematis dalam mengidentifikasi permasalahan, menganalisis informasi, dan merumuskan solusi untuk mendukung efektivitas proses kerja. Memiliki motivasi untuk mempelajari proses produksi, melakukan analisis produktivitas, serta berkontribusi dalam upaya perbaikan berkelanjutan (continuous improvement) di lingkungan industri.',
            'bio' => 'Fresh graduate Sarjana Terapan Teknik Informatika dengan minat pada pengembangan sistem informasi, analisis kebutuhan bisnis, dan rekayasa perangkat lunak. Memiliki pemahaman dalam analisis proses bisnis, identifikasi kebutuhan pengguna, serta perancangan sistem menggunakan UML, Use Case, dan Software Development Life Cycle (SDLC). Didukung kemampuan pengembangan aplikasi menggunakan PHP, Laravel, Java, Python, dan JavaScript, serta pengelolaan basis data menggunakan SQL dan MySQL. Adaptif, memiliki kemampuan berpikir analitis, dan berorientasi pada pemecahan masalah melalui pengembangan solusi digital yang efektif dan efisien. Terbuka terhadap peluang karier sebagai Programmer, System Analyst, Software Developer, maupun IT Staff.',
                'photo_path' => 'profiles/photos/GxbwedHwW7Hk6l9HRUhNpuqUKVSOZxry2NqtG9TU.jpg',
                'cv_path' => 'profiles/cv/tf1sqyAEZpTns9Wl1WHR45rTLQHrRGpMbu3QQBxX.pdf',
                'email' => 'azka@azka.dev',
                'phone' => '+62 8968-2912-192',
                'location' => 'Malang, Indonesia',
                'quote_text' => 'Tidak terbatas pada latar belakang, terus berkembang melalui kemampuan, adaptasi, dan kemauan untuk belajar.',
                'quote_author' => 'Azka Kasmito Putra',
                'is_open_to_work' => 1,
                'created_at' => '2026-11-30 17:23:32',
                'updated_at' => '2026-11-30 17:41:37',
            ),
        ));
        
        
    }
}