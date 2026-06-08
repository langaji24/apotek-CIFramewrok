<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Obat extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Obat_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['title'] = 'Data Obat';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $data['obats'] = $this->Obat_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('obat/index', $data);
        $this->load->view('templates/footer');
    }

    public function create()
    {
        $data['title'] = 'Tambah Obat';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();

        $this->form_validation->set_rules('nama', 'Nama Obat', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('obat/create', $data);
            $this->load->view('templates/footer');
        } else {
            $post = [
                'nama' => $this->input->post('nama', true),
                'harga' => $this->input->post('harga', true),
                'stok' => $this->input->post('stok', true),
                'satuan' => $this->input->post('satuan', true),
                'keterangan' => $this->input->post('keterangan', true),
            ];

            // handle upload
            if (!empty($_FILES['gambar']['name'])) {
                $upload_path = './assets/img/obat/';
                if (!is_dir($upload_path)) {
                    mkdir($upload_path, 0755, true);
                }
                $config['upload_path'] = $upload_path;
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size'] = 2048; // 2MB
                $config['encrypt_name'] = true;

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('gambar')) {
                    $upload_data = $this->upload->data();
                    $post['gambar'] = $upload_data['file_name'];
                } else {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Upload error: ' . $this->upload->display_errors('', '') . '</div>');
                    redirect('obat/create');
                }
            }

            $this->Obat_model->insert($post);
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Obat berhasil ditambahkan!</div>');
            redirect('obat');
        }
    }

    public function edit($id = null)
    {
        if ($id == null) redirect('obat');

        $data['title'] = 'Edit Obat';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $data['obat'] = $this->Obat_model->get($id);

        if (!$data['obat']) {
            $this->session->set_flashdata('message', '<div class="alert alert-warning" role="alert">Data obat tidak ditemukan.</div>');
            redirect('obat');
        }

        $this->form_validation->set_rules('nama', 'Nama Obat', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('obat/edit', $data);
            $this->load->view('templates/footer');
        } else {
            $post = [
                'nama' => $this->input->post('nama', true),
                'harga' => $this->input->post('harga', true),
                'stok' => $this->input->post('stok', true),
                'satuan' => $this->input->post('satuan', true),
                'keterangan' => $this->input->post('keterangan', true),
            ];

            // handle upload (replace existing file)
            if (!empty($_FILES['gambar']['name'])) {
                $upload_path = './assets/img/obat/';
                if (!is_dir($upload_path)) {
                    mkdir($upload_path, 0755, true);
                }
                $config['upload_path'] = $upload_path;
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size'] = 2048; // 2MB
                $config['encrypt_name'] = true;

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('gambar')) {
                    $upload_data = $this->upload->data();
                    // delete old file
                    if (!empty($data['obat']['gambar']) && file_exists(FCPATH . 'assets/img/obat/' . $data['obat']['gambar'])) {
                        @unlink(FCPATH . 'assets/img/obat/' . $data['obat']['gambar']);
                    }
                    $post['gambar'] = $upload_data['file_name'];
                } else {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Upload error: ' . $this->upload->display_errors('', '') . '</div>');
                    redirect('obat/edit/' . $id);
                }
            }

            $this->Obat_model->update($id, $post);
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Obat berhasil diperbarui!</div>');
            redirect('obat');
        }
    }

    public function delete($id = null)
    {
        if ($id == null) redirect('obat');

        $obat = $this->Obat_model->get($id);
        if ($obat && !empty($obat['gambar']) && file_exists(FCPATH . 'assets/img/obat/' . $obat['gambar'])) {
            @unlink(FCPATH . 'assets/img/obat/' . $obat['gambar']);
        }

        $this->Obat_model->delete($id);
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Obat berhasil dihapus!</div>');
        redirect('obat');
    }
}
