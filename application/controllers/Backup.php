<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Backup extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url'); // Pastikan ini ada di sini
        // ... kode lain di constructor ...
    }

    public function index() // Atau method lain yang menampilkan view
    {
        var_dump($this->load);
exit();
        $this->load->view('backup/read');
    }
    

    // ... method lainnya ...
}