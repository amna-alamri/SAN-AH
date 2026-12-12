<?php
// process_register.php : receives the "Create an Account" form of buyers AND sellers
include "db.php";
include "layout.php";
pageTop("Account created");

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    showError("Please use the registration form.");
    pageBottom();
    exit;
}

$type = post("account_type");                 // "customer" or "seller" (hidden field)
if ($type == "seller") {
    $name = post("shop_name");
    $email = post("seller_email");
    $phone = preg_replace("/\s+/", "", post("seller_phone"));
    $password = post("seller_password");
    $product = post("product_type");
} else {
    $type = "customer";
    $name = post("customer_name");
    $email = post("customer_email");
    $phone = preg_replace("/\s+/", "", post("customer_phone"));
    $password = post("customer_password");
    $product = "";
}
$city = post("city");

// Server-side checks: name length, email, Omani phone, password (8+ characters with a letter and a digit)
if (strlen($name) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match("/^(\+968|00968)?[79][0-9]{7}$/", $phone) ||
    !preg_match("/^(?=.*[A-Za-z])(?=.*\d).{8,}$/", $password)) {
    showError("Some fields are missing or wrong. Please check the form.");
    pageBottom();
    exit;
}

// Never save the real password: password_hash() turns it into a safe hash
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conn, "INSERT INTO users (account_type, name, email, phone, password_hash, city, product_type) VALUES (?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssssss", $type, $name, $email, $phone, $hash, $city, $product);
try {
    mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $e) {
    showError("This email is already registered. Please login instead.");
    pageBottom();
    exit;
}

echo "<div class='alert alert-success'>Your account was created successfully.</div>";
$data = array("Account type" => $type, "Name" => $name, "Email" => $email, "Phone" => $phone, "City" => $city);
if ($type == "seller") { $data["Product category"] = $product; }
showTable("Account details", $data);
pageBottom();
?>
