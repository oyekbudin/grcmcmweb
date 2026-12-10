<?php
namespace App\Models;
use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table = 'posts';
    protected $primaryKey = 'id';
    protected $allowedFields = ['category_id','title','slug','excerpt','content','cover','meta_title','meta_description','status','published_at','views','post_type'];
    protected $useTimestamps = true;

    public function getPublished()
    {
        return $this->where('status','published')
                    ->orderBy('published_at','DESC')
                    ->findAll();
    }

    public function getBySlug($slug)
    {
        return $this->where('slug', $slug)
                    ->where('status','published')
                    ->first();
    }
}