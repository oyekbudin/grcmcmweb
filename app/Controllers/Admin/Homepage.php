<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\SectionModel;
use App\Models\SectionItemModel;

class Homepage extends BaseController
{
    public function index()
    {
        $sectionModel = new SectionModel();
        $itemModel = new SectionItemModel();

        $all = $sectionModel->orderBy('sort_order', 'ASC')->findAll();

        $featured = [];
        $content = [];
        $portfolio = [];

        foreach ($all as $sec) {
            $sec['items'] = $itemModel->where('section_id', $sec['id'])
                ->orderBy('sort_order', 'ASC')
                ->findAll();
            if ($sec['area'] === 'featured')
                $featured[] = $sec;
            elseif ($sec['area'] === 'portfolio')
                $portfolio[] = $sec;
            else
                $content[] = $sec;
        }

        $papan = $this->getPapanAll()['papan'];

        //dd($papan);

        return view('admin/homepage/index', [
            'featured' => $featured,
            'content' => $content,
            'portfolio' => $portfolio,
            'papan' => $papan,
            'pagetitle' => 'Edit Homepage',
        ]);
    }

    public function storeSection()
    {
        $model = new SectionModel();

        // Cari sort_order terbesar di area yang dipilih, biar section baru selalu di bawah
        $max = $model->where('area', $this->request->getPost('area'))
            ->selectMax('sort_order')
            ->first();
        $nextOrder = ($max['sort_order'] ?? 0) + 1;

        $model->insert([
            'area' => $this->request->getPost('area'),
            'title' => $this->request->getPost('title'),
            'layout' => $this->request->getPost('layout'),
            'ratio' => $this->request->getPost('ratio'),
            'max_items' => $this->request->getPost('max_items') ?: 0,
            'show_label' => $this->request->getPost('show_label') ? 1 : 0,
            'sort_order' => $nextOrder,
            'is_active' => 1,
        ]);

        return redirect()->to('/admin/homepage')->with('success', 'Section baru berhasil ditambahkan!');
    }

    public function storeItem($sectionId)
    {
        $file = $this->request->getFile('image_file');
        $imageUrl = $this->request->getPost('image_url');

        // Kalau upload file, pakai file. Kalau tidak, pakai URL.
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $name = $file->getRandomName();
            $file->move('uploads', $name);
            $imageUrl = base_url('uploads/' . $name);
        }

        if (empty($imageUrl)) {
            return redirect()->to('/admin/homepage')->with('success', 'Gambar belum dipilih!');
        }

        (new SectionItemModel())->insert([
            'section_id' => $sectionId,
            'name' => $this->request->getPost('name'),
            'image' => $imageUrl,
            'link' => $this->request->getPost('link') ?: '#',
            'show_label' => 1,
            'sort_order' => 99,
            'is_active' => 1,
        ]);

        return redirect()->to('/admin/homepage')->with('success', 'Gambar berhasil ditambahkan!');
    }

    public function updateSection($id)
    {
        (new SectionModel())->update($id, [
            'title' => $this->request->getPost('title'),
            'layout' => $this->request->getPost('layout'),
            'ratio' => $this->request->getPost('ratio'),
            'max_items' => $this->request->getPost('max_items') ?: 0,
            'show_label' => $this->request->getPost('show_label') ? 1 : 0,
        ]);
        return redirect()->to('/admin/homepage')->with('success', 'Section berhasil diupdate!');
    }

    public function updateItem($id)
    {
        (new SectionItemModel())->update($id, [
            'name' => $this->request->getPost('name'),
            'image' => $this->request->getPost('image'),
            'link' => $this->request->getPost('link') ?: '#',
        ]);
        return redirect()->to('/admin/homepage')->with('success', 'Gambar berhasil diupdate!');
    }

    public function deleteItem($id)
    {
        (new SectionItemModel())->delete($id);
        return redirect()->to('/admin/homepage')->with('success', 'Gambar berhasil dihapus!');
    }

    public function moveUp($id)
    {
        $model = new SectionModel();
        $current = $model->find($id);
        // Cari section sebelumnya, TAPI hanya di area yang sama
        $prev = $model->where('area', $current['area'])
            ->where('sort_order <', $current['sort_order'])
            ->orderBy('sort_order', 'DESC')
            ->first();
        if ($prev) {
            $model->update($current['id'], ['sort_order' => $prev['sort_order']]);
            $model->update($prev['id'], ['sort_order' => $current['sort_order']]);
        }
        return redirect()->to('/admin/homepage');
    }

    public function moveDown($id)
    {
        $model = new SectionModel();
        $current = $model->find($id);
        $next = $model->where('area', $current['area'])
            ->where('sort_order >', $current['sort_order'])
            ->orderBy('sort_order', 'ASC')
            ->first();
        if ($next) {
            $model->update($current['id'], ['sort_order' => $next['sort_order']]);
            $model->update($next['id'], ['sort_order' => $current['sort_order']]);
        }
        return redirect()->to('/admin/homepage');
    }

    public function deleteSection($id)
    {
        (new SectionModel())->delete($id);
        // Items ikut terhapus otomatis karena FOREIGN KEY ON DELETE CASCADE
        return redirect()->to('/admin/homepage')->with('success', 'Section berhasil dihapus!');
    }
}