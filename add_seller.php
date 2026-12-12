<?php
// add_seller.php : INSERT a new seller, then go back to sellers.php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: sellers.php");
    exit;
}

$name = trim($_POST["name"]);
$city = trim($_POST["city"]);
$category = trim($_POST["category"]);
$rating = (int)$_POST["rating"];

// Server-side validation
if ($name == "" || $city == "" || $category == "" || $rating < 1 || $rating > 5) {
    header("Location: sellers.php?msg=" . urlencode("Please fill all fields correctly."));
    exit;
}

$stmt = mysqli_prepare($conn, "INSERT INTO sellers (name, city, category, rating) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssi", $name, $city, $category, $rating);
if (mysqli_stmt_execute($stmt)) {
    $msg = "Seller added successfully.";
} else {
    $msg = "Could not add the seller (the name may already exist).";
}
header("Location: sellers.php?msg=" . urlencode($msg));
?>
