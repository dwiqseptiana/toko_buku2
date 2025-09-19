<?php
class Buku
{
    private $conn;
    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAll()
    {
        $sql = "SELECT b.id_buku, b.judul, p.nama as penulis, pn.nama as penerbit, b.harga
                FROM buku b
                JOIN penulis p ON b.id_penulis = p.id_penulis
                JOIN penerbit pn ON b.id_penerbit = pn.id_penerbit";
        return $this->conn->query($sql);
    }

    public function create($judul, $id_penulis, $id_penerbit, $harga)
    {
        $stmt = $this->conn->prepare("INSERT INTO buku (judul,id_penulis,id_penerbit,harga) VALUES (?,?,?,?)");
        $stmt->bind_param("siid", $judul, $id_penulis, $id_penerbit, $harga);
        return $stmt->execute();
    }

    public function findById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM buku WHERE id_buku=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id, $judul, $id_penulis, $id_penerbit, $harga)
    {
        $stmt = $this->conn->prepare("UPDATE buku SET judul=?, id_penulis=?, id_penerbit=?, harga=? WHERE id_buku=?");
        $stmt->bind_param("siidi", $judul, $id_penulis, $id_penerbit, $harga, $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM buku WHERE id_buku=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
