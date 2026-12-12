<?php
// delete_seller.php : DELETE a seller by its id, then go back to sellers.php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: sellers.php");
    exit;
}

$id = (int)$_POST["id"];
$stmt = mysqli_prepare($conn, "DELETE FROM sellers WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
header("Location: sellers.php?msg=" . urlencode("Seller deleted."));
?>
