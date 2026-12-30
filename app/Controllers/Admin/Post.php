<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\PostImageModel;
use App\Models\PostModel;
use App\Models\CategoryModel;

class Post extends BaseController
{
    public function index()
    {
        $model = new PostModel();
        $data['posts'] = $model->orderBy('created_at', 'DESC')->findAll();
        return view('admin/posts/index', $data);
    }

    public function create()
    {
        $data['images'] = [];
        $data['categories'] = (new CategoryModel())->findAll();

        // Baca ?type=landing / ?type=article dari URL
        // Kalau tidak ada, default article
        $type = $this->request->getGet('type');
        $data['post_type'] = in_array($type, ['landing', 'article', 'portfolio']) ? $type : 'article';

        // Kirim sebagai $post biar form bisa baca $post['post_type']
        $data['post'] = ['post_type' => $data['post_type']];
        $data['pagetitle'] = 'Buat Post Baru';

        return view('admin/posts/form', $data);
    }

    public function store()
    {
        $model = new PostModel();
        $title = $this->request->getPost('title');
        $categoryId = $this->request->getPost('category_id');
        if (empty($categoryId)) {
            $categoryId = null; // Biar jadi NULL, bukan 0 atau ""
        }

        $postType = $this->request->getPost('post_type') ?? 'article';

        // 1. Buat slug otomatis
        $slug = url_title($title, '-', true);
        $base = $slug;
        $i = 1;
        while ($model->where('slug', $slug)->first()) {
            $slug = $base . '-' . $i++;
        }

        // 2. Upload Cover, nama file mengikuti nama asli
        $coverName = null;
        $cover = $this->request->getFile('cover');
        if ($cover && $cover->isValid() && !$cover->hasMoved()) {
            $coverName = $this->namaFileUnik($cover, 'uploads');
            $cover->move('uploads', $coverName);
        }

        $model->insert([
            'category_id' => $categoryId,
            'title' => $title,
            'slug' => $slug,
            'excerpt' => $this->request->getPost('excerpt'),
            'content' => $this->request->getPost('content'),
            'cover' => $coverName,
            'meta_title' => $this->request->getPost('meta_title') ?: $title,
            'meta_description' => $this->request->getPost('meta_description') ?: $this->request->getPost('excerpt'),
            'status' => $this->request->getPost('status'),
            'post_type' => $postType,
            'published_at' => date('Y-m-d H:i:s'),
        ]);

        // Ambil id post yang baru saja dibuat
        $postId = $model->getInsertID();

        // Cuma simpan gambar kalau post_type-nya portfolio
        if ($postType === 'portfolio') {
            $this->simpanGambar($postId);
        }

        return redirect()->to('/admin/posts')->with('success', 'Post berhasil dibuat!');
    }

    public function edit($id)
    {
        $model = new PostModel();
        $data['post'] = $model->find($id);
        $data['categories'] = (new CategoryModel())->findAll();
        $data['pagetitle'] = 'Edit Post';

        // Ambil gambar portofolio yang sudah diupload
        $data['post_type'] = $data['post']['post_type'] ?? 'article';
        $data['images'] = (new PostImageModel())
            ->where('post_id', $id)
            ->orderBy('sort', 'ASC')
            ->findAll();

        return view('admin/posts/form', $data);
    }

    public function update($id)
    {
        $model = new PostModel();
        $old = $model->find($id);
        $categoryId = $this->request->getPost('category_id');
        if (empty($categoryId)) {
            $categoryId = null;
        }

        $coverName = $old['cover'];
        $cover = $this->request->getFile('cover');
        if ($cover && $cover->isValid() && !$cover->hasMoved()) {
            // Hapus cover lama dulu, biar nama yang sama tidak kena random
            if ($old['cover'] && file_exists('uploads/' . $old['cover'])) {
                unlink('uploads/' . $old['cover']);
            }
            $coverName = $this->namaFileUnik($cover, 'uploads');
            $cover->move('uploads', $coverName);
        }

        $model->update($id, [
            'category_id' => $categoryId,
            'title' => $this->request->getPost('title'),
            'excerpt' => $this->request->getPost('excerpt'),
            'content' => $this->request->getPost('content'),
            'cover' => $coverName,
            'meta_title' => $this->request->getPost('meta_title'),
            'meta_description' => $this->request->getPost('meta_description'),
            'status' => $this->request->getPost('status'),
            'post_type' => $this->request->getPost('post_type') ?? 'article',
        ]);

        if (($this->request->getPost('post_type') ?? 'article') === 'portfolio') {
            $imageModel = new PostImageModel();

            // Update alt + caption gambar lama
            foreach ($this->request->getPost('existing_alt') ?? [] as $imageId => $alt) {
                $imageModel->update($imageId, [
                    'alt' => $alt,
                    'caption' => $this->request->getPost('existing_caption')[$imageId] ?? null,
                ]);
            }

            // Hapus gambar yang dicentang
            foreach ($this->request->getPost('delete_images') ?? [] as $imageId) {
                $row = $imageModel->find($imageId);
                if ($row && $row['post_id'] == $id) {
                    if (!empty($row['image']) && file_exists($row['image'])) {
                        unlink($row['image']);
                    }
                    $imageModel->delete($imageId);
                }
            }

            // Tambah gambar baru
            $this->simpanGambar($id);
        }

        return redirect()->to('/admin/posts')->with('success', 'Post berhasil diupdate!');
    }

    public function duplicate($id)
    {
        $model = new PostModel();
        $old = $model->find($id);
        if (!$old) {
            return redirect()->to('admin/posts')->with('error', 'Post tidak ditemukan');
        }

        unset($old['id'], $old['created_at'], $old['updated_at']);

        // Judul baru + slug baru biar tidak bentrok
        $old['title'] = $old['title'] . ' (Copy)';
        $old['slug'] = $old['slug'] . '-copy-' . time();
        $old['status'] = 'draft'; // Hasil duplicate jadi Draft, aman
        $old['views'] = 0;

        // Cover ikut di-copy file-nya biar tidak numpang file yang sama
        if (!empty($old['cover']) && file_exists('uploads/' . $old['cover'])) {
            $ext = pathinfo($old['cover'], PATHINFO_EXTENSION);
            $newCover = pathinfo($old['cover'], PATHINFO_FILENAME) . '-copy-' . time() . '.' . $ext;
            copy('uploads/' . $old['cover'], 'uploads/' . $newCover);
            $old['cover'] = $newCover;
        }

        $model->insert($old);
        return redirect()->to('admin/posts')->with('success', 'Post berhasil di-duplicate');
    }

    public function delete($id)
    {
        $model = new PostModel();
        $post = $model->find($id);
        if ($post) {
            if (!empty($post['cover']) && file_exists('uploads/' . $post['cover'])) {
                unlink('uploads/' . $post['cover']);
            }
            $model->delete($id);
        }
        return redirect()->to('admin/posts')->with('success', 'Post berhasil dihapus');
    }

    // Nama file mengikuti nama asli yang diupload.
    // Random hanya ditambah di belakang kalau nama persisnya sudah ada.
    private function namaFileUnik($file, $folder)
    {
        $namaAsli = pathinfo($file->getClientName(), PATHINFO_FILENAME);
        $ext = strtolower($file->getClientExtension() ?: $file->getExtension());

        // Rapikan: spasi dan simbol jadi -, huruf kecil semua
        $nama = url_title($namaAsli, '-', true);
        if ($nama === '') {
            $nama = 'gambar';
        }

        $namaBaru = $nama . '.' . $ext;

        while (file_exists($folder . '/' . $namaBaru)) {
            $namaBaru = $nama . '-' . substr(bin2hex(random_bytes(3)), 0, 6) . '.' . $ext;
        }

        return $namaBaru;
    }

    private function simpanGambar($postId)
    {
        $files = $this->request->getFiles();
        $alts = $this->request->getPost('alt') ?? [];
        $captions = $this->request->getPost('caption') ?? [];

        // Kalau tidak ada file yang diupload, berhenti
        if (empty($files['images'])) {
            return;
        }

        $postImageModel = new PostImageModel();

        // Lanjut dari urutan terakhir, jangan mulai 0 lagi pas edit
        $last = $postImageModel->where('post_id', $postId)
            ->orderBy('sort', 'DESC')
            ->first();
        $sort = $last ? (int) $last['sort'] + 1 : 0;

        foreach ($files['images'] as $i => $file) {
            // Skip kalau input file-nya kosong / tidak ada gambar
            if (!$file || !$file->isValid() || $file->hasMoved()) {
                continue;
            }

            // Nama file mengikuti nama asli, random hanya kalau bentrok
            $namaBaru = $this->namaFileUnik($file, 'uploads/portfolio');
            $file->move('uploads/portfolio', $namaBaru);

            $postImageModel->insert([
                'post_id' => $postId,
                'image' => 'uploads/portfolio/' . $namaBaru,
                'alt' => $alts[$i] ?? null,
                'caption' => $captions[$i] ?? null,
                'sort' => $sort,
            ]);

            $sort++;
        }
    }
}