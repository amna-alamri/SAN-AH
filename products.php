<?php
// products.php : SELECT with search by name, category and maximum price
include "db.php";

$name = isset($_GET["name"]) ? trim($_GET["name"]) : "";
$category = isset($_GET["category"]) ? trim($_GET["category"]) : "";
$max = (isset($_GET["max"]) && $_GET["max"] != "") ? (float)$_GET["max"] : 1000;

$like = "%" . $name . "%";
$catLike = "%" . $category . "%";
$stmt = mysqli_prepare($conn,
    "SELECT name, price, category, image FROM products
     WHERE name LIKE ? AND category LIKE ? AND price <= ? ORDER BY price");
mysqli_stmt_bind_param($stmt, "ssd", $like, $catLike, $max);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Products - SAN'AH</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navbar.php"; ?>
<div class="container py-4">
  <h1 class="h3 mb-3">Products</h1>
  <form action="products.php" method="get" class="row g-2 mb-4">
    <div class="col-md-4"><input type="text" name="name" class="form-control" placeholder="Product name" value="<?php echo htmlspecialchars($name); ?>"></div>
    <div class="col-md-3">
      <select name="category" class="form-select">
        <option value="">All categories</option>
        <?php foreach (array("Art & Crafts", "Food", "Fashion", "Decor") as $c) {
            $sel = ($c == $category) ? "selected" : "";
            echo "<option $sel>" . htmlspecialchars($c) . "</option>";
        } ?>
      </select>
    </div>
    <div class="col-md-3"><input type="number" step="0.5" name="max" class="form-control" placeholder="Max price (OMR)"></div>
    <div class="col-md-2 d-grid"><button class="btn btn-primary" type="submit">Search</button></div>
  </form>

  <table class="table table-striped table-bordered align-middle">
    <thead class="table-primary"><tr><th>Image</th><th>Name</th><th>Category</th><th>Price (OMR)</th></tr></thead>
    <tbody>
    <?php
    if (mysqli_num_rows($result) == 0) {
        echo "<tr><td colspan='4' class='text-center text-secondary'>No products found.</td></tr>";
    }
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td><img src='" . htmlspecialchars($row["image"]) . "' alt='' width='60'></td>";
        echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["category"]) . "</td>";
        echo "<td>" . number_format($row["price"], 2) . "</td>";
        echo "</tr>";
    }
    ?>
    </tbody>
  </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
