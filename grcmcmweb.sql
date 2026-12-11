-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 01:21 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `grcmcmweb`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `slug` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Tutorial', 'tutorial', NULL, NULL),
(2, 'Teknologi', 'teknologi', NULL, NULL),
(3, 'Makanan', 'makanan', '2026-12-07 02:14:56', '2026-12-07 02:14:56');

-- --------------------------------------------------------

--
-- Table structure for table `papan`
--

CREATE TABLE `papan` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` varchar(50) NOT NULL,
  `slug` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `papan`
--

INSERT INTO `papan` (`id`, `name`, `type`, `slug`) VALUES
(1, 'Nav', 'nav', 'nav'),
(2, 'Counter', 'counter', 'counter'),
(3, 'Categories', 'categories', 'categories'),
(4, 'Services', 'services', 'services'),
(5, 'Kerugian', 'kerugian', 'kerugian'),
(6, 'Keuntungan', 'keuntungan', 'keuntungan'),
(7, 'Klien', 'klien', 'klien'),
(8, 'Proses', 'proses', 'proses'),
(9, 'Alasan', 'alasan', 'alasan'),
(10, 'Alasan Post', 'alasan-post', 'alasan-post'),
(11, 'FAQ', 'faq', 'faq');

-- --------------------------------------------------------

--
-- Table structure for table `papan_items`
--

CREATE TABLE `papan_items` (
  `id` int(11) NOT NULL,
  `id_papan` int(11) NOT NULL,
  `key1` text DEFAULT NULL,
  `key2` text DEFAULT NULL,
  `key3` text DEFAULT NULL,
  `key4` text DEFAULT NULL,
  `key5` text DEFAULT NULL,
  `value` int(11) DEFAULT 0,
  `sort` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `papan_items`
--

INSERT INTO `papan_items` (`id`, `id_papan`, `key1`, `key2`, `key3`, `key4`, `key5`, `value`, `sort`) VALUES
(1, 1, '<i class=\"bi bi-house\"></i>', '/', NULL, NULL, NULL, 0, 1),
(2, 1, 'Portofolio', '#', NULL, NULL, NULL, 0, 2),
(3, 1, 'Video', '#', NULL, NULL, NULL, 0, 3),
(4, 1, 'Harga & Layanan', '#', NULL, NULL, NULL, 0, 4),
(5, 1, 'Tentang Kami', '#', NULL, NULL, NULL, 0, 5),
(6, 1, 'Informasi', '#', NULL, NULL, NULL, 0, 6),
(7, 1, 'Kontak', '#', NULL, NULL, NULL, 0, 7),
(8, 1, '<i class=\"bi bi-person\"></i>', 'login', NULL, NULL, NULL, 0, 8),
(9, 1, '<i class=\"bi bi-translate\"></i>', '#', NULL, NULL, NULL, 0, 9),
(10, 1, '<i class=\"bi bi-search\"></i>', '#', NULL, NULL, NULL, 0, 10),
(11, 2, 'Proyek finish s/d', '', NULL, NULL, NULL, 925, 1),
(12, 3, 'Pembangunan Rumah Tinggal', '#', 'bi bi-house', NULL, NULL, 0, 1),
(13, 3, 'Villa', '#', 'bi bi-house-heart', NULL, NULL, 0, 2),
(14, 3, 'Masjid', '#', 'bi bi-building', NULL, NULL, 0, 3),
(15, 3, 'Ruko / Kantor', '#', 'bi bi-briefcase', NULL, NULL, 0, 4),
(16, 3, 'Renovasi', '#', 'bi bi-hammer', NULL, NULL, 0, 5),
(17, 3, 'Desain Interior', '#', 'bi bi-palette', NULL, NULL, 0, 6),
(18, 4, 'Simbol & Status Elit', 'simbol-status-elit.webp', NULL, NULL, NULL, 0, 1),
(19, 4, 'Tampilan Megah dan Elegan', 'megah-elegan.webp', NULL, NULL, NULL, 0, 2),
(20, 4, 'Tata Ruang Lega', 'tata-ruang-lega.webp', NULL, NULL, NULL, 0, 3),
(21, 4, 'Interior Lebih Nyaman', 'interior-nyaman.webp', NULL, NULL, NULL, 0, 4),
(22, 4, 'Struktur Lebih Aman', 'struktur-aman.webp', NULL, NULL, NULL, 0, 5),
(23, 4, 'Long Lasting Style', 'long-lasting.webp', NULL, NULL, NULL, 0, 6),
(24, 4, 'Cahaya Terang Alami', 'terang-alami.webp', NULL, NULL, NULL, 0, 7),
(25, 4, 'Sirkulasi Hybrid', 'sirkulasi-hybrid.webp', NULL, NULL, NULL, 0, 8),
(26, 4, 'Material Berkelas', 'material-berkelas.webp', NULL, NULL, NULL, 0, 9),
(27, 4, 'Fasilitas Lengkap', 'fasilitas-lengkap.webp', NULL, NULL, NULL, 0, 10),
(28, 4, 'Optimalisasi Lahan Kecil & Besar', 'lahan-optimal.webp', NULL, NULL, NULL, 0, 11),
(29, 4, 'Quality Control Berlapis', 'quality-control.webp', NULL, NULL, NULL, 0, 12),
(30, 4, 'Konsultasi Gratis', 'konsultasi.webp', NULL, NULL, NULL, 0, 13),
(31, 4, 'Revisi Sampai Puas', 'revisi.webp', NULL, NULL, NULL, 0, 14),
(32, 4, 'Pembayaran Bertahap', 'pembayaran.webp', NULL, NULL, NULL, 0, 15),
(33, 4, 'Gambar Denah 2D', 'denah.webp', NULL, NULL, NULL, 0, 16),
(34, 4, 'Gambar Desain 3D', '3d.webp', NULL, NULL, NULL, 0, 17),
(35, 4, 'Visual Render Eksterior', 'visual-eksterior.webp', NULL, NULL, NULL, 0, 18),
(36, 4, 'Bonus Suggest 3D Visual Interior', 'bonus-interior.webp', NULL, NULL, NULL, 0, 19),
(37, 4, 'Mendapatkan RAB', 'rab.webp', NULL, NULL, NULL, 0, 20),
(38, 4, 'Bonus Video 3D', 'video-3d.webp', NULL, NULL, NULL, 0, 21),
(39, 4, 'Koordinasi Saat Pembangunan', 'koordinasi.webp', NULL, NULL, NULL, 0, 22),
(40, 4, 'Target Waktu Pengerjaan', 'target-waktu.webp', NULL, NULL, NULL, 0, 23),
(41, 4, 'Standar Keselamatan Kerja', 'keselamatan.webp', NULL, NULL, NULL, 0, 24),
(42, 4, 'Laporan Progres Berkala', 'progres.webp', NULL, NULL, NULL, 0, 25),
(43, 4, 'Pembersihan Area Proyek', 'pembersihan.webp', NULL, NULL, NULL, 0, 26),
(44, 4, 'Kontrak Kerja Transparan', 'kontrak.webp', NULL, NULL, NULL, 0, 27),
(45, 4, 'Layanan Purna Pembangunan', 'layanan-purna.webp', NULL, NULL, NULL, 0, 28),
(46, 4, 'Pemeriksaan Sebelum Serah Terima', 'pemeriksaan.webp', NULL, NULL, NULL, 0, 29),
(47, 4, 'Garansi Pekerjaan', 'garansi.webp', NULL, NULL, NULL, 0, 30),
(48, 5, 'Tampilan Bangunan tidak sesuai ekspektasi', NULL, NULL, NULL, NULL, 0, 1),
(49, 5, 'Miskomunikasi dan kecerobohan dalam membangun', NULL, NULL, NULL, NULL, 0, 2),
(50, 5, 'Property tidak nyaman', NULL, NULL, NULL, NULL, 0, 3),
(51, 5, 'Kesalahan struktur yang membuat bangunan rawan roboh', NULL, NULL, NULL, NULL, 0, 4),
(52, 5, 'Pembengkakan biaya saat proses membangun', NULL, NULL, NULL, NULL, 0, 5),
(53, 5, 'Bangunan yang terkesan asal jadi', NULL, NULL, NULL, NULL, 0, 6),
(54, 5, 'Dibangun mahal, dijual tidak laku karena tidak menarik', NULL, NULL, NULL, NULL, 0, 7),
(55, 5, 'Pemborosan uang, waktu dan tenaga akibat bongkar tanpa henti', NULL, NULL, NULL, NULL, 0, 8),
(56, 5, 'Gampang ditipu karena tanpa gambar', NULL, NULL, NULL, NULL, 0, 9),
(57, 5, 'Property gelap, lembab, dan tidak sehat', NULL, NULL, NULL, NULL, 0, 10),
(58, 5, 'Tata ruang semrawut', NULL, NULL, NULL, NULL, 0, 11),
(59, 6, 'Mendapatkan Perencanaan Keamanan Struktur', NULL, NULL, NULL, NULL, 0, 1),
(60, 6, 'Tata Ruang Lega, Sirkulasi Udara Hybrid dan Cahaya Terang Alami', NULL, NULL, NULL, NULL, 0, 2),
(61, 6, 'Tampilan Mewah Tropis Khas Emporio Architect', NULL, NULL, NULL, NULL, 0, 3),
(62, 6, 'Quality Control Berlapis, 3-4 Tier Arsitek untuk 1 project', NULL, NULL, NULL, NULL, 0, 4),
(63, 6, 'Mengadopsi Kenyamanan ala Liburan di Villa', NULL, NULL, NULL, NULL, 0, 5),
(64, 6, 'Bantuan Koordinasi Gambar Saat Pembangunan', NULL, NULL, NULL, NULL, 0, 6),
(65, 6, 'Optimal untuk Lahan Kecil Ataupun Besar', NULL, NULL, NULL, NULL, 0, 7),
(66, 6, 'Garansi Desain 100% Bisa Dibangun', NULL, NULL, NULL, NULL, 0, 8),
(67, 6, 'Revisi Sampai Desain Memuaskan', NULL, NULL, NULL, NULL, 0, 9),
(68, 6, 'Mendapatkan 3D Suggest Interior, Video 3D, dan RAB', NULL, NULL, NULL, NULL, 0, 10),
(69, 7, 'Pulau Intan', 'pulauintan.webp', NULL, NULL, NULL, 0, 0),
(70, 7, 'KAI', 'kai.webp', NULL, NULL, NULL, 0, 0),
(71, 7, 'Yontaipur', 'yontaipur.webp', NULL, NULL, NULL, 0, 0),
(72, 7, 'Erlangga', 'erlangga.webp', NULL, NULL, NULL, 0, 0),
(73, 8, '1. Hubungi Kami / Datang Ke Kantor', 'Anda dapat menghubungi kami melalui Whatsapp, atau dapat datang langsung ke kantor kami', 'bi bi-whatsapp', NULL, NULL, 0, 0),
(74, 8, '2. Survey / Desain + RAB + Proposal', 'Setelah mendapatkan informasi kebutuhan bangunan anda, kami dapat langsung membuatkan desain 3D, Video Visualisasi Awal dan RAB', 'bi bi-file-text', NULL, NULL, 0, 1),
(75, 8, '3. Surat Perjanjian kerja (SPK)', 'Jika desain sudah disetujui, kemudian penandatanganan SPK oleh kedua pihak', 'bi bi-check-circle', NULL, NULL, 0, 2),
(76, 8, '4. Pelaksanaan Pekerjaan', 'Pekerjaan dapat langsung mulai dilaksanakan setelah pembayaran DP', 'bi bi-hammer', NULL, NULL, 0, 3),
(77, 7, 'Pemprov Jabar', 'pemprov_jabar.webp', NULL, NULL, NULL, 0, 0),
(78, 9, 'Telah Berpengalaman 11 Tahun di Indonesia', 'deskripsi', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800&q=80', NULL, NULL, 0, 0),
(79, 10, 'Telah Berpengalaman 11 Tahun dan Menyelesaikan 2767 Project di Indonesia', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800&q=80', NULL, NULL, NULL, 0, 0),
(80, 11, '1. Mengapa membangun rumah klasik butuh kontraktor khusus?', 'Rumah klasik punya detail proporsi yang ketat, seperti pilar besar, moulding atau profil dinding, balkon dekoratif, dan atap tinggi. Pengerjaan ornamen dan finishing membutuhkan ketelitian ekstra agar hasilnya rapi dan simetris.', NULL, NULL, NULL, 0, 0),
(81, 11, '2. Berapa estimasi biaya jasa bangun rumah klasik?', 'Biaya sangat bergantung pada luas bangunan, spesifikasi material, kerumitan ornamen, dan lokasi proyek. Sebagai gambaran kasar, estimasi jasa bangun rumah klasik umumnya berkisar di angka Rp10 juta – Rp13 juta per m² (belum termasuk desain interior terpisah jika dibutuhkan). Angka final baru keluar setelah Rencana Anggaran Biaya (RAB) dan gambar kerja disepakati.', NULL, NULL, NULL, 0, 1),
(82, 11, '3. Apakah kontraktor juga menyediakan jasa desain arsitek?', 'CV Mentari Cahaya Mandiri memiliki tim arsitek internal (design & build) yang telah berpengalaman dalam mendesain rumah klasik', NULL, NULL, NULL, 0, 2),
(83, 11, '4. Dokumen apa saja yang perlu disiapkan sebelum mulai?', 'Data lahan (ukuran/dimensi, kondisi tanah, dan akses lokasi). Kebutuhan ruang, jumlah lantai, dan gaya klasik yang diinginkan (misalnya klasik Eropa, Mediterania, atau klasik tropis).', NULL, NULL, NULL, 0, 3),
(84, 11, '5. Bagaimana cara berkonsultasi dengan CV Mentari Cahaya Mandiri?', 'Anda dapat mendatangi kantor kami ataupun menghubungi kami melalui Whatsapp.', NULL, NULL, NULL, 0, 4);

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `cover` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(160) DEFAULT NULL,
  `status` enum('draft','published') DEFAULT 'draft',
  `post_type` varchar(20) DEFAULT 'article',
  `published_at` datetime DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `category_id`, `title`, `slug`, `excerpt`, `content`, `cover`, `meta_title`, `meta_description`, `status`, `post_type`, `published_at`, `views`, `created_at`, `updated_at`) VALUES
(4, NULL, 'Pos Kedua', 'pos-kedua', 'Ini adalah pos kedua', 'Pos kedua merupakan pos yang dibuat kedua kalinya', '1796607536_4167700b78d19b8e7437.jpeg', 'Pos Kedua', 'Ini adalah pos kedua', 'published', 'article', '2026-12-07 01:38:56', 1, '2026-12-07 01:38:56', '2026-12-07 01:39:21'),
(5, 2, 'Cara membuka aplikasi yang benar', 'cara-membuka-aplikasi-yang-benar', 'kalo aplikasinya benar, maka mudah dibuka dong', '<h2>Pembukaan</h2><p>pernahkah kamu<span style=\"background-color: rgb(255, 255, 0);\"> mencoba membuka</span> sebuah aplikasi. ini lah yang akan terjadi saat aplikasi error:</p><h2>Aplikasi tidak pernah terbuka</h2><p>bagaimana aplikasi akan terbuka jika aplikasi error, makanya tidak pernah terbuka.</p><p>tampilannya kurang lebih akan seperti ini:</p><p class=\"ql-align-center\"><img src=\"data:image/jpeg;base64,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\"></p><blockquote>ini adalah contoh logo KAI</blockquote><h2>Penutup</h2><p>jika kamu sudah <strong>mencoba </strong>berbagai hal, maka harusnya semua itu sudah terjadi setelahnya. Jangan lupa <u>hubungi kami</u> melalui <s>media </s>sosial berikut:</p><ul><li>FB: Arvin Noer</li><li>IG : noerarvin</li></ul><p>Beberapa urutan dalam <em>membuat </em>ig:</p><ol><li>Mulai buka <a href=\"https://instagram.com\" target=\"_blank\">instagram.com</a></li><li>Buat akun</li></ol><pre class=\"ql-syntax\" spellcheck=\"false\">ini adalah tempat untuk menaruh kode\r\n</pre><p>dan <span style=\"color: rgb(255, 153, 0);\">sudahlah begit</span>u</p>', '1796609184_8bda9427ff0aab50d0f4.jpg', 'Cara membuka aplikasi yang benar', 'kalo aplikasinya benar, maka mudah dibuka dong', 'published', 'article', '2026-12-07 02:06:24', 4, '2026-12-07 02:06:24', '2026-12-07 08:26:04'),
(6, 2, 'Kontraktor Bandung', 'kontraktor-bandung', 'Mau bangun rumah ya harus cari kontraktor ya', '<p>Mau dong</p>', '1796694737_b26fe8b3c2b198c52da5.jpeg', 'Kontraktor Bandung', 'Mau bangun rumah ya harus cari kontraktor ya', 'published', 'landing', '2026-12-08 01:52:17', 1, '2026-12-08 01:52:17', '2026-12-08 01:52:19'),
(7, NULL, 'Pos Kedua (Copy)', 'pos-kedua-copy-1796716378', 'Ini adalah pos kedua', 'Pos kedua merupakan pos yang dibuat kedua kalinya', '1796607536_4167700b78d19b8e7437-copy-1796716378.jpeg', 'Pos Kedua', 'Ini adalah pos kedua', 'draft', 'article', '2026-12-07 01:38:56', 0, '2026-12-08 07:52:58', '2026-12-08 07:52:58'),
(8, 2, 'Tes Portofolio', 'tes-portofolio', 'tes portofolio ya guys', '<p>Ini adalah tes untuk portofolio</p>', '1796887072_09acb93ecf2ff2d9e552.jpg', 'Tes Portofolio', 'tes portofolio ya guys', 'published', 'portfolio', '2026-12-10 07:17:52', 0, '2026-12-10 07:17:52', '2026-12-10 07:17:52'),
(10, 2, 'Tes portofolio 3', 'tes-portofolio-3', 'aaa', '<p>tes 3</p>', NULL, 'Tes portofolio 3', 'aaa', 'published', 'portfolio', '2026-12-10 07:37:26', 0, '2026-12-10 07:37:26', '2026-12-10 07:37:26');

-- --------------------------------------------------------

--
-- Table structure for table `post_images`
--

CREATE TABLE `post_images` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `caption` text DEFAULT NULL,
  `sort` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post_images`
--

INSERT INTO `post_images` (`id`, `post_id`, `image`, `alt`, `caption`, `sort`) VALUES
(1, 9, 'uploads/portfolio/1796887906_918c9d1edf48c8d48f47.png', 'gambar 1', 'Gambar 1', 0),
(2, 9, 'uploads/portfolio/1796887906_88f0614b565b0348ad23.webp', 'Gambar 2', 'Gambar 2 ya ges', 1),
(3, 10, 'uploads/portfolio/1796888246_4b726af71ca3480fee92.webp', '1', '1', 0),
(4, 10, 'uploads/portfolio/1796888246_b76751574cfdbc4cc297.png', '2', '2', 1);

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` int(11) NOT NULL,
  `area` varchar(20) DEFAULT 'content',
  `title` varchar(255) DEFAULT NULL,
  `layout` varchar(20) DEFAULT 'grid-3',
  `ratio` varchar(10) DEFAULT '1x1',
  `max_items` int(11) DEFAULT 0,
  `show_label` tinyint(4) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(4) DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `area`, `title`, `layout`, `ratio`, `max_items`, `show_label`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'featured', '', 'single', '16x9', 1, 1, 1, 1, NULL, '2026-12-08 10:19:55'),
(2, 'content', '', 'grid-2', '16x9', 8, 1, 2, 1, NULL, '2026-12-07 12:04:15'),
(3, 'portfolio', '', 'grid-2', '16x9', 3, 1, 3, 1, NULL, '2026-12-07 12:04:25'),
(4, 'featured', '', 'grid-4', '1x1', 8, 1, 2, 1, '2026-12-07 11:25:02', '2026-12-08 10:19:55'),
(5, 'featured', '', 'grid-2', '16x9', 4, 1, 3, 1, '2026-12-09 02:14:21', '2026-12-09 02:14:21');

-- --------------------------------------------------------

--
-- Table structure for table `section_items`
--

CREATE TABLE `section_items` (
  `id` int(11) NOT NULL,
  `section_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `show_label` tinyint(4) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(4) DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `section_items`
--

INSERT INTO `section_items` (`id`, `section_id`, `name`, `image`, `link`, `show_label`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'VIRTUAL REALITY', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1200&q=80', '#', 1, 1, 1, NULL, '2026-12-07 11:24:17'),
(2, 2, 'Rumah Klasik', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800&q=80', '#', 1, 1, 1, NULL, NULL),
(3, 2, 'Rumah Modern', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800&q=80', '#', 1, 2, 1, NULL, NULL),
(4, 2, 'Villa Tropis', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800&q=80', '#', 1, 3, 1, NULL, NULL),
(5, 3, 'VIDEO 3D', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800&q=80', '#', 1, 1, 1, NULL, NULL),
(6, 3, 'DESAIN TERBARU', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800&q=80', '#', 1, 2, 1, NULL, NULL),
(8, 4, 'DESAIN POPULER', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1200&q=80', '#', 1, 99, 1, '2026-12-07 11:25:23', '2026-12-07 11:25:23'),
(9, 4, '', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1200&q=80', '#', 1, 99, 1, '2026-12-07 11:25:29', '2026-12-07 11:25:29'),
(10, 4, '', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1200&q=80', '#', 1, 99, 1, '2026-12-07 11:25:34', '2026-12-07 11:25:34'),
(11, 4, '', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1200&q=80', '#', 1, 99, 1, '2026-12-07 11:25:37', '2026-12-07 11:25:37'),
(12, 4, '', 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=1200&q=80', '#', 1, 99, 1, '2026-12-08 10:57:33', '2026-12-08 10:57:33'),
(13, 4, '', 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=1200&q=80', '#', 1, 99, 1, '2026-12-08 10:57:40', '2026-12-08 10:57:40'),
(14, 4, '', 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=1200&q=80', '#', 1, 99, 1, '2026-12-08 10:57:45', '2026-12-08 10:57:45');

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `key` varchar(50) NOT NULL,
  `value` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT 'admin',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@blog.com', '$2y$10$HIRhyHHYjX6pXJ8wPatBjeqDml9hh/k0XhZDs/BFVHJytbcyOa.DO', 'admin', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `papan`
--
ALTER TABLE `papan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `papan_items`
--
ALTER TABLE `papan_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_papan` (`id_papan`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `post_images`
--
ALTER TABLE `post_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `section_items`
--
ALTER TABLE `section_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `section_id` (`section_id`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `key` (`key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `papan`
--
ALTER TABLE `papan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `papan_items`
--
ALTER TABLE `papan_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `post_images`
--
ALTER TABLE `post_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `section_items`
--
ALTER TABLE `section_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `papan_items`
--
ALTER TABLE `papan_items`
  ADD CONSTRAINT `papan_items_ibfk_1` FOREIGN KEY (`id_papan`) REFERENCES `papan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `section_items`
--
ALTER TABLE `section_items`
  ADD CONSTRAINT `section_items_ibfk_1` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
