<?php
// process_login.php : receives the Login form of buyers AND sellers and checks the password
include "db.php";
include "layout.php";
pageTop("Login");

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    showError("Please use the login form.");
    pageBottom();
    exit;
}

$type = post("account_type");
if ($type == "seller") {
    $email = post("seller_email");
    $password = post("seller_password");
} else {
    $type = "customer";
    $email = post("customer_email");
    $password = post("customer_password");
}

// SELECT the account with this email and type
$stmt = mysqli_prepare($conn, "SELECT name, city, password_hash FROM users WHERE email = ? AND account_type = ?");
mysqli_stmt_bind_param($stmt, "ss", $email, $type);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// password_verify() compares the typed password with the saved hash
if ($user && password_verify($password, $user["password_hash"])) {
    echo "<div class='alert alert-success'>Welcome back, " . htmlspecialchars($user["name"]) . "!</div>";
    showTable("Your account", array("Account type" => $type, "Name" => $user["name"], "Email" => $email, "City" => $user["city"]));
} else {
    showError("Wrong email or password.");
}
pageBottom();
?>
