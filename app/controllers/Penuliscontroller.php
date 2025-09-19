<?php
require_once __DIR__ . "/../models/Penulis.php";
require_once __DIR__ . "/../../config/database.php";

class Penuliscontroller
{
    private $model;

    public function __construct()
    {
        $db = Database::getConnection();
        $this->model = new Penulis($db);
    }

    public function index()
    {
        $data = $this->model->getAll();
        include __DIR__ . "/../views/penulis/index.php";
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST['nama']);
            header("Location: index.php?controller=penulis&action=index");
            exit;
        }
        include __DIR__ . "/../views/penulis/create.php";
    }

    public function edit()
    {
        $id = $_GET['id'];
        $penulis = $this->model->getById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($id, $_POST['nama']);
            header("Location: index.php?controller=penulis&action=index");
            exit;
        }
        include __DIR__ . "/../views/penulis/edit.php";
    }

    public function delete()
    {
        $id = $_GET['id'];
        $this->model->delete($id);
        header("Location: index.php?controller=penulis&action=index");
        exit;
    }
}
