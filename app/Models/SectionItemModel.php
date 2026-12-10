<?php
namespace App\Models;
use CodeIgniter\Model;

class SectionItemModel extends Model
{
    protected $table = 'section_items';
    protected $allowedFields = ['section_id','name','image','link','show_label','sort_order','is_active'];
    protected $useTimestamps = true;
}