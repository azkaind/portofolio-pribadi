<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Technology;
use Illuminate\Database\Seeder;

class TechnologySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $techs = [
            'Laravel' => ['slug' => 'laravel', 'icon_path' => 'logo/laravel-logo.svg'],
            'PHP' => ['slug' => 'php', 'icon_path' => 'logo/php-logo.svg'],
            'MySQL' => ['slug' => 'mysql', 'icon_path' => 'logo/mysql-logo.svg'],
            'Bootstrap 5' => ['slug' => 'bootstrap-5', 'icon_path' => 'logo/bootstrap-5-logo.svg'],
            'Tailwind CSS' => ['slug' => 'tailwind-css', 'icon_path' => 'logo/tailwind-css-logo.svg'],
            'Docker' => ['slug' => 'docker', 'icon_path' => 'logo/docker-logo.svg'],
            'Git' => ['slug' => 'git', 'icon_path' => 'logo/git-logo.svg'],
            'Notion' => ['slug' => 'notion', 'icon_path' => 'logo/notion-logo.svg'],
            'Canva' => ['slug' => 'canva', 'icon_path' => 'logo/canva-logo.svg'],
            'Draw.io' => ['slug' => 'draw-io', 'icon_path' => 'logo/draw-io-logo.svg'],
            'Microsoft Excel' => ['slug' => 'excel', 'icon_path' => 'logo/excel-logo.svg'],
            'Microsoft Word' => ['slug' => 'word', 'icon_path' => 'logo/word-logo.svg'],
            'Microsoft PowerPoint' => ['slug' => 'powerpoint', 'icon_path' => 'logo/powerpoint-logo.svg'],
            'Microsoft SharePoint' => ['slug' => 'sharepoint', 'icon_path' => 'logo/sharepoint.svg'],
            'Power Automate' => ['slug' => 'power-automate', 'icon_path' => 'logo/power-automate-logo.svg'],
            'Redis' => ['slug' => 'redis', 'icon_path' => 'logo/redis-logo.svg'],
            'Vue.js' => ['slug' => 'vue-js', 'icon_path' => 'logo/vue-logo.svg'],
            'React' => ['slug' => 'react', 'icon_path' => 'logo/react-logo.svg'],
            'Java' => ['slug' => 'java', 'icon_path' => 'logo/java-logo.svg'],
            'Flutter' => ['slug' => 'flutter', 'icon_path' => 'logo/flutter-logo.svg'],
            'Dart' => ['slug' => 'dart', 'icon_path' => 'logo/dart-logo.svg'],
            'Computer Vision' => ['slug' => 'computer-vision', 'icon_path' => 'logo/computer-vision-logo.svg'],
            'Convolutional Neural Network (CNN)' => ['slug' => 'convolutional-neural-network-(cnn)', 'icon_path' => 'logo/cnn-logo.svg'],
            'Firebase' => ['slug' => 'firebase', 'icon_path' => 'logo/firebase-logo.svg'],
            'JavaScript' => ['slug' => 'javascript', 'icon_path' => 'logo/js-logo.svg'],
            'ISO 27001' => ['slug' => 'iso-27001', 'icon_path' => 'logo/iso-27001.svg'],
            'PostgreSQL' => ['slug' => 'postgresql', 'icon_path' => 'logo/postgresql-logo.svg'],
            'Angular' => ['slug' => 'angular', 'icon_path' => 'logo/angular-logo.svg'],
            'Python' => ['slug' => 'python', 'icon_path' => 'logo/python-logo.svg'],
            'Java Spring Boot' => ['slug' => 'java-spring-boot', 'icon_path' => 'logo/java-spring-boot-logo.svg'],
            'Nuxt.js' => ['slug' => 'nuxt-js', 'icon_path' => 'logo/nuxt-js-logo.svg'],
            'Golang' => ['slug' => 'golang', 'icon_path' => 'logo/golang-logo.svg'],
            'Apache Jmeter' => ['slug' => 'apache-jmeter', 'icon_path' => 'logo/apache-jmeter-logo.svg'],
            'Google Colab' => ['slug' => 'google-colab', 'icon_path' => 'logo/google-colab-logo.svg'],
        ];

        foreach ($techs as $name => $data) {
            Technology::updateOrCreate(
                ['slug' => $data['slug']],
                ['name' => $name, 'icon_path' => $data['icon_path']]
            );
        }
    }
}
