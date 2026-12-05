<?php
include __DIR__ . "/koneksi.php";
$query = "SELECT * FROM mahasiswa ORDER BY nim ASC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table {border-collapse: collapse; width: 80%;}
        th, td {border: 1px solid #333; padding: 6px;}
        th {background: #ddd;}
    </style>
</head>

<body>
    <h2>Daftar Mahasiswa</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Nim</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Angkatan</th>
        </tr>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($row["nim"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["nama"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["jurusan"]) . "</td>";
            echo "<td>" . $row["angkatan"] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
    <p>Total: <?php echo mysqli_num_rows($result); ?> mahasiswa</p>
</body>

</html>