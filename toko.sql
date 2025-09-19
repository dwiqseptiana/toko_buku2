CREATE DATABASE toko_buku2;
USE toko_buku2;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin','member') DEFAULT 'member'
);

CREATE TABLE penulis (
    id_penulis INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL
);

CREATE TABLE penerbit (
    id_penerbit INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL
);

CREATE TABLE buku (
    id_buku INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    id_penulis INT,
    id_penerbit INT,
    harga DECIMAL(10,2),
    FOREIGN KEY (id_penulis) REFERENCES penulis(id_penulis) ON DELETE CASCADE,
    FOREIGN KEY (id_penerbit) REFERENCES penerbit(id_penerbit) ON DELETE CASCADE
);
