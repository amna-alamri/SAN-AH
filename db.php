<?php
// db.php : connects to MySQL. Every page does include "db.php";
$conn = mysqli_connect("localhost", "root", "", "sanah_db");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
