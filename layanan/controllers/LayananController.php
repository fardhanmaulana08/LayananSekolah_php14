<?php
require_once BASE_PATH . '/layanan/models/md_layanan.php';

class LayananController
{
    private $model;

    public function __construct()
    {
        auth_login();
        $this->model = new Md_layanan();
    }

    public function index()
    {
        $layanan = $this->model->getAll();
        require BASE_PATH . '/layanan/views/vw_layanan.php';
    }

    public function store()
    {
        $this->model->store($_POST);
        header("Location: index.php?page=layanan");
        exit;
    }

    public function edit()
    {
        return $this->model->find($_GET['id']);
    }

    public function update()
    {
        $this->model->update($_POST);
        header("Location: index.php?page=layanan");
        exit;
    }

    public function destroy()
    {
        // Hanya admin yang bisa menghapus
        auth_admin();
        $this->model->delete($_GET['id']);
        header("Location: index.php?page=layanan");
        exit;
    }
}
