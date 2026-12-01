<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProjectsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('projects')->delete();
        
        \DB::table('projects')->insert(array (
            0 => 
            array (
                'id' => 1,
                'title' => 'Sistem Apotek',
                'slug' => 'sistem-apotek',
                'summary' => 'Aplikasi Apotek Barokah berbasis Java console yang digunakan untuk mengelola transaksi pembelian obat.',
                'description' => '<p>Project ini adalah aplikasi <strong>Apotek Barokah berbasis Java console</strong> yang digunakan untuk mengelola transaksi pembelian obat. Pengguna dapat login, memilih jenis dan jumlah obat, memproses resep dokter, melakukan pembayaran melalui tunai, BPJS, atau asuransi, serta mencetak struk transaksi. Data obat meliputi nama, stok, harga, dan tanggal kadaluarsa.</p>',
                'role' => 'Java Developer',
                'thumbnail_path' => 'projects/thumbnails/vTiBmPsvL3WSkL5AAar9uJuFS4DlCjrJnLjEl459.jpg',
                'demo_url' => NULL,
                'repo_url' => 'https://github.com/azkaind/Apotek',
                'started_at' => '2022-12-23',
                'finished_at' => '2022-12-27',
                'status' => 'published',
                'is_featured' => 1,
                'sort_order' => 1,
                'published_at' => '2022-12-27 10:03:13',
                'deleted_at' => NULL,
                'created_at' => '2026-11-30 10:03:13',
                'updated_at' => '2026-11-30 14:23:34',
            ),
            1 => 
            array (
                'id' => 2,
                'title' => 'Sistem Inventaris Jurusan Berbasis Web ',
                'slug' => 'inventaris',
                'summary' => 'Solusi mudah dan efisien untuk pengelolaan inventaris dan pelaporan.',
            'description' => '<p>Sistem Inventaris JTI adalah situs web yang dirancang bagi pengguna untuk mengelola inventaris dan membuat laporan. Aplikasi ini menawarkan antarmuka yang responsif dan ramah pengguna yang mudah digunakan. Selain itu, aplikasi ini menggunakan pola MVC (Model-View-Controller).</p>',
                'role' => 'Database Engineer',
                'thumbnail_path' => 'projects/thumbnails/m0z76znuv1qF8j4PSnFgiC7ZWrZ3YQTLoBaoMsRv.jpg',
                'demo_url' => NULL,
                'repo_url' => 'https://github.com/hbbspace/JTInventory',
                'started_at' => '2023-11-21',
                'finished_at' => '2024-06-01',
                'status' => 'published',
                'is_featured' => 1,
                'sort_order' => 2,
                'published_at' => '2024-01-07 10:03:13',
                'deleted_at' => NULL,
                'created_at' => '2026-11-30 10:03:13',
                'updated_at' => '2026-11-30 14:44:05',
            ),
            2 => 
            array (
                'id' => 3,
                'title' => 'Sistem Informasi Bantuan Sosial Berbasis Web',
                'slug' => 'sistem-informasi-bantuan-sosial-berbasis-web',
                'summary' => 'Pengelolaan bantuan sosial yang efisien, transparan, dan akuntabel.',
            'description' => '<p>Sistem Informasi Bantuan Sosial (Bansos) RW dirancang untuk membantu pencatatan, pendistribusian, dan pelaporan bantuan sosial. Sistem ini diharapkan dapat meningkatkan efisiensi, transparansi, dan akuntabilitas penyaluran bantuan sosial.</p>',
                'role' => 'Backend Developer',
                'thumbnail_path' => 'projects/thumbnails/g4Y6yg7RUE6Q3PwYmFolKYIO0u1m52ZRWH8borZr.jpg',
                'demo_url' => NULL,
                'repo_url' => 'https://github.com/nrhlzanin/BANSOS',
                'started_at' => '2024-02-21',
                'finished_at' => '2024-07-01',
                'status' => 'published',
                'is_featured' => 1,
                'sort_order' => 0,
                'published_at' => '2024-07-02 14:45:14',
                'deleted_at' => NULL,
                'created_at' => '2026-11-30 14:57:45',
                'updated_at' => '2026-11-30 14:57:45',
            ),
            3 => 
            array (
                'id' => 4,
                'title' => 'Aplikasi Pendeteksi Ekspresi Wajah Berbasis Mobile',
                'slug' => 'aplikasi-pendeteksi-ekspresi-wajah-berbasis-mobile',
                'summary' => 'Kenali Ekspresi, Pahami Emosi dengan Teknologi AI.',
            'description' => '<p>Aplikasi pendeteksi ekspresi wajah Exprimo adalah solusi berbasis AI yang dirancang untuk mengenali berbagai ekspresi wajah secara akurat dan efisien. Dibangun dengan teknologi Computer Vision dan model Convolutional Neural Network (CNN), aplikasi ini dapat digunakan untuk berbagai keperluan, mulai dari analisis ekspresi hingga interaksi pengguna yang lebih interaktif.</p><p><br></p><h4 style="text-align: justify;"><strong>Fitur Utama:</strong></h4><ol start="1"><li><p style="text-align: justify;"><strong>Live Scanning<br>	</strong>Aplikasi mendukung deteksi ekspresi wajah secara real-time menggunakan kamera perangkat. Fitur ini memungkinkan pengguna untuk menganalisis ekspresi wajah secara langsung tanpa perlu mengunggah foto atau video.</p></li><li><p style="text-align: justify;"><strong>Import Foto<br>	</strong>Pengguna dapat mengunggah foto dari galeri untuk dianalisis. Aplikasi akan membaca wajah dalam gambar yang diimpor dan memberikan hasil berupa jenis ekspresi wajah beserta tingkat kepercayaannya.</p></li><li><p style="text-align: justify;"><strong>Face Quest<br>	</strong>Fitur ini dirancang sebagai pengalaman interaktif untuk pengguna. Face Quest menggabungkan deteksi ekspresi wajah dengan elemen permainan, di mana pengguna diberi tantangan untuk meniru ekspresi tertentu yang akan diverifikasi oleh sistem.</p></li></ol>',
                'role' => 'Full Stack Developer',
                'thumbnail_path' => 'projects/thumbnails/TGnQ3ce4lM1HwTRYI4G9Hot2lZ5OBVm51RxfDgUI.jpg',
                'demo_url' => NULL,
                'repo_url' => 'https://github.com/Fadhlurhmn/exprimo',
                'started_at' => '2024-10-24',
                'finished_at' => '2024-12-01',
                'status' => 'published',
                'is_featured' => 1,
                'sort_order' => 0,
                'published_at' => '2026-11-30 14:58:15',
                'deleted_at' => NULL,
                'created_at' => '2026-11-30 15:22:07',
                'updated_at' => '2026-11-30 15:22:07',
            ),
            4 => 
            array (
                'id' => 5,
                'title' => 'Analisis dan Pengujian Fungsionalitas Website KarirCPNS Menggunakan Metode Black Box Testing',
                'slug' => 'analisis-dan-pengujian-fungsionalitas-website-karircpns-menggunakan-metode-black-box-testing',
                'summary' => 'Menguji Setiap Fungsi, Menjamin Kualitas, Mewujudkan Website yang Andal.',
            'description' => '<p>Website KarirCPNS merupakan platform berbasis web yang menyediakan informasi dan layanan terkait persiapan karier serta seleksi Calon Pegawai Negeri Sipil (CPNS). Sebagai sebuah platform digital, setiap fitur yang tersedia perlu dipastikan dapat berjalan dengan baik, sesuai dengan kebutuhan, dan memberikan pengalaman penggunaan yang optimal.</p><p>Dalam proyek ini, saya berperan sebagai <strong>Quality Assurance (QA)</strong> yang bertanggung jawab melakukan analisis dan pengujian terhadap fungsionalitas website KarirCPNS. Pengujian dilakukan untuk memastikan bahwa setiap fitur dapat beroperasi sesuai dengan spesifikasi dan kebutuhan pengguna, serta meminimalkan kemungkinan terjadinya kesalahan atau bug pada sistem.</p><h3>Tujuan Proyek</h3><p>Proyek ini bertujuan untuk:</p><ul><li><p>Memastikan seluruh fitur website KarirCPNS berjalan sesuai dengan fungsinya.</p></li><li><p>Mengidentifikasi kesalahan (bug) atau ketidaksesuaian pada sistem.</p></li><li><p>Menyusun test scenario sebagai panduan dalam proses pengujian.</p></li><li><p>Memastikan input dan output sistem sesuai dengan hasil yang diharapkan.</p></li><li><p>Meningkatkan kualitas, keandalan, dan kenyamanan pengguna dalam mengakses website.</p></li></ul><h3>Metodologi Pengujian</h3><p>Dalam pelaksanaan proyek ini, saya menggunakan metode <strong>Black Box Testing</strong>, yaitu metode pengujian perangkat lunak yang berfokus pada pengujian fungsionalitas sistem tanpa perlu mengetahui struktur kode atau proses internal aplikasi.</p><p>Pengujian dilakukan dengan memberikan berbagai input pada fitur website, kemudian membandingkan hasil aktual (Actual Result) dengan hasil yang diharapkan (Expected Result).</p><p>Tahapan pengujian meliputi:</p><ol start="1"><li><p><strong>Analisis Fitur:</strong> Mengidentifikasi fitur-fitur yang tersedia pada website KarirCPNS.</p></li><li><p><strong>Penyusunan Test Scenario:</strong> Membuat skenario pengujian berdasarkan fungsi dan kebutuhan setiap fitur.</p></li><li><p><strong>Penyusunan Test Case:</strong> Menentukan langkah-langkah pengujian, data input, hasil yang diharapkan, dan kondisi pengujian.</p></li><li><p><strong>Pelaksanaan Testing:</strong> Melakukan pengujian secara langsung pada website berdasarkan test scenario dan test case yang telah dibuat.</p></li><li><p><strong>Identifikasi Bug:</strong> Mencatat setiap ketidaksesuaian antara hasil aktual dan hasil yang diharapkan.</p></li><li><p><strong>Dokumentasi Hasil Testing:</strong> Mendokumentasikan hasil pengujian sebagai bahan evaluasi dan tindak lanjut perbaikan.</p></li></ol><h3>Peran dan Tanggung Jawab Saya sebagai QA</h3><p>Dalam proyek ini, tanggung jawab saya meliputi:</p><ul><li><p>Melakukan analisis terhadap fitur dan alur penggunaan website KarirCPNS.</p></li><li><p>Membuat dan mendokumentasikan test scenario.</p></li><li><p>Menyusun test case berdasarkan kebutuhan pengujian.</p></li><li><p>Melakukan functional testing menggunakan metode Black Box Testing.</p></li><li><p>Melakukan pengujian positif (Positive Testing) dan negatif (Negative Testing).</p></li><li><p>Membandingkan hasil aktual dengan hasil yang diharapkan.</p></li><li><p>Mengidentifikasi, mencatat, dan melaporkan bug atau defect yang ditemukan.</p></li><li><p>Menyusun dokumentasi hasil pengujian untuk mendukung proses evaluasi kualitas sistem.</p></li></ul>',
            'role' => 'Quality Assurance (QA)',
                'thumbnail_path' => 'projects/thumbnails/xeFaCbJGESLanst5QNVIHeQKnKPxKsltcjX3hQOx.jpg',
                'demo_url' => NULL,
                'repo_url' => NULL,
                'started_at' => NULL,
                'finished_at' => NULL,
                'status' => 'published',
                'is_featured' => 1,
                'sort_order' => 0,
                'published_at' => '2025-02-28 15:23:05',
                'deleted_at' => NULL,
                'created_at' => '2026-11-30 15:36:01',
                'updated_at' => '2026-11-30 15:36:01',
            ),
            5 => 
            array (
                'id' => 6,
                'title' => 'Sistem Manajemen Berbasis Web Brand Guidelines',
                'slug' => 'sistem-manajemen-berbasis-web-brand-guidelines',
                'summary' => '"Kelola Identitas Merek, Jaga Konsistensi Visual Perusahaan."',
            'description' => '<p>Web Based Brand Guidelines Management System merupakan sebuah proyek pengembangan sistem informasi berbasis website yang dirancang untuk PT Multi Spunindo Jaya Tbk, sebuah perusahaan manufaktur yang berlokasi di Sidoarjo. Proyek ini bertujuan untuk membangun sebuah platform digital yang dapat digunakan sebagai pusat pengelolaan, penyimpanan, pendistribusian, serta penyajian seluruh aset dan pedoman identitas visual perusahaan (Brand Guidelines) secara terstruktur dan terpusat.</p><p>Proyek ini dilatarbelakangi oleh kebutuhan perusahaan dalam menjaga konsistensi penggunaan identitas visual pada berbagai media komunikasi, baik untuk kebutuhan internal maupun eksternal perusahaan. Identitas visual seperti logo, warna perusahaan, tipografi, dokumen, komponen visual, dan mockup merupakan elemen penting yang merepresentasikan karakter serta citra perusahaan. Oleh karena itu, setiap aset tersebut perlu memiliki standar penggunaan yang jelas agar dapat digunakan secara seragam oleh seluruh pihak yang berkepentingan.</p><p>Sebelum adanya sistem ini, proses distribusi dan penggunaan aset Brand Guidelines masih dilakukan secara manual atau semi-digital melalui berbagai media, seperti email, penyimpanan lokal, maupun perangkat penyimpanan eksternal seperti flashdisk. Kondisi tersebut menimbulkan beberapa kendala, di antaranya penyimpanan aset yang belum terpusat, kesulitan memastikan seluruh pengguna memperoleh file dengan versi terbaru, serta keterbatasan akses terhadap aset berdasarkan departemen maupun lokasi kerja. Selain itu, terdapat potensi penggunaan file lama yang masih tersimpan pada perangkat masing-masing pengguna sehingga dapat menyebabkan ketidakkonsistenan identitas visual perusahaan.</p><p>Untuk mengatasi permasalahan tersebut, dikembangkan sebuah sistem manajemen Brand Guidelines berbasis web yang berfungsi sebagai pusat informasi dan pengelolaan seluruh aset digital perusahaan. Melalui sistem ini, pengguna dapat mengakses pedoman merek melalui satu platform tanpa harus mencari atau meminta file secara manual kepada pihak tertentu. Seluruh aset yang tersedia dikelompokkan berdasarkan kategori sehingga lebih mudah ditemukan, dipahami, dan digunakan sesuai kebutuhan.</p><p>Sistem ini dirancang dengan dua kelompok pengguna utama, yaitu Guest atau pengguna umum dan pengguna administratif yang terdiri dari Admin serta MIS sebagai Super Admin. Guest memiliki akses untuk melihat informasi Brand Guidelines, menjelajahi berbagai kategori aset, melakukan pencarian, serta mengunduh file yang tersedia. Sementara itu, Admin bertanggung jawab terhadap pengelolaan dan pembaruan konten, sedangkan MIS memiliki hak akses lebih luas untuk mengelola pengguna, menu, layout, serta keseluruhan aset yang terdapat di dalam sistem.</p><p>Dari sisi fungsionalitas, website ini menyediakan beberapa menu utama yang mencakup Brand atau Logo, Typography, Document, Visual Component, dan Mockup. Pada menu Brand atau Logo, pengguna dapat melihat identitas logo resmi perusahaan, berbagai variasi logo, serta panduan penggunaan yang benar dan hal-hal yang perlu dihindari dalam penerapannya. Menu Typography menyediakan informasi mengenai jenis huruf atau font yang digunakan sebagai standar identitas visual perusahaan. Menu Document berfungsi sebagai tempat penyediaan berbagai dokumen pendukung, template, dan file desain yang dapat dimanfaatkan sesuai kebutuhan perusahaan.</p><p>Selanjutnya, menu Visual Component menyajikan berbagai elemen grafis yang menjadi bagian dari identitas visual perusahaan, seperti warna, pola, dan komponen desain lainnya. Sementara itu, menu Mockup menampilkan contoh penerapan identitas visual perusahaan pada berbagai media atau produk sehingga pengguna dapat memperoleh gambaran mengenai implementasi desain secara lebih nyata. Setiap kategori dirancang agar dapat menampilkan informasi, gambar, deskripsi, serta file yang dapat diakses atau diunduh oleh pengguna.</p><p>Salah satu fitur utama dalam proyek ini adalah pengelolaan layout dan konten secara dinamis melalui halaman administratif. Admin tidak hanya dapat menambahkan atau memperbarui isi konten, tetapi juga dapat mengatur struktur tampilan setiap halaman sesuai kebutuhan. Pengaturan tersebut meliputi penambahan layout baru, pengubahan layout yang sudah tersedia, penghapusan layout, serta pengaturan urutan tampilan menggunakan mekanisme drag and drop. Admin juga dapat menentukan jenis komponen atau kartu yang digunakan, seperti carousel, informational card, download card, dan guideline card.</p><p>Pada setiap layout, Admin dapat mengelola konten dengan melakukan penambahan, pengeditan, maupun penghapusan data. Informasi yang dikelola dapat berupa judul, deskripsi, gambar, serta file pendukung yang berkaitan dengan kategori Brand Guidelines. Setiap perubahan akan melalui proses validasi sebelum disimpan ke dalam database. Sistem kemudian memberikan respons berupa notifikasi keberhasilan atau kegagalan proses. Konten yang disimpan dalam kondisi nonaktif tidak akan ditampilkan kepada pengguna publik sampai Admin memutuskan untuk mempublikasikannya.</p><p>Untuk mendukung kemudahan penggunaan, sistem juga dirancang dengan fitur pencarian global yang memungkinkan pengguna menemukan informasi atau aset berdasarkan kata kunci tertentu dari berbagai kategori. Selain itu, tersedia fitur pengaturan bahasa yang memungkinkan tampilan website menggunakan bahasa Indonesia maupun bahasa Inggris. Fitur ini memberikan fleksibilitas bagi pengguna dalam memahami informasi yang disajikan oleh sistem.</p><p>Fitur lain yang turut menjadi bagian dari rancangan sistem adalah integrasi dengan Photopea untuk mendukung proses pengeditan file desain tertentu. Pada kategori dokumen, misalnya, pengguna dapat memilih file yang tersedia dan apabila file tersebut mendukung fitur pengeditan, sistem dapat mengarahkan pengguna ke aplikasi Photopea. Dengan demikian, pengguna tidak hanya dapat mengunduh aset, tetapi juga memperoleh kemudahan dalam mengakses dan mengedit file desain yang diperlukan.</p>',
                'role' => 'Full Stack Developer & System Analyst',
                'thumbnail_path' => 'projects/thumbnails/6UBVQBDNCJUQDVX2kVhTeUV5kpwpbgtV2Fpb4LWb.jpg',
                'demo_url' => NULL,
                'repo_url' => NULL,
                'started_at' => NULL,
                'finished_at' => NULL,
                'status' => 'published',
                'is_featured' => 1,
                'sort_order' => 0,
                'published_at' => '2025-12-25 15:36:14',
                'deleted_at' => NULL,
                'created_at' => '2026-11-30 16:06:38',
                'updated_at' => '2026-11-30 16:06:38',
            ),
            6 => 
            array (
                'id' => 7,
                'title' => 'Pengembangan High Performance Application MBLB di Kabupaten Lumajang',
                'slug' => 'pengembangan-high-performance-application-mblb-di-kabupaten-lumajang',
                'summary' => 'Transformasi Digital Pajak MBLB: Lebih Cepat, Lebih Aman, Lebih Andal.',
            'description' => '<h2>Inti Deskripsi Proyek</h2><p>Proyek ini berfokus pada pengembangan High Performance Application sebagai sistem pengganti E-PAJAK MBLB (E-PASIR) Kabupaten Lumajang untuk meningkatkan performa, keandalan, dan keamanan pengelolaan pajak Mineral Bukan Logam dan Batuan (MBLB). Sistem dikembangkan menggunakan teknologi Angular, Java Spring Boot, dan PostgreSQL sebagai alternatif dari sistem lama berbasis Nuxt.js, Golang, dan PostgreSQL.</p><p>Penelitian ini menerapkan pendekatan comparative quasi-experimental study dengan membandingkan performa dan keamanan sistem lama dan sistem baru. Pengujian dilakukan menggunakan Apache JMeter untuk mengukur performa serta SQLMap dan OWASP ZAP untuk mengidentifikasi kerentanan keamanan. Hasil pengujian dianalisis menggunakan paired t-test dan Cohen&#039;s d untuk mengukur signifikansi serta besaran peningkatan.</p><p>Tujuan utama proyek adalah menghasilkan aplikasi perpajakan MBLB yang memiliki performa lebih optimal, keamanan lebih terjamin, serta didukung hasil evaluasi empiris sebagai dasar peningkatan kualitas layanan digital pemerintah daerah.</p>',
                'role' => 'All Role',
                'thumbnail_path' => 'projects/thumbnails/ieosZVmVqsVsRgjTFneVA7qxuYtbFDVCcz20uK5Q.jpg',
                'demo_url' => NULL,
                'repo_url' => 'https://github.com/azkaind/epasir-spring-app',
                'started_at' => '2026-02-26',
                'finished_at' => '2026-07-23',
                'status' => 'published',
                'is_featured' => 1,
                'sort_order' => 0,
                'published_at' => '2026-07-30 16:07:52',
                'deleted_at' => NULL,
                'created_at' => '2026-11-30 17:00:58',
                'updated_at' => '2026-11-30 17:00:58',
            ),
        ));
        
        
    }
}