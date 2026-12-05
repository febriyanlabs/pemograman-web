<?php
/*
nama = febriyan pramana putra
nim = 252520087
kelas = teknologi informasi B
*/
include __DIR__ . "/connection.php";

$query = "SELECT * FROM matakuliah ORDER BY semester ASC";
$result = mysqli_query($connection, $query);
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
        td {text-align: center;}
        td:nth-child(3), td:nth-child(7) {text-align: left;}
    </style>
</head>
<body>
    <h2>Daftar Mata Kuliah</h2>
        <table>
            <tr>
                <th>No</th>
                <th>Kode MK</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
                <th>Semester</th>
                <th>Jenis</th>
                <th>Dosen Pengampu</th>
            </tr>
            <?php 
            $no = 1;
            $daftarSKS = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $daftarSKS[] = (int) $row["sks"];
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" .  htmlspecialchars($row["kode_mk"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["nama_mk"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["sks"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["semester"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["jenis"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["dosen_pengampu"]) . "</td>";
                echo "</tr>";
            }
            $totalSKS = array_sum($daftarSKS);
            ?>
        </table>
        <p><strong>Total SKS : <?php echo $totalSKS; ?></strong></p>
</body>
</html>