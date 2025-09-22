<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pdf {
    private $fpdf;

    function __construct() {
        require_once APPPATH . '/third_party/laporan/pdf.php';
        $this->fpdf = new PDF();
    }

    // Anda dapat menambahkan metode lainnya di sini
    // untuk mengatur dan menghasilkan PDF
}