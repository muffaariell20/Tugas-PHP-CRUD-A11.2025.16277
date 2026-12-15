<?php
date_default_timezone_set('Asia/Jakarta');

$servername = "localhost";
$username = "root";
$password = "";
$db = "webdailyjournal";

// create connection
$conn = new mysqli($servername, $username, $password, $db);

// check apakah ada error connection
if ($conn->connect_error) {
    die("Connection failed : " . $conn->connect_error);
}

// supaya karakter seperti 奶龙 tampil dengan benar
$conn->set_charset("utf8mb4");

// echo "Connected successfully<hr>"; // dinonaktifkan agar tidak muncul di atas halaman index & admin
?>
