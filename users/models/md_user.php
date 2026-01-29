<?php
require_once BASE_PATH . '/config/database.php';

class UserModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll()
    {
        return $this->db->query("SELECT * FROM users ORDER BY id DESC");
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function store($data)
    {
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        $stmt = $this->db->prepare(
            "INSERT INTO users (username, password, role, nama_lengkap, email) 
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "sssss", 
            $data['username'],
            $hashedPassword,
            $data['role'],
            $data['nama_lengkap'],
            $data['email']
        );
        return $stmt->execute();
    }

    public function update($data)
    {
        if (!empty($data['password'])) {
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt = $this->db->prepare(
                "UPDATE users 
                 SET username=?, password=?, role=?, nama_lengkap=?, email=? 
                 WHERE id=?"
            );
            $stmt->bind_param(
                "sssssi", 
                $data['username'],
                $hashedPassword,
                $data['role'],
                $data['nama_lengkap'],
                $data['email'],
                $data['id']
            );
        } else {
            $stmt = $this->db->prepare(
                "UPDATE users 
                 SET username=?, role=?, nama_lengkap=?, email=? 
                 WHERE id=?"
            );
            $stmt->bind_param(
                "ssssi", 
                $data['username'],
                $data['role'],
                $data['nama_lengkap'],
                $data['email'],
                $data['id']
            );
        }
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
