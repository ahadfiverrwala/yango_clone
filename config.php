<?php
// DB connection setup
$servername = "localhost";
$username = "uccum1oo9ko4y";
$password = "ahad@server";
$dbname = "db7m9kapu1gkx9";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
