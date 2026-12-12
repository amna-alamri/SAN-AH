<?php
// process_questionnaire.php : receives the questionnaire, checks it, saves it (INSERT) and shows it
include "db.php";
include "layout.php";
pageTop("Feedback received");

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    showError("Please use the questionnaire form.");
    pageBottom();
    exit;
}

$name = post("full_name");
$email = post("email");
$phone = preg_replace("/\s+/", "", post("phone"));   // remove spaces
$heard = post("heard");
$category = post("category");
$likes = isset($_POST["likes"]) ? implode(", ", $_POST["likes"]) : "nothing selected";
$satisfaction = (int)post("satisfaction");
$comment = post("comment");

// Server-side checks
if ($name == "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match("/^(\+968|00968)?[79][0-9]{7}$/", $phone) ||
    $heard == "" || $satisfaction < 1 || $satisfaction > 10 || strlen($comment) < 20 || strlen($comment) > 300) {
    showError("Some answers are missing or wrong. Please check the form.");
    pageBottom();
    exit;
}

$stmt = mysqli_prepare($conn,
    "INSERT INTO questionnaire_responses (full_name, email, phone, heard, category, likes, satisfaction, comment)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssssssis", $name, $email, $phone, $heard, $category, $likes, $satisfaction, $comment);
mysqli_stmt_execute($stmt);

echo "<div class='alert alert-success'>Thank you! Your feedback was saved.</div>";
showTable("Your answers", array(
    "Full name" => $name, "Email" => $email, "Mobile" => $phone, "Heard about us" => $heard,
    "Favourite category" => $category, "You like" => $likes,
    "Satisfaction" => $satisfaction . " / 10", "Comment" => $comment));

// Average satisfaction of all answers (SQL function AVG)
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total, AVG(satisfaction) AS average FROM questionnaire_responses"));
echo "<p>Answers so far: <strong>" . $row["total"] . "</strong> - average satisfaction: <strong>" . round($row["average"], 1) . " / 10</strong></p>";
pageBottom();
?>
