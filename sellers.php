<?php
// sellers.php : class + array of objects + display function + search (SELECT) + add/delete forms
include "db.php";

// ---------- 1. Class that represents ONE row of the sellers table ----------
class Seller {
    private $id;
    private $name;
    private $city;
    private $category;
    private $rating;

    public function __construct($id, $name, $city, $category, $rating) {
        $this->id = $id;
        $this->name = $name;
        $this->city = $city;
        $this->category = $category;
        $this->rating = $rating;
    }
    // Getters
    public function getId()       { return $this->id; }
    public function getName()     { return $this->name; }
    public function getCity()     { return $this->city; }
    public function getCategory() { return $this->category; }
    public function getRating()   { return $this->rating; }
    // Setter
    public function setRating($rating) { $this->rating = $rating; }
    // Other method: rating as stars, e.g. 4 -> ★★★★☆
    public function getStars() {
        return str_repeat("★", $this->rating) . str_repeat("☆", 5 - $this->rating);
    }
}

// ---------- 2. Search: build the SQL with the text typed by the user ----------
$search = "";
if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
}
$like = "%" . $search . "%";
$stmt = mysqli_prepare($conn,
    "SELECT id, name, city, category, rating FROM sellers
     WHERE name LIKE ? OR city LIKE ? OR category LIKE ?
     ORDER BY rating DESC");
mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// ---------- 3. Array of Seller objects (one object per row) ----------
$sellers = array();
while ($row = mysqli_fetch_assoc($result)) {
    $sellers[] = new Seller($row["id"], $row["name"], $row["city"], $row["category"], $row["rating"]);
}

// ---------- 4. Function that loops over the array and prints an HTML table ----------
function displaySellers($list) {
    if (count($list) == 0) {
        echo "<p class='text-center text-secondary'>No sellers found.</p>";
        return;
    }
    echo "<table class='table table-striped table-bordered align-middle'>";
    echo "<thead class='table-primary'><tr><th>Name</th><th>City</th><th>Category</th><th>Rating</th><th>Delete</th></tr></thead><tbody>";
    foreach ($list as $s) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($s->getName()) . "</td>";
        echo "<td>" . htmlspecialchars($s->getCity()) . "</td>";
        echo "<td>" . htmlspecialchars($s->getCategory()) . "</td>";
        // selection statement: highlight top-rated sellers
        if ($s->getRating() >= 5) {
            echo "<td><span class='badge bg-primary'>" . $s->getStars() . "</span></td>";
        } else {
            echo "<td>" . $s->getStars() . "</td>";
        }
        // Delete form: sends the id to delete_seller.php
        echo "<td><form action='delete_seller.php' method='post'>";
        echo "<input type='hidden' name='id' value='" . $s->getId() . "'>";
        echo "<button class='btn btn-sm btn-outline-danger' type='submit'>Delete</button>";
        echo "</form></td>";
        echo "</tr>";
    }
    echo "</tbody></table>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sellers - SAN'AH</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navbar.php"; ?>
<div class="container py-4">
  <h1 class="h3 mb-3">Top-Rated Sellers</h1>

  <?php if (isset($_GET["msg"])) { ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($_GET["msg"]); ?></div>
  <?php } ?>

  <!-- Search form (SELECT) -->
  <form action="sellers.php" method="get" class="row g-2 mb-4">
    <div class="col-sm-9">
      <input type="text" name="search" class="form-control" placeholder="Search by name, city or category"
             value="<?php echo htmlspecialchars($search); ?>">
    </div>
    <div class="col-sm-3 d-grid"><button class="btn btn-primary" type="submit">Search</button></div>
  </form>

  <?php displaySellers($sellers); ?>

  <!-- Insert form: sends the data to add_seller.php -->
  <h2 class="h5 mt-5">Add a seller</h2>
  <form action="add_seller.php" method="post" class="row g-2">
    <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
    <div class="col-md-3"><input type="text" name="city" class="form-control" placeholder="City" required></div>
    <div class="col-md-3">
      <select name="category" class="form-select" required>
        <option value="">Category</option>
        <option>Art &amp; Crafts</option><option>Food</option><option>Fashion</option><option>Decor</option>
      </select>
    </div>
    <div class="col-md-2"><input type="number" name="rating" class="form-control" min="1" max="5" placeholder="Rating 1-5" required></div>
    <div class="col-md-1 d-grid"><button class="btn btn-primary" type="submit">Add</button></div>
  </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
