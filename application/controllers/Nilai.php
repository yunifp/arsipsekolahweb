<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Nilai extends CI_Controller {

    private $data = array();

    function __construct(){
        parent::__construct();
        $this->load->model(['Mod_nilai','Mod_helper']);

        if($this->session->userdata('level') != "Admin"){
            redirect(base_url('Login'));
        }
    }

    private function _load_views($view) {
        $this->load->view('tmp_site/index', $this->data);
        $this->load->view('tmp_site/nav');
        $this->load->view('tmp_site/sidebar');
        $this->load->view('nilai/' . $view);
        $this->load->view('tmp_site/footer');
    }

    public function index()
    {
        $this->data['title'] = "E-Arsip";
        $this->data['nilai'] = $this->Mod_nilai->read();
       

        $this->_load_views('read');
    }

    public function update($id)
    {
        $this->data['title'] = "E-Arsip";
        $this->data['detail'] = $this->Mod_nilai->detail($id)->row_array();

        $this->_load_views('update');
    }

    public function add()
    {
        if(isset($_POST['submit'])){
            $this->data['kelas'] = $this->input->post('kelas');
            $this->data['kode'] = $this->input->post('kode');
            $this->data['semester'] = $this->input->post('semester');
            $this->data['tahun_ajaran'] = $this->input->post('tahun_ajaran');
            $this->data['guru'] = $this->input->post('guru');

            $config['upload_path'] = './media/nilai/';
            $config['allowed_types'] = 'gif|jpg|png|pdf|doc|docx|xls|xlsx|rar|zip|tar';
            $config['max_size'] = 2000;
            $config['max_width'] = 1024;
            $config['max_height'] = 768;

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('berkas')) {
                $this->session->set_flashdata('error', 'Maaf, File Gagal Di Upload.');
                redirect('Nilai', 'refresh');
            } else {
                $this->data['berkas'] = $this->upload->data('file_name');
            }

            $this->Mod_nilai->add($this->data);
            redirect('Nilai');
        }
    }

    public function update_nilai()
    {
        if(isset($_POST['submit'])){
            $this->data['id'] = $this->input->post('id');
            $this->data['kelas'] = $this->input->post('kelas');
            $this->data['kode'] = $this->input->post('kode');
            $this->data['semester'] = $this->input->post('semester');
            $this->data['tahun_ajaran'] = $this->input->post('tahun_ajaran');
            $this->data['guru'] = $this->input->post('guru');
            $this->data['berkas'] = $this->input->post('berkas');

            $this->Mod_nilai->update($this->data);
            $this->session->set_flashdata('success', 'Data berhasil diupdate.');
            redirect('Nilai');
        }
    }

    public function delete()
    {
        $id = $this->uri->segment(3);
        $this->Mod_nilai->delete($id, 'nilai');
        redirect('Nilai');
    }
}

/* End of file Nilai.php */
/* Location: ./application/controllers/Nilai.php */