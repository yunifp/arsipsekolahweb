<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Ijazah extends CI_Controller {

    private $data = array();

    function __construct() {
        parent::__construct();
        $this->load->model(['Mod_helper', 'Mod_ijazah']);

        // Cek level user
        if ($this->session->userdata('level') != "Admin") {
            redirect(base_url('Login'));
        }
    }

    
    private function _load_views($view) {
        $this->load->view('tmp_site/index', $this->data);
        $this->load->view('tmp_site/nav');
        $this->load->view('tmp_site/sidebar');
        $this->load->view('ijazah/' . $view);
        $this->load->view('tmp_site/footer');
        
    }

    public function index() {
        $this->data['title'] = "E-Arsip";
        $this->data['ijazah'] = $this->Mod_ijazah->read();
        $this->_load_views('read');
    }

    public function update($id) {
        $this->data['title'] = "E-Arsip";
        $this->data['detail'] = $this->Mod_ijazah->detail($id)->row_array();
        $this->_load_views('update');
    }

    public function detail($id)
{
    $this->load->model('Mod_ijazah'); // pastikan model dimuat
    $data['detail'] = $this->Mod_ijazah->get_by_id($id); // panggil method get_by_id di model

    if (!$data['detail']) {
        show_404(); // jika tidak ada datanya
    }

    $this->load->view('template/header');
    $this->load->view('ijazah/detail', $data); // tampilkan ke view detail
    $this->load->view('template/footer');
}



    public function add() {
        if ($this->input->post('submit')) {
            // Validasi input
            $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
            $this->form_validation->set_rules('tempat_lahir', 'Tempat Lahir', 'required');
            $this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'required');
            $this->form_validation->set_rules('no_un', 'Nomor UN', 'required');
            $this->form_validation->set_rules('no_ijazah', 'Nomor Ijazah', 'required');
            $this->form_validation->set_rules('tahun_lulus', 'Tahun Lulus', 'required');

            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('error', validation_errors());
                redirect('Ijazah', 'refresh');
            }

            // Mengambil data dari input
            $this->data['nama_lengkap'] = $this->input->post('nama_lengkap');
            $this->data['tempat_lahir'] = $this->input->post('tempat_lahir');
            $this->data['tgl_lahir'] = $this->input->post('tgl_lahir');
            $this->data['no_un'] = $this->input->post('no_un');
            $this->data['no_ijazah'] = $this->input->post('no_ijazah');
            $this->data['tahun_lulus'] = $this->input->post('tahun_lulus');

            // Konfigurasi upload
            $config['upload_path'] = './media/ijazah/';
            $config['allowed_types'] = 'gif|jpg|png|pdf|doc|docx|xls|xlsx|rar|zip|tar';
            $config['max_size'] = 2000;

            $this->load->library('upload', $config);

            // Upload berkas Ijazah
            if (!$this->upload->do_upload('berkas')) {
                $this->session->set_flashdata('error', 'Maaf, File Ijazah Gagal Di Upload: ' . $this->upload->display_errors());
                redirect('Ijazah', 'refresh');
            } else {
                $this->data['berkas'] = $this->upload->data('file_name'); // Perbaiki penamaan variabel di sini
            }

                        // Menyimpan data ke database
                        $this->Mod_ijazah->add($this->data);
                        $this->session->set_flashdata('success', 'Data berhasil ditambahkan.');
                        redirect('Ijazah');
                    }
                }
            
                public function update_ijazah() {
                    if ($this->input->post('submit')) {
                        $this->data['id'] = $this->input->post('id');
                        $this->data['nama_lengkap'] = $this->input->post('nama_lengkap');
                        $this->data['tempat_lahir'] = $this->input->post('tempat_lahir');
                        $this->data['tgl_lahir'] = $this->input->post('tgl_lahir');
                        $this->data['no_un'] = $this->input->post('no_un');
                        $this->data['no_ijazah'] = $this->input->post('no_ijazah');
                        $this->data['tahun_lulus'] = $this->input->post('tahun_lulus');
            
                        if (!empty($_FILES['berkas']['name'])) {
                            $config['upload_path'] = './media/ijazah/';
                            $config['allowed_types'] = 'gif|jpg|png|pdf|doc|docx|xls|xlsx|rar|zip|tar';
                            $config['max_size'] = 2000;
            
                            $this->load->library('upload', $config);
            
                            if (!$this->upload->do_upload('berkas')) {
                                $this->session->set_flashdata('error', 'Maaf, File Ijazah Gagal Di Upload: ' . $this->upload->display_errors());
                                redirect('Ijazah', 'refresh');
                            } else {
                                $old_ijazah = $this->Mod_ijazah->detail($this->data['id'])->row();
                                if (!empty($old_ijazah->berkas) && file_exists('./media/ijazah/' . $old_ijazah->berkas)) {
                                    unlink('./media/ijazah/' . $old_ijazah->berkas);
                                }
                                $this->data['berkas'] = $this->upload->data('file_name');
                            }
                        }
            
                        $this->Mod_ijazah->update($this->data);
                        $this->session->set_flashdata('success', 'Data berhasil diupdate.');
                        redirect('Ijazah');
                    }
                }
            
                public function delete($id) {
                    $ijazah = $this->Mod_ijazah->detail($id)->row_array();
                    if (!empty($ijazah['berkas'])) {
                        $file_path = './media/ijazah/' . $ijazah['berkas'];
                        if (file_exists($file_path)) {
                            unlink($file_path);
                        }
                    }
                    $this->Mod_ijazah->delete($id, 'ijazah');
                    $this->session->set_flashdata('success', 'Data berhasil dihapus.');
                    redirect('Ijazah');
                }
                
                public function upload_lama()
{
    $this->load->library('form_validation');
    $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->session->set_flashdata('error', validation_errors());
        redirect('Ijazah', 'refresh');
    }

    $data['nama_lengkap'] = $this->input->post('nama_lengkap');

    // Konfigurasi upload
    $config['upload_path']   = './media/ijazah/';
    $config['allowed_types'] = 'pdf|doc|docx';
    $config['max_size']      = 2048;

    if (!is_dir($config['upload_path'])) {
        mkdir($config['upload_path'], 0777, true);
    }

    $this->load->library('upload', $config);

    if (!$this->upload->do_upload('berkas')) {
        $this->session->set_flashdata('error', 'File gagal diupload: ' . $this->upload->display_errors());
        redirect('Ijazah', 'refresh');
    } else {
        $upload_data = $this->upload->data();
        $data['berkas'] = $upload_data['file_name'];
    }

    // Simpan ke database
    $this->Mod_ijazah->add($data);
    $this->session->set_flashdata('success', 'Ijazah lama berhasil diupload.');
    redirect('Ijazah');
}


}