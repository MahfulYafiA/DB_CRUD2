<?php
$con = new mysqli("localhost", "root", "", "crud/p12");
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
$q = "CREATE TABLE t_login(
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL,
    password VARCHAR(50) NOT NULL,
    email VARCHAR(50),
    tgl_registrasi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";

$hasil = $con->query($q);
if ($hasil === true) {
    echo "Tabel t_login berhasil dibuat";
} else {
    echo "Tabel t_login gagal dibuat: " . $con->error;
}
$con->close();
?>