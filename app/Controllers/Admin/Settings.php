<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\SiteSettingModel;

class Settings extends BaseController
{
    public function index()
    {
        $model = new SiteSettingModel();
        $rows = $model->findAll();

        // Ubah jadi array key => value, biar gampang dipakai di view
        $data = [];
        foreach ($rows as $r) {
            $data[$r['key']] = $r['value'];
        }

        // Kalau belum ada di DB, ambil dari Config\Site yang lama
        $site = config('Site');
        if (!isset($data['hero'])) {
            $data['hero'] = json_encode($site->hero, JSON_PRETTY_PRINT);
        }
        if (!isset($data['projectCount'])) {
            $data['projectCount'] = (string) $site->projectCount;
        }
        if (!isset($data['nav'])) {
            $data['nav'] = json_encode($site->nav, JSON_PRETTY_PRINT);
        }
        if (!isset($data['kantor'])) {
            $data['kantor'] = json_encode($site->kantor, JSON_PRETTY_PRINT);
        }

        return view('admin/settings/index', ['data' => $data]);
    }

    public function update()
    {
        $model = new SiteSettingModel();
        $keys = ['hero', 'projectCount', 'nav', 'kantor'];

        foreach ($keys as $key) {
            $value = $this->request->getPost($key);
            $ada = $model->where('key', $key)->first();
            if ($ada) {
                $model->update($ada['id'], ['value' => $value]);
            } else {
                $model->insert(['key' => $key, 'value' => $value]);
            }
        }

        return redirect()->to('admin/settings')->with('success', 'Tersimpan');
    }
}