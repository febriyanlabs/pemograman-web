<?php
include __DIR__ . "/koneksi.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: tampil.php");
    exit;
}
$id       = (int) $_POST["id"];
$nim      = trim($_POST["nim"]);
$nama     = trim($_POST["nama"]);
$jurusan  = trim($_POST["jurusan"]);
$angkatan = (int) $_POST["angkatan"];
$tanggal_lahir = trim($_POST["tanggal_lahir"]);

if ($id == 0 || $nim == "" || $nama == "" || $jurusan == "" || $angkatan == 0 || $tanggal_lahir == "") {
    die("Semua kolom wajib diisi. <a href='tampil.php'>Kembali</a>");
}
$sql = "UPDATE mahasiswa SET nim = ?, nama = ?, jurusan = ?, tanggal_lahir = ?, angkatan = ?
        WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ssssii", $nim, $nama, $jurusan, $tanggal_lahir, $angkatan, $id);
try {
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) == 0) {
        header("Location: tampil.php?status=tidak_berubah");
        exit;
    }

    header("Location: tampil.php?status=diubah");
    exit;
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        echo "NIM sudah dipakai mahasiswa lain.";
    } else {
        echo "Gagal mengubah data.";
    }
    echo " <a href='form_ubah.php?id=$id'>Kembali</a>";
}
