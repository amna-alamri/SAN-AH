<?php
// search_home.php : the search box of the home page. Two SELECT queries: products and sellers.
include "db.php";
include "layout.php";
pageTop("Search results");

$search = isset($_GET["search"]) ? trim($_GET["search"]) : "";
$like = "%" . $search . "%";

echo "<h1 class='h3 mb-3'>Search results for \"" . htmlspecialchars($search) . "\"</h1>";

// 1. Products whose name or category matches
$stmt = mysqli_prepare($conn, "SELECT name, category, price, image FROM products WHERE name LIKE ? OR category LIKE ? ORDER BY name");
mysqli_stmt_bind_param($stmt, "ss", $like, $like);
mysqli_stmt_execute($stmt);
$products = mysqli_stmt_get_result($stmt);

echo "<h2 class='h5'>Products</h2>";
if (mysqli_num_rows($products) == 0) {
    echo "<p class='text-secondary'>No products found.</p>";
} else {
    echo "<table class='table table-striped table-bordered align-middle'><thead class='table-primary'><tr><th>Image</th><th>Name</th><th>Category</th><th>Price (OMR)</th></tr></thead><tbody>";
    while ($row = mysqli_fetch_assoc($products)) {
        echo "<tr><td><img src='" . htmlspecialchars($row["image"]) . "' alt='' width='60'></td><td>" . htmlspecialchars($row["name"]) .
             "</td><td>" . htmlspecialchars($row["category"]) . "</td><td>" . number_format($row["price"], 2) . "</td></tr>";
    }
    echo "</tbody></table>";
}

// 2. Sellers whose name, city or category matches
$stmt = mysqli_prepare($conn, "SELECT name, city, category, rating FROM sellers WHERE name LIKE ? OR city LIKE ? OR category LIKE ? ORDER BY rating DESC");
mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
mysqli_stmt_execute($stmt);
$sellers = mysqli_stmt_get_result($stmt);

echo "<h2 class='h5 mt-4'>Sellers</h2>";
if (mysqli_num_rows($sellers) == 0) {
    echo "<p class='text-secondary'>No sellers found.</p>";
} else {
    echo "<table class='table table-striped table-bordered'><thead class='table-primary'><tr><th>Name</th><th>City</th><th>Category</th><th>Rating</th></tr></thead><tbody>";
    while ($row = mysqli_fetch_assoc($sellers)) {
        echo "<tr><td>" . htmlspecialchars($row["name"]) . "</td><td>" . htmlspecialchars($row["city"]) . "</td><td>" .
             htmlspecialchars($row["category"]) . "</td><td>" . $row["rating"] . " / 5</td></tr>";
    }
    echo "</tbody></table>";
}
pageBottom();
?>
