<?php
namespace Config;
use CodeIgniter\Config\BaseConfig;

class Site extends BaseConfig
{
    public array $nav = [
        [
            'name' => '<i class="bi bi-house"></i>',
            'link' => '#',
        ],
        [
            'name' => 'Portofolio',
            'link' => '#',
        ],
        [
            'name' => 'Video',
            'link' => '#',
        ],
        [
            'name' => 'Harga & Layanan',
            'link' => '#',
        ],
        [
            'name' => 'Tentang Kami',
            'link' => '#',
        ],
        [
            'name' => 'Informasi',
            'link' => '#',
        ],
        [
            'name' => 'Kontak',
            'link' => '#',
        ],
        [
            'name' => '<i class="bi bi-person"></i>',
            'link' => '#',
        ],
        [
            'name' => '<i class="bi bi-translate"></i>',
            'link' => '#',
        ],
        [
            'name' => '<i class="bi bi-search"></i>',
            'link' => '#',
        ],
    ];
    // HERO BANNER - CUSTOM, BUKAN DARI POST
    /*public array $hero = [
        'title' => 'Membangun Impian, Dengan Presisi & Hati',
        'subtitle' => 'CV Mentari Cahaya Mandiri - Jasa Pembangunan Rumah, Villa, Masjid, Ruko di Bandung',
        'image' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=1920&q=80',
        'image_alt' => 'Proyek Pembangunan CV Mentari Cahaya Mandiri',
    ];*/

    public int $projectCount = 2766;

    // SERVICE CATEGORY - 6 KATEGORI
    public array $categories = [
        ['name' => 'Rumah Tinggal', 'link' => '#', 'icon' => 'bi bi-house'],
        ['name' => 'Villa', 'link' => '#', 'icon' => 'bi bi-house-heart'],
        ['name' => 'Masjid', 'link' => '#', 'icon' => 'bi bi-building'],
        ['name' => 'Ruko / Kantor', 'link' => '#', 'icon' => 'bi bi-briefcase'],
        ['name' => 'Renovasi', 'link' => '#', 'icon' => 'bi bi-hammer'],
        ['name' => 'Desain Interior', 'link' => '#', 'icon' => 'bi bi-palette'],
    ];

    // APA YANG ANDA DAPATKAN
    public array $services = [
        ['judul' => 'Desain Gratis', 'gambar' => 'desain.png'],
        ['judul' => 'RAB Transparan', 'gambar' => 'rab.png'],
        ['judul' => 'Garansi 1 Tahun', 'gambar' => 'garansi.png'],
        ['judul' => 'Tukang Berpengalaman', 'gambar' => 'tukang.png'],
        ['judul' => 'Material Berkualitas', 'gambar' => 'material.png'],
        ['judul' => 'Tepat Waktu', 'gambar' => 'waktu.png'],
    ];

    // KERUGIAN TANPA KONTRAKTOR
    public array $kerugian = [
        ['Biaya membengkak karena tidak ada RAB yang jelas'],
        ['Material ditilep / kualitas tidak sesuai spek'],
        ['Tukang kabur di tengah jalan, proyek mangkrak'],
        ['Hasil tidak sesuai desain, bongkar pasang terus'],
        ['Tidak ada garansi, rusak harus bayar lagi'],
        ['Waktu molor berbulan-bulan tanpa kepastian'],
    ];

    // KEUNTUNGAN PAKAI CV MENTARI
    public array $keuntungan = [
        ['RAB transparan, tidak ada biaya siluman'],
        ['Kontrak kerja jelas & bergaransi 1 tahun'],
        ['Tukang berpengalaman & diawasi mandor'],
        ['Progress harian bisa dipantau via foto / video'],
        ['Material sesuai spek, bisa cek langsung'],
        ['Tepat waktu, ada jadwal serah terima'],
    ];

    // KLIEN
    public array $klien = [
        ['name' => 'Klien 1', 'logo' => 'https://via.placeholder.com/400x225?text=Klien+1'],
        ['name' => 'Klien 2', 'logo' => 'https://via.placeholder.com/400x225?text=Klien+2'],
        ['name' => 'Klien 3', 'logo' => 'https://via.placeholder.com/400x225?text=Klien+3'],
        ['name' => 'Klien 4', 'logo' => 'https://via.placeholder.com/400x225?text=Klien+4'],
        ['name' => 'Klien 5', 'logo' => 'https://via.placeholder.com/400x225?text=Klien+5'],
        ['name' => 'Klien 6', 'logo' => 'https://via.placeholder.com/400x225?text=Klien+6'],
    ];

    //halaman yang dijadikan homepage
    public string $homepagePostSlug = 'jasa-kontraktor-pembangunan-rumah-klasik-rumah-modern-villa-ruko-kos-kosan-di-bandung';

    // PROSES KERJA KAMI
    public array $proses = [
        ['icon' => 'bi bi-chat-dots', 'title' => '1. Konsultasi Gratis', 'desc' => 'Ceritakan kebutuhan & budget kamu, kami bantu hitung RAB transparan.'],
        ['icon' => 'bi bi-pencil-square', 'title' => '2. Desain & RAB', 'desc' => 'Desain dibuat sesuai keinginan, RAB disepakati sebelum mulai.'],
        ['icon' => 'bi bi-hammer', 'title' => '3. Pembangunan', 'desc' => 'Dikerjakan tukang berpengalaman, progress bisa dipantau harian.'],
        ['icon' => 'bi bi-key', 'title' => '4. Serah Terima', 'desc' => 'Cek hasil bersama, serah terima kunci + garansi 1 tahun.'],
    ];

    // MENGAPA ANDA MEMILIH - CUSTOM
// 1 item = 1 alasan
// image = gambar card, title = heading, content = paragraf
    public array $alasan = [
        [
            'image' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=800&q=80',
            'title' => 'Garansi 1 Tahun',
            'content' => 'Kami beri garansi 1 tahun untuk semua pekerjaan struktur. Kalau ada yang rusak karena pengerjaan kami, kami perbaiki gratis.',
        ],
        [
            'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=800&q=80',
            'title' => 'Tukang Berpengalaman',
            'content' => 'Tukang kami sudah 10+ tahun di bidangnya, diawasi mandor harian, dan progress bisa kamu pantau lewat foto / video.',
        ],
        [
            'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=800&q=80',
            'title' => 'RAB Transparan',
            'content' => 'RAB dihitung di depan, tidak ada biaya siluman. Semua material sesuai spek yang disepakati di kontrak.',
        ],
        [
            'image' => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=800&q=80',
            'title' => 'Tepat Waktu',
            'content' => 'Ada jadwal serah terima yang jelas di kontrak. Kalau molor karena kami, ada kompensasi sesuai perjanjian.',
        ],
    ];

    // KEUNTUNGAN LAIN - 1 CARD BESAR
    public array $keuntunganLain = [
        'title' => 'Keuntungan Lain Bersama CV Mentari Cahaya Mandiri',
        'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=1200&q=80',
        'content' => 'Selain garansi dan RAB transparan, kamu juga dapat konsultasi gratis seumur hidup untuk perawatan bangunan, plus prioritas penjadwalan untuk proyek berikutnya.',
    ];

    // FAQ
    public array $faq = [
        [
            'question' => 'Berapa biaya jasa pembangunan rumah per meter?',
            'answer' => 'Biaya mulai dari Rp 3,5 juta per meter, tergantung spek material dan desain. Untuk hitungan pasti, kami buatkan RAB gratis setelah survei.',
        ],
        [
            'question' => 'Apakah ada garansi?',
            'answer' => 'Ya, kami beri garansi 1 tahun untuk pekerjaan struktur. Kalau ada yang rusak karena pengerjaan kami, kami perbaiki gratis.',
        ],
        [
            'question' => 'Berapa lama proses pembangunan?',
            'answer' => 'Rumah 1 lantai rata-rata 3-4 bulan, 2 lantai 5-6 bulan, tergantung luas dan cuaca. Jadwal serah terima ditulis di kontrak.',
        ],
        [
            'question' => 'Apakah bisa konsultasi dulu sebelum deal?',
            'answer' => 'Bisa, konsultasi gratis via WhatsApp atau survei langsung ke lokasi. Tidak ada kewajiban untuk lanjut kalau belum cocok.',
        ],
    ];

    // KANTOR
    public array $kantor = [
        'name' => 'KANTOR GRC MCM GROUP BANDUNG',
        'address' => 'Jl. Raya Bypass Cicalengka KM. 29 (Depan SPPBE), Kec. Cicalengka, Kab. Bandung, Jawa Barat, Indonesia.',
        'link' => 'https://maps.app.goo.gl/bSJJQLMNPsPMBS1R7',
        'display' => '', // kosongkan, atau isi 'd-none' kalau label mau disembunyikan
    ];
}