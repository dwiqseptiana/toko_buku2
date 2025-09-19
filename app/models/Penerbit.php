<?php
class Penerbit
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getAll()
    {
        $sql = "SELECT * FROM penerbit";
        return $this->db->query($sql);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM penerbit WHERE id_penerbit = $id";
        return $this->db->query($sql)->fetch_assoc();
    }

    public function create($nama, $alamat)
    {
        $sql = "INSERT INTO penerbit (nama, alamat) VALUES ('$nama', '$alamat')";
        return $this->db->query($sql);
    }

    public function update($id, $nama, $alamat)
    {
        $sql = "UPDATE penerbit SET nama='$nama', alamat='$alamat' WHERE id_penerbit=$id";
        return $this->db->query($sql);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM penerbit WHERE id_penerbit=$id";
        return $this->db->query($sql);
    }
}
