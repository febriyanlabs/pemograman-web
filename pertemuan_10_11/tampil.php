<?php
include __DIR__ .  "/koneksi.php";
if (isset($_GET['cari']) && $_GET['cari'] != "") {
    $cari = "%" . $_GET['cari'] . "%";

    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT * FROM mahasiswa WHERE nama LIKE ? ORDER BY id DESC"
    );

    mysqli_stmt_bind_param($stmt, "s", $cari);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query(
        $koneksi,
        "SELECT * FROM mahasiswa ORDER BY id DESC"
    );
}
$pesan = [
    "sukses" => "Data berhasil disimpan.",
    "diubah" => "Data berhasil diubah.",
    "tidak_berubah" => "Tidak ada perubahan data."
];
?>
<!DOCTYPE html>
<html>

<head>
    <title>Data Mahasiswa</title>
    <style>
        table {
            border-collapse: collapse
        }

        th,
        td {
            border: 1px solid #333;
            padding: 6px
        }

        .btn-edit {
            background-color: #396bc2;
            padding: 2px;
            border-radius: 5px;
            color: white;
        }
    </style>
</head>

<body>
    <h2>Daftar Mahasiswa</h2>
    <form method="GET" action="tampil.php">
        <input type="text" name="cari"
            placeholder="Cari berdasarkan nama..."
            value="<?php echo isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>">
        <button type="submit">Cari</button>
        <a href="tampil.php">Reset</a>
    </form>

    <?php if (isset($_GET["status"]) && isset($pesan[$_GET["status"]]))
        echo "<p>" . $pesan[$_GET["status"]] . "</p>"; ?>
    <table>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Angkatan</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1;
        while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($row["nim"]); ?></td>
                <td><?php echo htmlspecialchars($row["nama"]); ?></td>
                <td><?php echo htmlspecialchars($row["jurusan"]); ?></td>
                <td><?php echo $row["angkatan"]; ?></td>
                <td>
                    <a class="btn-edit" href="form_ubah.php?id=<?php echo $row["id"]; ?>">
                        Edit
                    </a>
                </td>
            </tr>
        <?php } ?>
    </table>
    <p><a href="form_tambah.php">Tambah data</a></p>
</body>

</html>