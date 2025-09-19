<?php
require_once __DIR__ . "/../models/Penerbit.php";
require_once __DIR__ . "/../../config/database.php";

class Penerbitcontroller
{
    private $model;

    public function __construct()
    {
        $db = Database::getConnection();
        $this->model = new Penerbit($db);
    }

    public function index()
    {
        $data = $this->model->getAll();
        include __DIR__ . "/../views/penerbit/index.php";
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST['nama'], $_POST['alamat']);
            header("Location: index.php?controller=penerbit&action=index");
            exit;
        }
        include __DIR__ . "/../views/penerbit/create.php";
    }

    public function edit()
    {
        $id = $_GET['id'];
        $penerbit = $this->model->getById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($id, $_POST['nama'], $_POST['alamat']);
            header("Location: index.php?controller=penerbit&action=index");
            exit;
        }
        include __DIR__ . "/../views/penerbit/edit.php";
    }

    public function delete()
    {
        $id = $_GET['id'];
        $this->model->delete($id);
        header("Location: index.php?controller=penerbit&action=index");
        exit;
    }
}
