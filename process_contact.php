<?php
// process_contact.php : receives the Contact Us form, saves the message and shows it
include "db.php";
include "layout.php";
pageTop("Message received");

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    showError("Please use the contact form.");
    pageBottom();
    exit;
}

$name = post("name");
$email = post("email");
$subject = post("subject");
$message = post("message");

if (strlen($name) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject == "" || strlen($message) < 10) {
    showError("Some fields are missing or wrong. Please check the form.");
    pageBottom();
    exit;
}

$stmt = mysqli_prepare($conn, "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $subject, $message);
mysqli_stmt_execute($stmt);

echo "<div class='alert alert-success'>Thank you! Your message was sent.</div>";
showTable("Your message", array("Name" => $name, "Email" => $email, "Subject" => $subject, "Message" => $message));
pageBottom();
?>
