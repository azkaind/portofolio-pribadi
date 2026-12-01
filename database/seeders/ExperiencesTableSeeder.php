<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ExperiencesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('experiences')->delete();
        
        \DB::table('experiences')->insert(array (
            0 => 
            array (
                'id' => 1,
                'type' => 'internship',
                'position' => 'IT Intern',
                'slug' => 'alfath-corp',
                'organization_name' => 'PT Alfath Corp Indonesia',
                'location' => 'Jl. Anjasmoro No. 22, Kota Malang',
                'start_date' => '2025-02-03',
                'end_date' => '2026-07-31',
                'is_current' => 0,
                'summary' => 'Berpengalaman sebagai IT Intern dalam pengembangan website menggunakan Laravel, PHP, JavaScript, dan Bootstrap, serta melakukan manual testing, penyusunan test case, dan identifikasi bug.',
            'story' => '<p>Selama menjalani magang sebagai IT Intern di PT Alfath Corp Indonesia, terlibat dalam pengembangan aplikasi berbasis web menggunakan PHP dan JavaScript dengan framework Laravel serta Bootstrap. Bertanggung jawab melakukan pengujian website secara manual (manual testing), menyusun test case untuk menguji fungsionalitas fitur, serta mengidentifikasi dan melaporkan bug atau kesalahan yang ditemukan untuk proses perbaikan. Pengalaman ini memberikan pemahaman mengenai proses pengembangan website dan pengujian perangkat lunak.</p>',
                'cover_path' => 'experiences/covers/9EXCRx8xJW0gtf3WMsjLekNQMnaxN68Cm9ATNsdG.webp',
                'status' => 'published',
                'sort_order' => 1,
                'deleted_at' => NULL,
                'created_at' => '2026-11-30 17:43:45',
                'updated_at' => '2026-11-30 18:59:15',
            ),
            1 => 
            array (
                'id' => 2,
                'type' => 'internship',
                'position' => 'Programmer/MIS Full Stack Developer',
                'slug' => 'multi-spunindo',
                'organization_name' => 'PT Multi Spunindo Jaya Tbk',
                'location' => 'Desa Jabaran, Kecamatan Balongbendo, Krian, Sidoarjo, Jawa Timur – Indonesia 61263',
                'start_date' => '2025-07-15',
                'end_date' => '2025-12-30',
                'is_current' => 0,
                'summary' => 'Berperan sebagai Full Stack Developer dalam pengembangan sistem Brand Guidelines berbasis web menggunakan Laravel, mencakup analisis kebutuhan, perancangan sistem dan database, pengembangan fitur, testing, maintenance, serta penyusunan user manual book. Aktif berkolaborasi dengan tim dan client dala',
            'story' => '<p>Selama menjalani magang sebagai Programmer di PT Multi Spunindo Jaya Tbk, berperan sebagai Full Stack Developer dalam pengembangan sistem Brand Guidelines berbasis web menggunakan framework Laravel. Bertanggung jawab dalam melakukan analisis kebutuhan sistem (System Requirements Analysis), perancangan sistem melalui pembuatan Flowchart, Entity Relationship Diagram (ERD), Unified Modeling Language (UML), serta perancangan database. Selain itu, terlibat dalam pengembangan dan penyesuaian fitur aplikasi sesuai kebutuhan perusahaan, melakukan pengujian (testing) dan pemeliharaan sistem (maintenance), serta menyusun user manual book sebagai panduan penggunaan aplikasi. Selama proses pengembangan, aktif berkolaborasi dengan tim serta mengikuti meeting bersama mentor dan client untuk membahas kebutuhan sistem, menyampaikan perkembangan proyek, serta melakukan evaluasi dan penyesuaian aplikasi berdasarkan masukan yang diberikan.</p>',
                'cover_path' => 'experiences/covers/rQjyfs7VWHvZj5rjRwoR0S0k8SfrK2PplPA6vwCO.jpg',
                'status' => 'published',
                'sort_order' => 2,
                'deleted_at' => NULL,
                'created_at' => '2026-11-30 17:43:45',
                'updated_at' => '2026-11-30 19:00:33',
            ),
            2 => 
            array (
                'id' => 3,
                'type' => 'organization',
                'position' => 'Panitia',
                'slug' => 'panitia-forum-komunikasi-mahasiswa-polinema-probolinggo',
                'organization_name' => 'Forum Komunikasi Mahasiswa Polinema Probolinggo',
                'location' => 'Malang',
                'start_date' => '2023-09-01',
                'end_date' => '2023-10-01',
                'is_current' => 0,
                'summary' => NULL,
                'story' => '<p>Berperan sebagai panitia dalam kegiatan sosialisasi kampus yang bertujuan memperkenalkan Politeknik Negeri Malang kepada calon mahasiswa. Terlibat dalam persiapan dan pelaksanaan kegiatan, penyampaian informasi mengenai kampus, serta koordinasi dengan anggota panitia untuk memastikan kegiatan berjalan dengan lancar.</p>',
                'cover_path' => 'experiences/covers/muH5bl0ICNn5vdAMrCgJkFuS8DUNFLOV6XJJne6o.jpg',
                'status' => 'published',
                'sort_order' => 0,
                'deleted_at' => NULL,
                'created_at' => '2026-11-30 18:41:44',
                'updated_at' => '2026-11-30 18:41:44',
            ),
        ));
        
        
    }
}