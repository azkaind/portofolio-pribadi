<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ExperienceAttachmentsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('experience_attachments')->delete();
        
        \DB::table('experience_attachments')->insert(array (
            0 => 
            array (
                'id' => 2,
                'experience_id' => 1,
                'type' => 'file',
                'title' => 'Sertifikat',
                'file_path' => 'attachments/QmPAhyLhZVvrrrFFWbOGzUCCwTI22MX6L6RUt5UD.pdf',
                'original_name' => NULL,
                'mime_type' => NULL,
                'file_size' => NULL,
                'url' => NULL,
                'sort_order' => 0,
                'is_visible' => 1,
                'created_at' => '2026-11-30 18:02:07',
                'updated_at' => '2026-11-30 18:04:46',
            ),
            1 => 
            array (
                'id' => 3,
                'experience_id' => 2,
                'type' => 'file',
                'title' => 'Sertifikat',
                'file_path' => 'attachments/ZxkXCkloftGMUqToN7ht7naU4OVqXZQrKm1ebQ1E.jpg',
                'original_name' => NULL,
                'mime_type' => NULL,
                'file_size' => NULL,
                'url' => NULL,
                'sort_order' => 0,
                'is_visible' => 1,
                'created_at' => '2026-11-30 18:22:01',
                'updated_at' => '2026-11-30 18:22:01',
            ),
            2 => 
            array (
                'id' => 4,
                'experience_id' => 3,
                'type' => 'file',
                'title' => 'Sertifikat',
                'file_path' => 'attachments/0QxnFmrPdnqH2Xwm99Gwkhgaw32pvMm0ZRe4R9nv.jpg',
                'original_name' => NULL,
                'mime_type' => NULL,
                'file_size' => NULL,
                'url' => NULL,
                'sort_order' => 0,
                'is_visible' => 1,
                'created_at' => '2026-11-30 18:42:55',
                'updated_at' => '2026-11-30 18:42:55',
            ),
        ));
        
        
    }
}