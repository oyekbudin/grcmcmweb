<?php
namespace App\Controllers;
use App\Models\SectionModel;
use App\Models\SectionItemModel;
use App\Models\CategoryModel;

class Home extends BaseController
{
    public function index()
    {
        //New ambil dari database        
        $data['navitems'] = $this->getPapan('nav')['items'];
        $data['counter'] = $this->getPapanFirst('counter');
        $data['categories'] = $this->getPapan('categories')['items'];
        $data['services'] = $this->getPapan('services')['items'];
        $data['kerugian'] = $this->getPapan('kerugian')['items'];
        $data['keuntungan'] = $this->getPapan('keuntungan')['items'];
        $data['klien'] = $this->getPapan('klien')['items'];
        $data['proses'] = $this->getPapan('proses')['items'];
        $data['alasan'] = $this->getPapan('alasan')['items'];
        $data['alasan_post'] = $this->getPapanFirst('alasan-post');
        $data['faq'] = $this->getPapan('faq')['items'];

        //dd($data['alasan_post']);
        // BLOGARTICLE - HANYA post_type = article, BUKAN landing
        $postModel = new \App\Models\PostModel();
        $categoryModel = new \App\Models\CategoryModel();

        $articles = $postModel->where('status', 'published')
            ->where('post_type', 'article')
            ->orderBy('created_at', 'DESC')
            ->findAll(6); // ambil 6 terbaru saja

        $blogarticle = [];
        foreach ($articles as $a) {
            $cat = !empty($a['category_id']) ? $categoryModel->find($a['category_id']) : null;

            // Cover bisa nama file saja, jadi tambah base_url('uploads/')
            $img = $a['cover'] ?? $a['featured_image'] ?? '';
            if (!empty($img) && !str_starts_with($img, 'http')) {
                $img = base_url('uploads/' . $img);
            }

            // Tags - kalau di tabel tidak ada kolom tags, pakai kategori saja
            $tags = [];
            if (!empty($a['tags'])) {
                $tags = is_array($a['tags']) ? $a['tags'] : explode(',', $a['tags']);
            }

            $blogarticle[] = [
                'canonical_url' => base_url('blog/' . $a['slug']),
                'featured_image' => $img ?: base_url('assets/images/default.jpg'),
                'category' => $cat['name'] ?? 'Artikel',
                'title' => $a['title'],
                'tags' => $tags,
                'published_at' => date('d M Y', strtotime($a['published_at'] ?? $a['created_at'])),
            ];
        }
        $data['blogarticle'] = $blogarticle;
        $data['kantor'] = config('Site')->kantor;
        $slug = config('Site')->homepagePostSlug ?? '';
        $postModel = new \App\Models\PostModel();

        if (!empty($slug)) {
            $data['datablogpost'] = $postModel->where('slug', $slug)
                ->where('status', 'published')
                ->first();
        }

        if (empty($data['datablogpost'])) {
            $data['datablogpost'] = $postModel->where('status', 'published')
                ->orderBy('created_at', 'DESC')
                ->first();
        }
        $sectionModel = new SectionModel();
        $itemModel = new SectionItemModel();

        $allSections = $sectionModel->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        $featured = [];
        $content = [];
        $portfolio = [];

        foreach ($allSections as $sec) {
            $items = $itemModel->where('section_id', $sec['id'])
                ->where('is_active', 1)
                ->orderBy('sort_order', 'ASC')
                ->findAll();
            if ($sec['max_items'] > 0) {
                $items = array_slice($items, 0, $sec['max_items']);
            }
            $sec['items'] = $items;

            if ($sec['area'] === 'featured')
                $featured[] = $sec;
            elseif ($sec['area'] === 'portfolio')
                $portfolio[] = $sec;
            else
                $content[] = $sec;
        }

        // JANGAN PAKAI $data = [...], PAKAI $data['...'] = ... BIAR TIDAK NIMPA
        $data['title'] = 'CV Mentari Cahaya Mandiri';
        $data['meta_description'] = 'Jasa Kontraktor Rumah, Villa, Ruko, Kosan, Masjid di Bandung';

        // Nama baru - yang dipakai di home/index.php yang sekarang
        $data['featured'] = $featured;
        $data['content'] = $content;
        $data['portfolio'] = $portfolio;

        // Alias nama lama - biar kalau ada view lama yang masih pakai ini tidak error
        $data['featuredSections'] = $featured;
        $data['sections'] = $content;
        $data['portfolioSections'] = $portfolio;

        return view('home/index', $data);
    }


}