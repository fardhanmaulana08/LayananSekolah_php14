<?php
require_once BASE_PATH . '/config/database.php';

class Md_layanan
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll()
    {
        return $this->db->query("SELECT * FROM layanan ORDER BY id DESC");
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM layanan WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function store($data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO layanan (nama_layanan, kategori, deskripsi, penanggung_jawab, kontak, status) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "ssssss", 
            $data['nama_layanan'], 
            $data['kategori'], 
            $data['deskripsi'],
            $data['penanggung_jawab'],
            $data['kontak'],
            $data['status']
        );
        return $stmt->execute();
    }

    public function update($data)
    {
        $stmt = $this->db->prepare(
            "UPDATE layanan 
             SET nama_layanan=?, kategori=?, deskripsi=?, penanggung_jawab=?, kontak=?, status=? 
             WHERE id=?"
        );
        $stmt->bind_param(
            "ssssssi", 
            $data['nama_layanan'], 
            $data['kategori'], 
            $data['deskripsi'],
            $data['penanggung_jawab'],
            $data['kontak'],
            $data['status'],
            $data['id']
        );
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM layanan WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
