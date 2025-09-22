<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Send extends CI_Controller {

    private $data = array();

    function __construct(){
        parent::__construct();
        $this->load->model(['Mod_surat','Mod_helper','Mod_master']);

        if($this->session->userdata('level') != "Admin"){
            redirect(base_url('Login'));
        }
    }

    private function _load_views($view) {
        $this->load->view('tmp_site/index', $this->data);
        $this->load->view('tmp_site/nav');
        $this->load->view('tmp_site/sidebar');
        $this->load->view('send/' . $view);
        $this->load->view('tmp_site/footer');
    }

    public function index()
    {
        $this->data['title'] = "E-Arsip";
        $this->data['send'] = $this->Mod_surat->read_send();
        $this->data['disposisi'] = $this->Mod_master->get_disposisi();

        $this->_load_views('read');
    }

    public function update($id)
    {
        $this->data['title'] = "E-Arsip";
        $this->data['views'] = $this->Mod_surat->views($id)->row_array();

        $this->_load_views('update');
    }

    public function detail($id)
    {
        $this->data['title'] = "E-Arsip";
        $this->data['views'] = $this->Mod_surat->views($id)->row_array();

        $this->_load_views('detail');
    }
    public function delete($id)
    {
        $this->Mod_surat->delete_send($id);
        $this->session->set_flashdata('success', 'Data berhasil dihapus.');
        redirect('Send');
    }

    public function add()
    {
        if(isset($_POST['submit'])){
            $this->data['namasurat'] = $this->input->post('namasurat');
            $this->data['tanggal'] = $this->input->post('tanggal');
            $this->data['nomor'] = $this->input->post('nomor');
            $this->data['pengirim'] = $this->input->post('pengirim');
            $this->data['tertuju'] = $this->input->post('tertuju');
            $this->data['alamat'] = $this->input->post('alamat');
            $this->data['perihal'] = $this->input->post('perihal');
            $this->data['disposisi'] = $this->input->post('disposisi');
            $this->data['isi_disposisi'] = $this->input->post('isi_disposisi');

            $config['upload_path'] = './media/suratkeluar/';
            $config['allowed_types'] = 'gif|jpg|png|pdf|doc|docx|xls|xlsx|rar|zip|tar';
            $config['max_size'] = 1000;
            $config['max_width'] = 255;
            $config['max_height'] = 768;

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('berkas')) {
                $this->session->set_flashdata('error', 'Maaf, File Gagal Di Upload.');
                redirect('Send', 'refresh');
            } else {
                $this->data['berkas'] = $this->upload->data('file_name');
            }

            $this->Mod_surat->add_send($this->data);
            redirect('Send');
        }
    }

    public function update_send()
    {
        if(isset($_POST['submit'])){
            $this->data['id'] = $this->input->post('id');
            $this->data['namasurat'] = $this->input->post('namasurat');
            $this->data['tanggal'] = $this->input->post('tanggal');
            $this->data['nomor'] = $this->input->post('nomor');
            $this->data['pengirim'] = $this->input->post('pengirim');
            $this->data['tertuju'] = $this->input->post('tertuju');
            $this->data['alamat'] = $this->input->post('alamat');
            $this->data['perihal'] = $this->input->post('perihal');
            $this->data['disposisi'] = $this->input->post('disposisi');
            $this->data['isi_disposisi'] = $this->input->post('isi_disposisi');

            $this->Mod_surat->update_send($this->data);
            $this->session->set_flashdata('success', 'Data berhasil diupdate.');
            redirect('Send');
        }
    }
}