<?php
include __DIR__ . "/koneksi.php";
$result = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <style>
        table {
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 6px;
        }
    </style>
</head>

<body>
    <h2>Daftar Mahasiswa</h2>
    <?php
    if (isset($_GET["status"])) echo "<p>Data berhasil disimpan</p>"; ?>
    <table>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Angkatan</th>
            <th>Email</th>
            <th>Tanggal Lahir</th>
        </tr>
        <?php $no =1; while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $no++;?></td>
        <td><?php echo htmlspecialchars($row["nim"]);?></td>
        <td><?php echo htmlspecialchars($row["nama"]);?></td>
        <td><?php echo htmlspecialchars($row["jurusan"]);?></td>
        <td><?php echo $row["angkatan"];?></td>
        <td><?php echo htmlspecialchars($row["email"]);?></td>
        <td><?php echo htmlspecialchars($row["tanggal_lahir"]);?></td>
    </tr>
    <?php } ?>
    </table>
    <p><a href="form_tambah.php">Tambah data</a></p>
</body>

</html>