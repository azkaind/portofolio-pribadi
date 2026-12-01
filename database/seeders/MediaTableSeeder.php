<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MediaTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('media')->delete();
        
        \DB::table('media')->insert(array (
            0 => 
            array (
                'id' => 1,
                'mediable_type' => 'App\\Models\\Experience',
                'mediable_id' => 1,
                'type' => 'image',
                'path' => 'experiences/gallery/SUDFpuUYDB6W1tW43uVf1iSIMqtFNlg8W0SFxI9q.jpg',
                'caption' => NULL,
                'sort_order' => 1,
                'created_at' => '2026-11-30 18:59:15',
                'updated_at' => '2026-11-30 18:59:15',
            ),
            1 => 
            array (
                'id' => 2,
                'mediable_type' => 'App\\Models\\Experience',
                'mediable_id' => 1,
                'type' => 'image',
                'path' => 'experiences/gallery/0OprJN2Bu4xnYFYjYFO4YrP46D0BVVTpNNz9yv5z.jpg',
                'caption' => NULL,
                'sort_order' => 2,
                'created_at' => '2026-11-30 18:59:15',
                'updated_at' => '2026-11-30 18:59:15',
            ),
            2 => 
            array (
                'id' => 3,
                'mediable_type' => 'App\\Models\\Experience',
                'mediable_id' => 2,
                'type' => 'image',
                'path' => 'experiences/gallery/uKIdL26bSH7XiokAPUSedP5J64lwPYSDhvTJfYXe.jpg',
                'caption' => NULL,
                'sort_order' => 1,
                'created_at' => '2026-11-30 19:00:33',
                'updated_at' => '2026-11-30 19:00:33',
            ),
            3 => 
            array (
                'id' => 4,
                'mediable_type' => 'App\\Models\\Experience',
                'mediable_id' => 2,
                'type' => 'image',
                'path' => 'experiences/gallery/iPRnrUc6QqpBGtlcF0Q2BzgCb10mjx2IH4x3RiBz.jpg',
                'caption' => NULL,
                'sort_order' => 2,
                'created_at' => '2026-11-30 19:00:33',
                'updated_at' => '2026-11-30 19:00:33',
            ),
            4 => 
            array (
                'id' => 5,
                'mediable_type' => 'App\\Models\\Experience',
                'mediable_id' => 2,
                'type' => 'image',
                'path' => 'experiences/gallery/hUCpN9vUOsWvCvrAK6qBXlc5NPctsG2DWxssgIDd.jpg',
                'caption' => NULL,
                'sort_order' => 3,
                'created_at' => '2026-11-30 19:00:33',
                'updated_at' => '2026-11-30 19:00:33',
            ),
            5 => 
            array (
                'id' => 6,
                'mediable_type' => 'App\\Models\\Project',
                'mediable_id' => 3,
                'type' => 'image',
                'path' => 'projects/gallery/7RzbMXgbTTDAqdwq6uTYx6YAt8wYHz90gq0lnMIK.png',
                'caption' => NULL,
                'sort_order' => 1,
                'created_at' => '2026-11-30 19:04:31',
                'updated_at' => '2026-11-30 19:04:31',
            ),
            6 => 
            array (
                'id' => 7,
                'mediable_type' => 'App\\Models\\Project',
                'mediable_id' => 3,
                'type' => 'image',
                'path' => 'projects/gallery/M5QFwYxKlWM3vZLVrzJIgiarNKXBMgA17vJCS90c.png',
                'caption' => NULL,
                'sort_order' => 2,
                'created_at' => '2026-11-30 19:04:31',
                'updated_at' => '2026-11-30 19:04:31',
            ),
            7 => 
            array (
                'id' => 8,
                'mediable_type' => 'App\\Models\\Project',
                'mediable_id' => 4,
                'type' => 'image',
                'path' => 'projects/gallery/lDXYYbiAFbPDBviwM6jkcjsXxpBi8ps0CnkQlWtk.png',
                'caption' => NULL,
                'sort_order' => 1,
                'created_at' => '2026-11-30 19:05:22',
                'updated_at' => '2026-11-30 19:05:22',
            ),
            8 => 
            array (
                'id' => 9,
                'mediable_type' => 'App\\Models\\Project',
                'mediable_id' => 4,
                'type' => 'image',
                'path' => 'projects/gallery/xiGnI9HVaiyQySRYOjNFzAPhRpP7MRYrXtotpMCf.png',
                'caption' => NULL,
                'sort_order' => 2,
                'created_at' => '2026-11-30 19:05:22',
                'updated_at' => '2026-11-30 19:05:22',
            ),
            9 => 
            array (
                'id' => 10,
                'mediable_type' => 'App\\Models\\Project',
                'mediable_id' => 5,
                'type' => 'image',
                'path' => 'projects/gallery/fENAQ0FXfA2WCm7UXwAeFcUFEjvkB5k97SApt9W6.png',
                'caption' => NULL,
                'sort_order' => 1,
                'created_at' => '2026-11-30 19:06:16',
                'updated_at' => '2026-11-30 19:06:16',
            ),
            10 => 
            array (
                'id' => 11,
                'mediable_type' => 'App\\Models\\Project',
                'mediable_id' => 5,
                'type' => 'image',
                'path' => 'projects/gallery/vzj0j6lE1Wf1LUBjdelNQ21x4eh3ubR2iM21lgEo.png',
                'caption' => NULL,
                'sort_order' => 2,
                'created_at' => '2026-11-30 19:06:16',
                'updated_at' => '2026-11-30 19:06:16',
            ),
            11 => 
            array (
                'id' => 12,
                'mediable_type' => 'App\\Models\\Project',
                'mediable_id' => 6,
                'type' => 'image',
                'path' => 'projects/gallery/HAFcbPazYN2uDRThf1KKv854FCSASqPVNi2g2ZfC.png',
                'caption' => NULL,
                'sort_order' => 1,
                'created_at' => '2026-11-30 19:06:58',
                'updated_at' => '2026-11-30 19:06:58',
            ),
            12 => 
            array (
                'id' => 13,
                'mediable_type' => 'App\\Models\\Project',
                'mediable_id' => 6,
                'type' => 'image',
                'path' => 'projects/gallery/F4L0EW7EYKNdYXv7n4AfaH4v1mC6TKxgjZVOcEFk.png',
                'caption' => NULL,
                'sort_order' => 2,
                'created_at' => '2026-11-30 19:06:58',
                'updated_at' => '2026-11-30 19:06:58',
            ),
            13 => 
            array (
                'id' => 14,
                'mediable_type' => 'App\\Models\\Project',
                'mediable_id' => 7,
                'type' => 'image',
                'path' => 'projects/gallery/gyu5mzh2zRDRYs8Fmm3crXwjvTWnlCEOuYEKS3bW.png',
                'caption' => NULL,
                'sort_order' => 1,
                'created_at' => '2026-11-30 19:07:39',
                'updated_at' => '2026-11-30 19:07:39',
            ),
            14 => 
            array (
                'id' => 15,
                'mediable_type' => 'App\\Models\\Project',
                'mediable_id' => 7,
                'type' => 'image',
                'path' => 'projects/gallery/FYkEx9RqAMlhJd1DNno7Zb1Cr4lOlXCYklpLbtyA.png',
                'caption' => NULL,
                'sort_order' => 2,
                'created_at' => '2026-11-30 19:07:39',
                'updated_at' => '2026-11-30 19:07:39',
            ),
            15 => 
            array (
                'id' => 16,
                'mediable_type' => 'App\\Models\\Project',
                'mediable_id' => 1,
                'type' => 'image',
                'path' => 'projects/gallery/OsWWMtjE1piquxPsKy3EK0x6I3bhYoKnWnqJJEln.jpg',
                'caption' => NULL,
                'sort_order' => 1,
                'created_at' => '2026-11-30 19:08:26',
                'updated_at' => '2026-11-30 19:08:26',
            ),
            16 => 
            array (
                'id' => 17,
                'mediable_type' => 'App\\Models\\Project',
                'mediable_id' => 1,
                'type' => 'image',
                'path' => 'projects/gallery/sxnnMoy8ItYABdb8vWYIQzQFEb0YdwtB4RWzbx1I.jpg',
                'caption' => NULL,
                'sort_order' => 2,
                'created_at' => '2026-11-30 19:08:26',
                'updated_at' => '2026-11-30 19:08:26',
            ),
            17 => 
            array (
                'id' => 18,
                'mediable_type' => 'App\\Models\\Project',
                'mediable_id' => 2,
                'type' => 'image',
                'path' => 'projects/gallery/ukkhSSI6gR9KV8A2hWnzVJpy4hNjqzU0gfKSTS2H.jpg',
                'caption' => NULL,
                'sort_order' => 1,
                'created_at' => '2026-11-30 19:09:14',
                'updated_at' => '2026-11-30 19:09:14',
            ),
        ));
        
        
    }
}