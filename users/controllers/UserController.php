<?php
require_once BASE_PATH . '/users/models/md_user.php';

class UserController
{
    private $model;

    public function __construct()
    {
        // Hanya admin yang bisa akses halaman ini
        auth_admin();
        $this->model = new UserModel();
    }

    public function index()
    {
        $users = $this->model->getAll();
        require BASE_PATH . '/users/views/vw_user.php';
    }

    public function store()
    {
        $this->model->store($_POST);
        header("Location: index.php?page=users");
        exit;
    }

    public function edit()
    {
        return $this->model->find($_GET['id']);
    }

    public function update()
    {
        $this->model->update($_POST);
        header("Location: index.php?page=users");
        exit;
    }

    public function destroy()
    {
        // Cek agar tidak menghapus diri sendiri
        if ($_GET['id'] == $_SESSION['user_id']) {
            die('Tidak dapat menghapus akun sendiri!');
        }
        
        $this->model->delete($_GET['id']);
        header("Location: index.php?page=users");
        exit;
    }
}
