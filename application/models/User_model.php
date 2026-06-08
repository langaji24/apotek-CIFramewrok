<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
    private $table = 'user';

    public function getAllUsers()
    {
        return $this->db->get($this->table)->result_array();
    }

    public function getUserById($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row_array();
    }

    public function getUserByEmail($email)
    {
        return $this->db->get_where($this->table, ['email' => $email])->row_array();
    }

    public function createUser($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function updateUser($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function deleteUser($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    public function isEmailExists($email, $id = null)
    {
        if ($id !== null) {
            $this->db->where('id !=', $id);
        }
        return $this->db->get_where($this->table, ['email' => $email])->num_rows() > 0;
    }
}
