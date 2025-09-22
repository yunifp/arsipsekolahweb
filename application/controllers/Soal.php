<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Soal extends CI_Controller {

    private $data = array();

    function __construct(){
        parent::__construct();
        $this->load->model(['Mod_soal','Mod_helper']);

        if($this->session->userdata('level') != "Admin"){
            redirect(base_url('Login'));
        }
    }

    private function _load_views($view) {
        $this->load->view('tmp_site/index', $this->data);
        $this->load->view('tmp_site/nav');
        $this->load->view('tmp_site/sidebar');
        $this->load->view('soal/' . $view);
        $this->load->view('tmp_site/footer');
    }

    public function index()
    {
        $this->data['title'] = "E-Arsip";
        $this->data['soal'] = $this->Mod_soal->read();
        $this->data['pelajaran'] = $this->Mod_helper->pelajaran();
       

        $this->_load_views('read');
    }

    public function update($id)
    {
        $this->data['title'] = "E-Arsip";
        $this->data['detail'] = $this->Mod_soal->detail($id)->row_array();

        $this->_load_views('update');
    }

    public function add()
    {
        if(isset($_POST['submit'])){
            $this->data['mapel'] = $this->input->post('mapel');
            $this->data['kode_mapel'] = $this->input->post('kode_mapel');
            $this->data['kelas'] = $this->input->post('kelas');
            $this->data['kode'] = $this->input->post('kode');
            
            $this->data['semester'] = $this->input->post('semester');
            $this->data['kurikulum'] = $this->input->post('kurikulum');
            $this->data['tahun_ajaran'] = $this->input->post('tahun_ajaran');
            $this->data['guru'] = $this->input->post('guru');
            $this->data['jenis'] = $this->input->post('jenis');

            $config['upload_path'] = './media/soal/';
            $config['allowed_types'] = 'gif|jpg|png|pdf|doc|docx|xls|xlsx|rar|zip|tar';
            $config['max_size'] = 2000;
            $config['max_width'] = 1024;
            $config['max_height'] = 768;

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('berkas')) {
                $this->session->set_flashdata('error', 'Maaf, File Gagal Di Upload.');
                redirect('soal', 'refresh');
            } else {
                $this->data['berkas'] = $this->upload->data('file_name');
            }

            $this->Mod_soal->add($this->data);
            redirect('soal');
        }
    }

            
public function delete($id) {
    $soal = $this->Mod_soal->detail($id)->row_array();
    if (!empty($ijazah['berkas'])) {
        $file_path = './media/soal/' . $soal['berkas'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    $this->Mod_soal->delete($id, 'soal');
    $this->session->set_flashdata('success', 'Data berhasil dihapus.');
    redirect('soal');
}

    public function update_soal()
    {
        if(isset($_POST['submit'])){
            $this->data['id'] = $this->input->post('id');
            $this->data['mapel'] = $this->input->post('mapel');
            $this->data['kode_mapel'] = $this->input->post('kode_mapel');
            $this->data['kelas'] = $this->input->post('kelas');
            $this->data['kode'] = $this->input->post('kode');
           
            $this->data['semester'] = $this->input->post('semester');
            $this->data['kurikulum'] = $this->input->post('kurikulum');
            $this->data['tahun_ajaran'] = $this->input->post('tahun_ajaran');
            $this->data['guru'] = $this->input->post('guru');
            $this->data['jenis'] = $this->input->post('jenis');
            $this->data['berkas'] = $this->input->post('berkas');

            $this->Mod_soal->update($this->data);
            $this->session->set_flashdata('success', 'Data berhasil diupdate.');
            redirect('soal');
        }
    }
}