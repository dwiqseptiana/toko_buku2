<?php
class Penulis
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getAll()
    {
        $sql = "SELECT * FROM penulis";
        return $this->db->query($sql);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM penulis WHERE id_penulis = $id";
        return $this->db->query($sql)->fetch_assoc();
    }

    public function create($nama)
    {
        $sql = "INSERT INTO penulis (nama) VALUES ('$nama')";
        return $this->db->query($sql);
    }

    public function update($id, $nama)
    {
        $sql = "UPDATE penulis SET nama='$nama' WHERE id_penulis=$id";
        return $this->db->query($sql);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM penulis WHERE id_penulis=$id";
        return $this->db->query($sql);
    }
}
