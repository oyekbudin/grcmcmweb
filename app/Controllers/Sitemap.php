<?php
namespace App\Controllers;
use App\Models\PostModel;
use App\Models\CategoryModel;

class Sitemap extends BaseController
{
    public function index()
    {
        $posts = (new PostModel())->where('status','published')->findAll();
        $categories = (new CategoryModel())->findAll();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        $xml .= '<url><loc>' . base_url() . '</loc><changefreq>daily</changefreq><priority>1.0</priority></url>';

        foreach($categories as $cat){
            $xml .= '<url><loc>' . base_url('kategori/'.$cat['slug']) . '</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>';
        }

        foreach($posts as $p){
            $date = date('Y-m-d', strtotime($p['updated_at'] ?? $p['created_at']));
            $xml .= '<url><loc>' . base_url('blog/'.$p['slug']) . '</loc><lastmod>' . $date . '</lastmod><changefreq>weekly</changefreq><priority>0.9</priority></url>';
        }

        $xml .= '</urlset>';

        return $this->response->setHeader('Content-Type', 'application/xml')
                              ->setBody($xml);
    }
}