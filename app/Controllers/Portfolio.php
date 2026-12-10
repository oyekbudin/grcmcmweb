<?php

namespace App\Controllers;

use App\Models\PostModel;
use App\Models\PostImageModel;

class Portfolio extends BaseController
{
    public function detail($slug)
    {
        
        $data['navitems'] = $this->getPapan('nav')['items'];
        $postModel = new PostModel();

        $post = $postModel->where('slug', $slug)
            ->where('post_type', 'portfolio')
            ->first();

        if (! $post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $postImageModel = new PostImageModel();

        $images = $postImageModel
            ->where('post_id', $post['id'])
            ->orderBy('sort', 'ASC')
            ->findAll();

        return view('portfolio/detail', [
            'post'   => $post,
            'images' => $images,
            'navitems' => $data['navitems'],
        ]);
    }
}