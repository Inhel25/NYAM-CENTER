<?php
// app/controllers/HomeController.php - Controller Halaman Utama / Dashboard

class HomeController extends Controller {
    public function index() {
        $data['judul'] = 'NyamCenter - Sentra Kuliner Pujasera Modern';
        
        return $this->view('home/index', $data, 'layouts/app');
    }
}
