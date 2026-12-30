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

        $folder = 'uploads/' . date('Y/m');

        // Nama file mengikuti nama asli, random hanya kalau bentrok
        $newName = $this->namaFileUnik($file, FCPATH . $folder);
        $file->move(FCPATH . $folder, $newName);

        return $this->response->setJSON([
            'url' => base_url($folder . '/' . $newName)
        ]);
    }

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

        // Kalau sudah ada yang persis sama, baru kasih random di belakang
        while (file_exists($folder . '/' . $namaBaru)) {
            $namaBaru = $nama . '-' . substr(bin2hex(random_bytes(3)), 0, 6) . '.' . $ext;
        }

        return $namaBaru;
    }
}