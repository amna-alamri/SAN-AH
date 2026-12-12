<?php
/*
 * search.php
 * Search the products table by name, category and price range.
 * The form sends its values with GET to THIS SAME page, and the results are
 * printed below the form in an HTML table.
 */
require_once 'includes/config.php';
$conn = getConnection();

// ---------- Read the search criteria (empty string when the user left a box empty) ----------
$q        = isset($_GET['q'])         ? trim($_GET['q'])         : '';
$category = isset($_GET['category'])  ? trim($_GET['category'])  : '';
$minPrice = isset($_GET['min_price']) ? trim($_GET['min_price']) : '';
$maxPrice = isset($_GET['max_price']) ? trim($_GET['max_price']) : '';

$errors = array();

// Input handling: the prices must be numbers and not negative
if ($minPrice !== '' && (!is_numeric($minPrice) || $minPrice < 0)) {
    $errors[] = 'Minimum price must be a positive number.';
}
if ($maxPrice !== '' && (!is_numeric($maxPrice) || $maxPrice < 0)) {
    $errors[] = 'Maximum price must be a positive number.';
}
// Logical check: min can not be bigger than max
if (empty($errors) && $minPrice !== '' && $maxPrice !== '' && $minPrice > $maxPrice) {
    $errors[] = 'Minimum price can not be bigger than maximum price.';
}

// ---------- Build the SQL query step by step ----------
// "WHERE 1=1" is always true, so every extra condition can simply start with AND.
$sql = "SELECT p.product_id, p.name, p.category, p.price, p.image,
               s.name AS seller_name, s.city
        FROM products p
        JOIN sellers s ON p.seller_id = s.seller_id
        WHERE 1=1";
$types  = '';              // data types of the ? placeholders: s = string, d = decimal number
$params = array();         // the values that replace the ? placeholders

if ($q !== '')        { $sql .= " AND p.name LIKE ?";    $types .= 's'; $params[] = '%' . $q . '%'; }
if ($category !== '') { $sql .= " AND p.category = ?";   $types .= 's'; $params[] = $category; }
if ($minPrice !== '') { $sql .= " AND p.price >= ?";     $types .= 'd'; $params[] = (float)$minPrice; }
if ($maxPrice !== '') { $sql .= " AND p.price <= ?";     $types .= 'd'; $params[] = (float)$maxPrice; }
$sql .= " ORDER BY p.price ASC";

// ---------- Run the query (prepared statement = safe against SQL injection) ----------
$rows = array();
if (empty($errors)) {
    $stmt = $conn->prepare($sql);
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);   // attach the values to the ? placeholders
    }
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    $stmt->close();
}

// Categories for the drop-down list come from the database too
$categories = array();
$catResult = $conn->query("SELECT DISTINCT category FROM products ORDER BY category");
while ($c = $catResult->fetch_assoc()) { $categories[] = $c['category']; }
$conn->close();

// Did the user press Search? (if not, we show all products)
$searched = ($q !== '' || $category !== '' || $minPrice !== '' || $maxPrice !== '');

$pageTitle = 'Search Products';
require 'includes/header.php';
?>
    <section class="bg-success-subtle text-success-emphasis text-center py-5">
      <div class="container">
        <h1 class="display-4 fw-bold">Search Products</h1>
        <p class="lead mb-0">Find local products by name, category or price.</p>
      </div>
    </section>

    <section class="container py-5">
      <form class="card border-0 shadow-sm p-3 mb-4" method="get" action="search.php">
        <div class="row g-3">
          <div class="col-12 col-md-4">
            <label for="q" class="form-label">Product name</label>
            <input type="text" class="form-control" id="q" name="q" value="<?= e($q) ?>" placeholder="e.g. honey">
          </div>
          <div class="col-12 col-md-3">
            <label for="category" class="form-label">Category</label>
            <select class="form-select" id="category" name="category">
              <option value="">All categories</option>
              <?php foreach ($categories as $c): ?>
                <option value="<?= e($c) ?>" <?= $c === $category ? 'selected' : '' ?>><?= e($c) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6 col-md-2">
            <label for="min_price" class="form-label">Min price</label>
            <input type="number" step="0.001" min="0" class="form-control" id="min_price" name="min_price" value="<?= e($minPrice) ?>">
          </div>
          <div class="col-6 col-md-3">
            <label for="max_price" class="form-label">Max price</label>
            <input type="number" step="0.001" min="0" class="form-control" id="max_price" name="max_price" value="<?= e($maxPrice) ?>">
          </div>
        </div>
        <div class="mt-3 d-flex gap-2">
          <button type="submit" class="btn btn-success">Search</button>
          <a class="btn btn-outline-secondary" href="search.php">Show all</a>
        </div>
      </form>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
        </div>
      <?php else: ?>
        <h2 class="h5 text-success-emphasis mb-3">
          <?= $searched ? 'Search results' : 'All products' ?> (<?= count($rows) ?>)
        </h2>
        <?php if (count($rows) == 0): ?>
          <div class="alert alert-warning">No products match your search.</div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-striped align-middle bg-white shadow-sm">
              <thead class="table-success">
                <tr><th>Picture</th><th>Product</th><th>Category</th><th>Price (OMR)</th><th>Seller</th><th>City</th></tr>
              </thead>
              <tbody>
              <?php foreach ($rows as $r): ?>
                <tr>
                  <td><img src="<?= e($r['image']) ?>" alt="<?= e($r['name']) ?>" class="img-thumbnail" width="70"></td>
                  <td><?= e($r['name']) ?></td>
                  <td><?= e($r['category']) ?></td>
                  <td><?= number_format($r['price'], 3) ?></td>
                  <td><?= e($r['seller_name']) ?></td>
                  <td><?= e($r['city']) ?></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </section>
<?php require 'includes/footer.php'; ?>

