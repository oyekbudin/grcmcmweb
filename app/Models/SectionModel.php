<?php
namespace App\Models;
use CodeIgniter\Model;

class SectionModel extends Model
{
    protected $table = 'sections';
    protected $allowedFields = ['area','title','layout','ratio','max_items','show_label','sort_order','is_active'];
    protected $useTimestamps = true;

    public static function layoutOptions()
    {
        return [
            'single' => '1 Kolom - Full Width',
            'grid-2' => '2 Kolom',
            'grid-3' => '3 Kolom',
            'grid-4' => '4 Kolom',
        ];
    }

    public static function ratioOptions()
    {
        return [
            '16x9' => '16:9 - Landscape',
            '1x1'  => '1:1 - Kotak',
            '4x3'  => '4:3 - Agak Kotak',
        ];
    }

    public static function areaOptions()
    {
        return [
            'featured' => 'AREA 1 - Featured (Atas)',
            'content' => 'AREA 2 - Section Lain (Tengah)',
            'portfolio' => 'AREA 3 - Portofolio (Bawah)',
        ];
    }
}