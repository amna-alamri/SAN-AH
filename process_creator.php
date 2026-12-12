<?php
// process_creator.php : receives the "Become a Seller" form (creators page), saves it and shows it
include "db.php";
include "layout.php";
pageTop("Application received");

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    showError("Please use the seller application form.");
    pageBottom();
    exit;
}

$name = post("seller_name");
$email = post("seller_email");
$business = post("business_name");
$type = post("product_type");
$story = post("seller_story");

if (strlen($name) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL) || $business == "" || $type == "" || strlen($story) < 10) {
    showError("Some fields are missing or wrong. Please check the form.");
    pageBottom();
    exit;
}

$stmt = mysqli_prepare($conn, "INSERT INTO seller_requests (full_name, email, business_name, product_type, story) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $business, $type, $story);
mysqli_stmt_execute($stmt);

echo "<div class='alert alert-success'>Thank you! Your application was saved. We will contact you soon.</div>";
showTable("Your application", array(
    "Full name" => $name, "Email" => $email, "Business name" => $business,
    "Product category" => $type, "About your products" => $story));
pageBottom();
?>
