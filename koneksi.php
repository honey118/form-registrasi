<?php

$host = "localhost";
$user = "root";
$pw = "";
$db = "db_form-regis";

$koneksi = mysqli_connect($host, $user, $pw, $db);

if (!$koneksi) {
  die("koneksi gagal:" . mysqli_connect_error());
}

?>