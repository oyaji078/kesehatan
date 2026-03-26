<?php
$host = 'localhost';
$user = 'root';
$password = '';

$conn = new mysqli($host, $user, $password);

if ($conn->connect_error) {
    die("Error: " . $conn->connect_error);
}

$sql = "
CREATE DATABASE IF NOT EXISTS kesehatan_db;
USE kesehatan_db;

CREATE TABLE IF NOT EXISTS user (
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pasien (
    id_pasien INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    umur INT NOT NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
    alamat TEXT NOT NULL,
    no_hp VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS dokter (
    id_dokter INT PRIMARY KEY AUTO_INCREMENT,
    nama_dokter VARCHAR(100) NOT NULL,
    spesialis VARCHAR(100) NOT NULL,
    no_hp VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS rekam_medis (
    id_rekam INT PRIMARY KEY AUTO_INCREMENT,
    id_pasien INT NOT NULL,
    id_dokter INT NOT NULL,
    diagnosa TEXT NOT NULL,
    resep TEXT,
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pasien) REFERENCES pasien(id_pasien) ON DELETE CASCADE,
    FOREIGN KEY (id_dokter) REFERENCES dokter(id_dokter) ON DELETE CASCADE
);

INSERT INTO user (username, password, nama_lengkap) VALUES 
('admin', 'admin123', 'Administrator')
ON DUPLICATE KEY UPDATE password='admin123';
";

foreach (explode(';', $sql) as $query) {
    $query = trim($query);
    if (!empty($query)) {
        if (!$conn->query($query)) {
            if (strpos($conn->error, 'Duplicate entry') !== false) {
                echo "Database sudah ada. ";
            } else {
                echo "Error: " . $conn->error;
            }
        }
    }
}

echo "✅ Setup berhasil! Database dan tabel telah dibuat.";
$conn->close();
?>
