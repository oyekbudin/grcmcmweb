<?php

namespace App\Models;

use CodeIgniter\Model;

class PapanModel extends Model
{
    protected $table            = 'papan';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = ['name', 'type', 'slug'];
}