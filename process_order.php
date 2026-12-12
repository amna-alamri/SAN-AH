<?php
// process_order.php : receives the "Delivery & Payment" form (cart page), saves the order and shows it
include "db.php";
include "layout.php";
pageTop("Order received");

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    showError("Please use the order form.");
    pageBottom();
    exit;
}

$name = post("customer_name");
$method = post("delivery_method");
$address = post("address");
$city = post("city");
$payment = post("payment_method");

// Selection: delivery needs an address, pickup does not
if (strlen($name) < 3 || ($method == "delivery" && $address == "")) {
    showError("Please enter your name, and an address when you choose delivery.");
    pageBottom();
    exit;
}

$stmt = mysqli_prepare($conn, "INSERT INTO orders (customer_name, delivery_method, address, city, payment_method) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssss", $name, $method, $address, $city, $payment);
mysqli_stmt_execute($stmt);
$orderId = mysqli_insert_id($conn);

echo "<div class='alert alert-success'>Thank you! Your order number is <strong>#" . $orderId . "</strong>.</div>";
showTable("Order details", array(
    "Name" => $name, "Receiving method" => $method,
    "Address" => ($address == "" ? "-" : $address), "City" => $city, "Payment" => $payment));
pageBottom();
?>
