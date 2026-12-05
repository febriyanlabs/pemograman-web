<?php
/*
nama = febriyan pramana putra
nim = 252520087
kelas = teknologi informasi B
*/

$host = "localhost";
$user = "root";
$pass = "";
$db = "db_praktikum";

$connection = mysqli_connect($host, $user, $pass,$db);

if (!$connection) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>