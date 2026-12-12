<?php
// process_review.php : receives the "Share Your Experience" form, checks it, saves it (INSERT) and shows it
include "db.php";
include "layout.php";
pageTop("Review received");

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    showError("Please use the review form.");
    pageBottom();
    exit;
}

$name = post("customer_name");
$email = post("customer_email");
$type = post("review_type");
$category = post("category");
$item = post("item_name");
$rating = (int)post("rating");
$comment = post("comment");
// the ticked boxes arrive as an array (liked[]); if only one value arrives it is a string
if (isset($_POST["liked"])) {
    $liked = is_array($_POST["liked"]) ? implode(", ", $_POST["liked"]) : $_POST["liked"];
} else {
    $liked = "nothing selected";
}
$photo = (isset($_FILES["photo"]) && $_FILES["photo"]["name"] != "") ? $_FILES["photo"]["name"] : "no photo";

// Server-side check (never trust only the JavaScript check)
if ($name == "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $item == "" ||
    $rating < 1 || $rating > 5 || strlen($comment) < 10 || strlen($comment) > 300) {
    showError("Some fields are missing or wrong. Please check the form.");
    pageBottom();
    exit;
}

$stmt = mysqli_prepare($conn,
    "INSERT INTO reviews (customer_name, customer_email, review_type, category, item_name, rating, liked, comment)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssssiss", $name, $email, $type, $category, $item, $rating, $liked, $comment);
mysqli_stmt_execute($stmt);

echo "<div class='alert alert-success'>Thank you! Your review was saved.</div>";
showTable("Your review", array(
    "Name" => $name, "Email" => $email, "Review about" => $type, "Category" => $category,
    "Product or seller" => $item, "Rating" => str_repeat("★", $rating) . str_repeat("☆", 5 - $rating),
    "You liked" => $liked, "Comment" => $comment, "Photo" => $photo));

// Show the latest 5 reviews from the database in a table
$result = mysqli_query($conn, "SELECT customer_name, item_name, rating, comment FROM reviews ORDER BY id DESC LIMIT 5");
echo "<h2 class='h5 mt-4'>Latest reviews</h2><table class='table table-bordered'><thead class='table-primary'><tr><th>Name</th><th>Item</th><th>Rating</th><th>Comment</th></tr></thead><tbody>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr><td>" . htmlspecialchars($row["customer_name"]) . "</td><td>" . htmlspecialchars($row["item_name"]) .
         "</td><td>" . $row["rating"] . "/5</td><td>" . htmlspecialchars($row["comment"]) . "</td></tr>";
}
echo "</tbody></table>";
pageBottom();
?>
