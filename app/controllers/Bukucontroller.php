<?php
require_once "../app/models/Buku.php";
require_once "../app/models/Penulis.php";
require_once "../app/models/Penerbit.php";

class Bukucontroller
{
    private $model, $penulisModel, $penerbitModel;

    public function __construct()
    {
        $db = new Database();
        $this->model = new Buku($db->conn);
        $this->penulisModel = new Penulis($db->conn);
        $this->penerbitModel = new Penerbit($db->conn);
    }

    public function index()
    {
        $buku = $this->model->getAll();
        include "../app/views/buku/index.php";
    }

    public function create()
    {
        $penulis = $this->penulisModel->getAll();
        $penerbit = $this->penerbitModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST['judul'], $_POST['id_penulis'], $_POST['id_penerbit'], $_POST['harga']);
            header("Location: index.php?controller=buku&action=index");
            exit;
        }
        include "../app/views/buku/create.php";
    }

    public function edit()
    {
        $id = $_GET['id'];
        $penulis = $this->penulisModel->getAll();
        $penerbit = $this->penerbitModel->getAll();
        $buku = $this->model->findById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($id, $_POST['judul'], $_POST['id_penulis'], $_POST['id_penerbit'], $_POST['harga']);
            header("Location: index.php?controller=buku&action=index");
            exit;
        }
        include "../app/views/buku/edit.php";
    }

    public function delete()
    {
        $id = $_GET['id'];
        $this->model->delete($id);
        header("Location: index.php?controller=buku&action=index");
    }
}
