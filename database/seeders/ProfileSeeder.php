<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        $userId = $user?->id ?? 1;

        $profile = Profile::first();

        $data = [
            'full_name' => 'Azka Kasmito Putra',
            'headline' => 'Software Engineer & System Analyst',
            'tagline' => 'Fresh graduate Sarjana Terapan Teknik Informatika dengan kemampuan analitis dan ketertarikan pada analisis proses kerja, pengolahan data, serta peningkatan efisiensi operasional. Memiliki pemahaman dalam analisis dan pemodelan sistem, identifikasi alur proses, serta pengolahan basis data menggunakan SQL dan MySQL. Terbiasa berpikir sistematis dalam mengidentifikasi permasalahan, menganalisis informasi, dan merumuskan solusi untuk mendukung efektivitas proses kerja. Memiliki motivasi untuk mempelajari proses produksi, melakukan analisis produktivitas, serta berkontribusi dalam upaya perbaikan berkelanjutan (continuous improvement) di lingkungan industri.',
            'bio' => 'Fresh graduate Sarjana Terapan Teknik Informatika dengan minat pada pengembangan sistem informasi, analisis kebutuhan bisnis, dan rekayasa perangkat lunak. Memiliki pemahaman dalam analisis proses bisnis, identifikasi kebutuhan pengguna, serta perancangan sistem menggunakan UML, Use Case, dan Software Development Life Cycle (SDLC). Didukung kemampuan pengembangan aplikasi menggunakan PHP, Laravel, Java, Python, dan JavaScript, serta pengelolaan basis data menggunakan SQL dan MySQL. Adaptif, memiliki kemampuan berpikir analitis, dan berorientasi pada pemecahan masalah melalui pengembangan solusi digital yang efektif dan efisien. Terbuka terhadap peluang karier sebagai Programmer, System Analyst, Software Developer, maupun IT Staff.',
            'location' => 'Malang, Indonesia',
            'phone' => '+62 896-8291-2192',
            'is_open_to_work' => true,
        ];

        if ($profile) {
            $profile->update($data);
        } else {
            $profile = Profile::create(array_merge($data, [
                'user_id' => $userId,
                'email' => 'azka@azka.dev',
            ]));
        }

        $socialLinks = [
            [
                'platform' => 'GitHub',
                'url' => 'https://github.com/azkaind/',
                'icon' => 'bi-github',
                'sort_order' => 1,
            ],
            [
                'platform' => 'LinkedIn',
                'url' => 'https://www.linkedin.com/in/azkaadev/',
                'icon' => 'bi-linkedin',
                'sort_order' => 2,
            ],
            [
                'platform' => 'Instagram',
                'url' => 'https://www.instagram.com/azkaakhi/',
                'icon' => 'bi-instagram',
                'sort_order' => 3,
            ],
        ];

        foreach ($socialLinks as $link) {
            SocialLink::updateOrCreate(
                [
                    'profile_id' => $profile->id,
                    'platform' => $link['platform'],
                ],
                [
                    'url' => $link['url'],
                    'icon' => $link['icon'],
                    'sort_order' => $link['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
