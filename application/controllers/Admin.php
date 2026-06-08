<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['title'] = 'Dashboard';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        // Stats for dashboard
        $data['members_count'] = (int) $this->db->where('role_id', 2)->from('user')->count_all_results();
        $data['transaksi_count'] = (int) $this->db->from('transaksi')->count_all_results();
        $data['obat_count'] = (int) $this->db->from('obat')->count_all_results();
        $row = $this->db->select_sum('stok')->get('obat')->row_array();
        $data['total_stok'] = isset($row['stok']) ? (int)$row['stok'] : 0;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/index', $data);
        $this->load->view('templates/footer');
    }

    // List all users
    public function daftar_user()
    {
        $data['title'] = 'Daftar User & Admin';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $data['users'] = $this->User_model->getAllUsers();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/daftar_user', $data);
        $this->load->view('templates/footer');
    }

    // Show add user form
    public function tambah_user()
    {
        $this->form_validation->set_rules('name', 'Nama', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email', [
            'is_unique' => 'Email sudah terdaftar!'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[3]');
        $this->form_validation->set_rules('role_id', 'Role', 'required');
        $this->form_validation->set_rules('is_active', 'Status', 'required');

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Tambah Admin';
            $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();

            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('admin/tambah_user', $data);
            $this->load->view('templates/footer');
        } else {
            $this->_simpan_user();
        }
    }

    // Save new user
    private function _simpan_user()
    {
        $image = 'default.jpg';
        if (!empty($_FILES['image']['name'])) {
            $config['upload_path'] = './assets/img/profile/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['max_size'] = 2048;
            $config['file_name'] = 'profile_' . time();

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('image')) {
                $image = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">' . $this->upload->display_errors('', '') . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                redirect('admin/tambah_user');
                return;
            }
        }

        $data = [
            'name' => htmlspecialchars($this->input->post('name', true)),
            'email' => htmlspecialchars($this->input->post('email', true)),
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'role_id' => $this->input->post('role_id'),
            'image' => $image,
            'is_active' => $this->input->post('is_active'),
            'date_created' => time()
        ];

        if ($this->User_model->createUser($data)) {
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">User berhasil ditambahkan!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            redirect('admin/daftar_user');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">Gagal menambahkan user!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            redirect('admin/tambah_user');
        }
    }

    // Show edit user form (ID optional: if omitted, edit currently logged-in user)
    public function edit_user($id = null)
    {
        // If no id provided, use currently logged-in user
        if ($id === null) {
            $currentEmail = $this->session->userdata('email');
            $current = $this->User_model->getUserByEmail($currentEmail);
            if (!$current) {
                // nothing to edit, redirect back
                redirect('admin/daftar_user');
            }
            $id = $current['id'];
        }

        $this->form_validation->set_rules('name', 'Nama', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|callback_check_email_unique[' . $id . ']');
        $this->form_validation->set_rules('role_id', 'Role', 'required');
        $this->form_validation->set_rules('is_active', 'Status', 'required');

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Edit User/Admin';
            $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
            $data['edit_user'] = $this->User_model->getUserById($id);

            if (!$data['edit_user']) {
                redirect('admin/daftar_user');
            }

            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('admin/edit_user', $data);
            $this->load->view('templates/footer');
        } else {
            $this->_update_user($id);
        }
    }

    // Update user
    private function _update_user($id)
    {
        $data = [
            'name' => htmlspecialchars($this->input->post('name', true)),
            'email' => htmlspecialchars($this->input->post('email', true)),
            'role_id' => $this->input->post('role_id'),
            'is_active' => $this->input->post('is_active')
        ];

        // Update password if provided
        $password = $this->input->post('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if (!empty($_FILES['image']['name'])) {
            $config['upload_path'] = './assets/img/profile/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['max_size'] = 2048;
            $config['file_name'] = 'profile_' . time();

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('image')) {
                $uploadedImage = $this->upload->data('file_name');
                $oldImage = $this->User_model->getUserById($id)['image'];
                if ($oldImage && $oldImage != 'default.jpg') {
                    $oldImagePath = './assets/img/profile/' . $oldImage;
                    if (file_exists($oldImagePath)) {
                        @unlink($oldImagePath);
                    }
                }
                $data['image'] = $uploadedImage;
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">' . $this->upload->display_errors('', '') . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                redirect('admin/edit_user/' . $id);
                return;
            }
        }

        if ($this->User_model->updateUser($id, $data)) {
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">User berhasil diperbarui!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            redirect('admin/daftar_user');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">Gagal memperbarui user!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            redirect('admin/edit_user/' . $id);
        }
    }

    public function check_email_unique($email, $id)
    {
        if ($this->User_model->isEmailExists($email, $id)) {
            $this->form_validation->set_message('check_email_unique', 'Email sudah terdaftar!');
            return false;
        }
        return true;
    }

    // Delete user
    public function hapus_user($id)
    {
        if ($this->User_model->deleteUser($id)) {
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">User berhasil dihapus!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">Gagal menghapus user!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
        }
        redirect('admin/daftar_user');
    }
}
