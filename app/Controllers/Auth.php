<?php
namespace App\Controllers;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        // Ambil 1 gambar random dari post tipe Landing
        $postModel = new \App\Models\PostModel();
        $randomLanding = $postModel->where('status', 'published')
            ->where('post_type', 'landing')
            ->orderBy('RAND()')
            ->first();

        $rawImage = $randomLanding['cover'] ?? $randomLanding['featured_image'] ?? '';

        if (empty($rawImage)) {
            $data['loginBg'] = 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=1920&q=80';
        } elseif (str_starts_with($rawImage, 'http')) {
            $data['loginBg'] = $rawImage;
        } else {
            $data['loginBg'] = base_url('uploads/' . $rawImage);
        }

        $data['navitems'] = $this->getPapan('nav')['items'];

        return view('auth/login', $data);
    }

    public function doLogin()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $model = new UserModel();
        $user = $model->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Email atau password salah!');
        }

        // Simpan session
        session()->set([
            'isLoggedIn' => true,
            'user_id' => $user['id'],
            'user_name' => $user['name'],
            'user_email' => $user['email'],
        ]);

        return redirect()->to('/admin/posts');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}