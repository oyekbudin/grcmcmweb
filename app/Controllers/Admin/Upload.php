<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Upload extends BaseController
{
    public function image()
    {
        $file = $this->request->getFile('file');

        if (!$file || !$file->isValid()) {
            return $this->response->setJSON(['error' => 'File tidak valid']);
        }

        // Validasi: cuma gambar, max 2MB
        if (!in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp', 'image/gif'])) {
            return $this->response->setJSON(['error' => 'Hanya JPG, PNG, WEBP, GIF']);
        }

        $newName = $file->getRandomName();
        $folder = 'uploads/' . date('Y/m');
        $file->move(FCPATH . $folder, $newName);

        return $this->response->setJSON([
            'url' => base_url($folder . '/' . $newName)
        ]);
    }
}