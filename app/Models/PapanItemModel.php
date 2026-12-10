<?php

namespace App\Models;

use CodeIgniter\Model;

class PapanItemModel extends Model
{
    protected $table            = 'papan_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = ['id_papan', 'key1', 'key2', 'key3', 'key4', 'key5', 'value', 'sort'];
}