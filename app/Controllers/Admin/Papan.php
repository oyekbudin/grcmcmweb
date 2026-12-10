<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PapanItemModel;
use App\Models\PapanModel;

class Papan extends BaseController
{
    protected $papanItemModel;
    protected $papanModel; 

    public function __construct()
    {
        $this->papanItemModel = new PapanItemModel();
        $this->papanModel     = new PapanModel();
    }

    

    public function update($slug)
    {
        $items = $this->request->getPost('items');
        //dd($items);

        if (is_array($items)) {
            foreach ($items as $id => $data) {
                // $data harus array, kalau masih string berarti name di View masih salah
                if (!is_array($data)) {
                    continue;
                }

                $update = [];

                // Hanya update yang dikirim form, sisanya jangan ditimpa
                foreach (['key1', 'key2', 'key3', 'key4', 'key5'] as $key) {
                    if (isset($data[$key])) {
                        $update[$key] = $data[$key];
                    }
                }

                if (isset($data['value'])) {
                    $update['value'] = (int) $data['value'];
                }

                if (!empty($update)) {
                    $this->papanItemModel->update($id, $update);
                }
            }
        }

        return redirect()->back()->with('success', 'Berhasil disimpan');
    }
    public function store($slug)
    {
        // 1. Cari papan-nya dari slug, biar dapat id_papan-nya
        $papan = $this->papanModel->where('slug', $slug)->first();

        if (!$papan) {
            return redirect()->back()->with('error', 'Papan tidak ditemukan');
        }

        // 2. Ambil input new[key1], new[key2], dst
        $new = $this->request->getPost('new');

        if (!is_array($new)) {
            return redirect()->back();
        }

        // 3. Sort = urutan terakhir + 1, biar item baru paling bawah
        $last = $this->papanItemModel
            ->where('id_papan', $papan['id'])
            ->selectMax('sort')
            ->first();

        $sort = (int) ($last['sort'] ?? 0) + 1;

        // 4. Simpan
        $this->papanItemModel->insert([
            'id_papan' => $papan['id'],
            'key1' => $new['key1'] ?? null,
            'key2' => $new['key2'] ?? null,
            'key3' => $new['key3'] ?? null,
            'key4' => $new['key4'] ?? null,
            'key5' => $new['key5'] ?? null,
            'value' => isset($new['value']) ? (int) $new['value'] : 0,
            'sort' => $sort,
        ]);

        return redirect()->back()->with('success', 'Item baru ditambahkan');
    }

    public function delete($slug, $id)
{
    $papanModel     = new PapanModel();
    $papanItemModel = new PapanItemModel();

    // Cari papan-nya dulu, biar tidak salah hapus papan lain
    $papan = $papanModel->where('slug', $slug)->first();

    if (! $papan) {
        return redirect()->back()->with('error', 'Papan tidak ditemukan');
    }

    // Hapus hanya kalau id itu memang milik papan ini
    $papanItemModel
        ->where('id', $id)
        ->where('id_papan', $papan['id'])
        ->delete();

    return redirect()->back()->with('success', 'Item dihapus');
}
}