<?php

namespace App\Controllers;

use App\Models\PostModel;

class Sitemap extends BaseController
{
    // Sitemap utama + gambar (yang ini yang di-submit ke Google)
    public function index()
    {
        $postModel = new PostModel();
        $posts = $postModel->whereIn('post_type', ['article', 'portfolio', 'landing'])
            ->orderBy('updated_at', 'DESC')
            ->findAll();

        $base = base_url();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">';

        // Halaman statis
        $statics = [
            '' => '1.0',
            'blog' => '0.8',
        ];

        foreach ($statics as $path => $priority) {
            $xml .= '<url>';
            $xml .= '<loc>' . $base . $path . '</loc>';
            $xml .= '<changefreq>daily</changefreq>';
            $xml .= '<priority>' . $priority . '</priority>';
            $xml .= '</url>';
        }

        // Semua post
        foreach ($posts as $post) {
            $url = $base . 'blog/' . $post['slug'];
            if ($post['post_type'] === 'portfolio') {
                $url = $base . 'portfolio/' . $post['slug'];
            }
            if ($post['post_type'] === 'landing') {
                $url = $base . 'landing/' . $post['slug'];
            }

            $xml .= '<url>';
            $xml .= '<loc>' . esc($url) . '</loc>';
            $xml .= '<lastmod>' . date('Y-m-d', strtotime($post['updated_at'] ?? $post['created_at'] ?? 'now')) . '</lastmod>';
            $xml .= '<changefreq>weekly</changefreq>';
            $xml .= '<priority>0.7</priority>';

            // Ambil semua <img> dari content Summernote
            $images = $this->extractImages($post['content'] ?? '');
            foreach ($images as $img) {
                $xml .= '<image:image>';
                $xml .= '<image:loc>' . esc($this->absoluteUrl($img['src'])) . '</image:loc>';
                if (!empty($img['alt'])) {
                    $xml .= '<image:title>' . esc($img['alt']) . '</image:title>';
                    $xml .= '<image:caption>' . esc($img['alt']) . '</image:caption>';
                }
                $xml .= '</image:image>';
            }

            $xml .= '</url>';
        }

        $xml .= '</urlset>';

        return $this->response
            ->setHeader('Content-Type', 'text/xml')
            ->setBody($xml);
    }

    // Sitemap khusus gambar saja (opsional, untuk dicek terpisah)
    public function images()
    {
        $postModel = new PostModel();
        $posts = $postModel->whereIn('post_type', ['article', 'portfolio', 'landing'])
            ->orderBy('updated_at', 'DESC')
            ->findAll();

        $base = base_url();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">';

        foreach ($posts as $post) {
            $url = $base . 'blog/' . $post['slug'];
            if ($post['post_type'] === 'portfolio') {
                $url = $base . 'portfolio/' . $post['slug'];
            }

            $images = $this->extractImages($post['content'] ?? '');
            if (empty($images)) {
                continue;
            }

            $xml .= '<url>';
            $xml .= '<loc>' . esc($url) . '</loc>';
            foreach ($images as $img) {
                $xml .= '<image:image>';
                $xml .= '<image:loc>' . esc($this->absoluteUrl($img['src'])) . '</image:loc>';
                if (!empty($img['alt'])) {
                    $xml .= '<image:title>' . esc($img['alt']) . '</image:title>';
                    $xml .= '<image:caption>' . esc($img['alt']) . '</image:caption>';
                }
                $xml .= '</image:image>';
            }
            $xml .= '</url>';
        }

        $xml .= '</urlset>';

        return $this->response
            ->setHeader('Content-Type', 'text/xml')
            ->setBody($xml);
    }

    // Ambil <img src + alt> dari HTML content
    private function extractImages($html)
    {
        $images = [];
        if (empty($html)) {
            return $images;
        }

        // Skip base64, jangan masukkan ke sitemap (Google tidak mau index base64)
        preg_match_all('/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $html, $matches, PREG_SET_ORDER);

        foreach ($matches as $m) {
            $src = $m[0] ? $m[1] : '';
            if (empty($src) || strpos($src, 'data:image') === 0) {
                continue;
            }

            $alt = '';
            if (preg_match('/alt=["\']([^"\']*)["\']/i', $m[0], $altMatch)) {
                $alt = trim($altMatch[1]);
            }

            // Kalau alt kosong, ambil dari nama file
            if (empty($alt)) {
                $fileName = basename(parse_url($src, PHP_URL_PATH) ?? '');
                $alt = str_replace(['-', '_'], ' ', pathinfo($fileName, PATHINFO_FILENAME));
                $alt = ucfirst($alt);
            }

            $images[] = ['src' => $src, 'alt' => $alt];
        }

        return $images;
    }

    // Ubah /uploads/... jadi https://domain.com/uploads/...
    private function absoluteUrl($src)
    {
        if (strpos($src, 'http') === 0) {
            return $src;
        }
        return base_url(ltrim($src, '/'));
    }
}