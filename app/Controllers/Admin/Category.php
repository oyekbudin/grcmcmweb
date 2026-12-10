<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\CategoryModel;

class Category extends BaseController
{
    public function index()
    {
        $data['categories'] = (new CategoryModel())->findAll();
        return view('admin/categories/index', $data);
    }

    public function create()
    {
        return view('admin/categories/form');
    }

    public function store()
    {
        $model = new CategoryModel();
        $name = $this->request->getPost('name');
        $slug = url_title($name, '-', true);

        // Cek duplikat slug
        $i = 1; $base = $slug;
        while($model->where('slug', $slug)->first()){
            $slug = $base . '-' . $i++;
        }

        $model->insert(['name' => $name, 'slug' => $slug]);
        return redirect()->to('/admin/categories')->with('success','Kategori berhasil dibuat!');
    }

    public function delete($id)
    {
        (new CategoryModel())->delete($id);
        return redirect()->to('/admin/categories')->with('success','Kategori dihapus!');
    }
}