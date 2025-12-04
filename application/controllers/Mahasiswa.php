<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
    }

    public function index()
    {
        $data['mahasiswa'] = $this->Mahasiswa_model->get_all();
        $this->load->view('mahasiswa_list', $data);
    }

    public function tambah()
    {
        $this->load->view('mahasiswa_form');
    }

    public function simpan()
    {
        $data = [
            'nama' => $this->input->post('nama'),
            'nim' => $this->input->post('nim'),
            'jurusan' => $this->input->post('jurusan'),
        ];

        $this->Mahasiswa_model->insert($data);
        redirect('mahasiswa');
    }
}
