<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Inbox extends CI_Controller {

    private $data = array();

    function __construct(){
        parent::__construct();
        $this->load->model(['Mod_surat','Mod_helper','Mod_master']);

        if($this->session->userdata('level') != "Admin"){
            redirect(base_url('Login'));
        }
    }

    public function index()
    {
        $this->data['title'] = "E-Arsip";
        $this->data['inbox'] = $this->Mod_surat->read_inbox();
        $this->data['disposisi'] = $this->Mod_master->get_disposisi();

        $this->load->view('tmp_site/index', $this->data);
        $this->load->view('tmp_site/nav');
        $this->load->view('tmp_site/sidebar');
        $this->load->view('inbox/read');
        $this->load->view('tmp_site/footer');
    }

    public function update($id)
    {
        $this->data['title'] = "E-Arsip";
        $this->data['view'] = $this->Mod_surat->view($id)->row_array();

        $this->load->view('tmp_site/index', $this->data);
        $this->load->view('tmp_site/nav');
        $this->load->view('tmp_site/sidebar');
        $this->load->view('inbox/update');
        $this->load->view('tmp_site/footer');
    }

    public function detail($id)
    {
        $this->data['title'] = "E-Arsip";
        $this->data['view'] = $this->Mod_surat->view($id)->row_array();

        $this->load->view('tmp_site/index', $this->data);
        $this->load->view('tmp_site/nav');
        $this->load->view('tmp_site/sidebar');
        $this->load->view('inbox/detail');
        $this->load->view('tmp_site/footer');
    }
    public function delete($id)
    {
        $this->Mod_surat->delete_inbox($id);
        $this->session->set_flashdata('success', 'Data berhasil dihapus.');
        redirect('Inbox');
    }

    public function add()
    {
        if(isset($_POST['submit'])){
            $this->data['nama_surat'] = $this->input->post('nama_surat');
            $this->data['tanggal'] = $this->input->post('tanggal');
            $this->data['nomor'] = $this->input->post('nomor');
            $this->data['pengirim'] = $this->input->post('pengirim');
            $this->data['perihal'] = $this->input->post('perihal');
            $this->data['disposisi'] = $this->input->post('disposisi');
            $this->data['isi_disposisi'] = $this->input->post('isi_disposisi');

            $config['upload_path'] = './media/suratmasuk/';
            $config['allowed_types'] = 'gif|jpg|png|pdf|doc|docx|xls|xlsx|rar|zip|tar';
            $config['max_size'] = 2000;
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('berkas')) {
                $this->session->set_flashdata('error', 'Maaf, File Gagal Di Upload.');
                redirect('inbox', 'refresh');
            } else {
                $this->data['berkas'] = $this->upload->data('file_name');
            }

            $this->Mod_surat->add_inbox($this->data);
            redirect('Inbox');
        }
    }

    public function update_inbox()
    {
        if(isset($_POST['submit'])){
            $this->data['id'] = $this->input->post('id');
            $this->data['nama_surat'] = $this->input->post('nama_surat');
            $this->data['tanggal'] = $this->input->post('tanggal');
            $this->data['nomor'] = $this->input->post('nomor');
            $this->data['pengirim'] = $this->input->post('pengirim');
            $this->data['perihal'] = $this->input->post('perihal');
            $this->data['disposisi'] = $this->input->post('disposisi');
            $this->data['isi_disposisi'] = $this->input->post('isi_disposisi');

            $this->Mod_surat->update_inbox($this->data);
            $this->session->set_flashdata('success', 'Data berhasil diupdate.');
            redirect('Inbox');
        }
    }

}