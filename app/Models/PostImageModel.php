<?php

namespace App\Models;

use CodeIgniter\Model;

class PostImageModel extends Model
{
    protected $table         = 'post_images';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['post_id', 'image', 'alt', 'caption', 'sort'];
}