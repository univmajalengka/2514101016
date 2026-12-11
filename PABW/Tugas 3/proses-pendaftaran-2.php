
<?php

// Menghubungkan ke database
require_once "Koneksi.php";

// Memeriksa apakah formulir dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["daftar"])) {
    exit("Akses dilarang...");
}

// Mengambil data dari formulir
$nama = trim($_POST["nama"] ?? "");
$alamat = trim($_POST["alamat"] ?? "");
$jk = $_POST["jenis_kelamin"] ?? "";
$agama = $_POST["agama"] ?? "";
$sekolah = trim($_POST["sekolah_asal"] ?? "");

// Memeriksa apakah semua data sudah diisi
if (
    $nama === "" ||
    $alamat === "" ||
    $jk === "" ||
    $agama === "" ||
    $sekolah === ""
) {
    header("Location: Form-daftar.php?status=gagal");
    exit;
}

// Membuat query untuk menyimpan data
$sql = "INSERT INTO calon_siswa
        (nama, alamat, jenis_kelamin, agama, sekolah_asal)
        VALUES (?, ?, ?, ?, ?)";

// Menyiapkan query
$stmt = mysqli_prepare($db, $sql);

if (!$stmt) {
    die("Query gagal: " . mysqli_error($db));
}

// Menghubungkan data dengan query
mysqli_stmt_bind_param(
    $stmt,
    "sssss",
    $nama,
    $alamat,
    $jk,
    $agama,
    $sekolah
);

// Menjalankan query
if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);

    // Jika berhasil
    header("Location: Form-daftar.php?status=sukses");
    exit;

} else {

    mysqli_stmt_close($stmt);

    // Jika gagal
    header("Location: Form-daftar.php?status=gagal");
    exit;
}

?>