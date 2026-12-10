<?php
namespace App\Controllers;
use Config\Database;

class TestDb extends BaseController
{
    public function index()
    {
        try {
            $db = Database::connect();
            $db->query("SELECT 1");
            echo "KONEKSI BERHASIL! Database: " . $db->getDatabase();
        } catch (\Throwable $e) {
            echo "GAGAL: " . $e->getMessage();
        }
    }
}