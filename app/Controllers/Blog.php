<?php
namespace App\Controllers;
use App\Models\PostModel;
use App\Models\CategoryModel;

class Blog extends BaseController
{
    public function index()
    {
        $data['navitems'] = $this->getPapan('nav')['items'];

        //$data['datanav'] = config('Site')->nav;
        $postModel = new PostModel();
        $data = [
            'title' => 'Blog - CMS CodeIgniter 4',
            'meta_description' => 'Kumpulan artikel terbaru.',
            'posts' => $postModel->where('status', 'published')
                ->orderBy('published_at', 'DESC')
                ->paginate(6),
            'pager' => $postModel->pager, // INI YANG KURANG
            'categories' => (new CategoryModel())->findAll(),
        ];
        return view('blog/index', $data);
    }

    public function detail($slug)
    {
        $data['navitems'] = $this->getPapan('nav')['items'];
        $postModel = new \App\Models\PostModel();
        $post = $postModel->where('slug', $slug)
            ->where('status', 'published')
            ->first();

        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // KALAU LANDING -> PAKAI TEMPLATE HOMEPAGE
        if (($post['post_type'] ?? 'article') === 'landing') {
            return $this->landingTemplate($post);
        }

        // KALAU ARTICLE -> PAKAI TEMPLATE BLOG BIASA
        $data['post'] = $post;
        $data['datablogpost'] = $post;
        $data['title'] = $post['meta_title'] ?? $post['title'];
        $data['meta_description'] = $post['meta_description'] ?? $post['excerpt'];
        $data['canonical'] = base_url('post/' . $post['slug']);

        return view('blog/detail', $data);
    }

    private function landingTemplate($post)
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
        // Data yang sama seperti Home.php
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
        $data['datablogpost'] = $post;
        $data['title'] = $post['meta_title'] ?? $post['title'];
        $data['meta_description'] = $post['meta_description'] ?? $post['excerpt'];
        $data['canonical'] = base_url('post/' . $post['slug']);

        // Section 1, 2, 3 - sama seperti Home
        $sectionModel = new \App\Models\SectionModel();
        $itemModel = new \App\Models\SectionItemModel();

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

        $data['featured'] = $featured;
        $data['content'] = $content;
        $data['portfolio'] = $portfolio;
        $data['featuredSections'] = $featured;
        $data['sections'] = $content;
        $data['portfolioSections'] = $portfolio;

        // Pakai template homepage, tapi datanya dari post ini
        return view('home/index', $data);
    }

    public function category($slug)
    {
        $cat = (new CategoryModel())->where('slug', $slug)->first();
        if (!$cat)
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $postModel = new PostModel();
        $data = [
            'title' => $cat['name'],
            'meta_description' => 'Artikel kategori ' . $cat['name'],
            'featured' => null, // <-- TAMBAHKAN INI, biar view tidak error
            'posts' => $postModel->where('category_id', $cat['id'])
                ->where('status', 'published')
                ->orderBy('published_at', 'DESC')
                ->paginate(6),
            'pager' => $postModel->pager,
            'categories' => (new CategoryModel())->findAll(),
        ];
        return view('blog/index', $data);
    }
}