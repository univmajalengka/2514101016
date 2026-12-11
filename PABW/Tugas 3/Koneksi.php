
<?php

// Pengaturan database
$server = "localhost";
$user = "root";
$password = "";
$nama_database = "pendaftaran_siswa";

// Menghubungkan PHP dengan MySQL
$db = mysqli_connect(
    $server,
    $user,
    $password,
    $nama_database
);

// Memeriksa koneksi
if (!$db) {
    die(
        "Gagal terhubung dengan database: "
        . mysqli_connect_error()
    );
}

?>
