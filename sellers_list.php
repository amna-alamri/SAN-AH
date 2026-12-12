<?php
/*
 * sellers_list.php
 * Shows ALL sellers of the "sellers" table.
 *
 * It demonstrates the three things required in Part 4, section 3c:
 *   1. A CLASS (Seller) that represents ONE record of the table.
 *   2. An ARRAY OF OBJECTS ($sellers) that holds ALL the records.
 *   3. A FUNCTION (displaySellersTable) that loops over the array and prints an HTML table.
 */
require_once 'includes/config.php';

/* ---------- 1. The class: one object = one row of the sellers table ---------- */
class Seller
{
    // Attributes (same as the table columns). "private" = can only be changed through methods.
    private $id;
    private $name;
    private $city;
    private $category;
    private $rating;

    // Constructor: runs when we write  new Seller(...)  and fills the attributes
    public function __construct($id, $name, $city, $category, $rating)
    {
        $this->id       = $id;
        $this->name     = $name;
        $this->city     = $city;
        $this->category = $category;
        $this->setRating($rating);      // use the setter so the rating is always checked
    }

    // ----- Get methods: read an attribute -----
    public function getId()       { return $this->id; }
    public function getName()     { return $this->name; }
    public function getCity()     { return $this->city; }
    public function getCategory() { return $this->category; }
    public function getRating()   { return $this->rating; }

    // ----- Set methods: change an attribute -----
    public function setName($name)         { $this->name = $name; }
    public function setCity($city)         { $this->city = $city; }
    public function setCategory($category) { $this->category = $category; }
    public function setRating($rating)
    {
        // keep the rating between 1 and 5, like the CHECK constraint in the database
        $rating = (int)$rating;
        if ($rating < 1) { $rating = 1; }
        if ($rating > 5) { $rating = 5; }
        $this->rating = $rating;
    }

    // ----- Other method: turns the number into stars, e.g. 4 -> ★★★★☆ -----
    public function getStars()
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }
}

/* ---------- 2. Build the array of objects from the database ---------- */
function loadSellers($conn)
{
    $sellers = array();                                     // the (empty) array
    $sql = "SELECT seller_id, name, city, category, rating
            FROM sellers
            ORDER BY rating DESC, name ASC";                // SELECT query
    $result = $conn->query($sql);

    // fetch_assoc() gives one row at a time as an array; we turn each row into a Seller object
    while ($row = $result->fetch_assoc()) {
        $sellers[] = new Seller($row['seller_id'], $row['name'], $row['city'],
                                $row['category'], $row['rating']);
    }
    return $sellers;                                        // array of Seller objects
}

/* ---------- 3. Function that displays the array as an HTML table ---------- */
function displaySellersTable($sellers)
{
    // Selection (if): nothing to show
    if (count($sellers) == 0) {
        echo '<div class="alert alert-info">No sellers found.</div>';
        return;
    }

    echo '<div class="table-responsive">';
    echo '<table class="table table-striped align-middle bg-white shadow-sm">';
    echo '<thead class="table-success"><tr>
            <th>Rank</th><th>Seller</th><th>City</th><th>Category</th><th>Rating</th>
          </tr></thead><tbody>';

    $rank = 1;
    // Iteration (foreach): one table row for every Seller object in the array
    foreach ($sellers as $seller) {
        // Selection (if / elseif / else): colour the badge by rating
        if ($seller->getRating() == 5) {
            $badge = 'text-bg-success';
        } elseif ($seller->getRating() >= 4) {
            $badge = 'text-bg-primary';
        } else {
            $badge = 'text-bg-secondary';
        }

        echo '<tr>';
        echo '<td>' . $rank . '</td>';
        echo '<td>' . e($seller->getName()) . '</td>';
        echo '<td>' . e($seller->getCity()) . '</td>';
        echo '<td>' . e($seller->getCategory()) . '</td>';
        echo '<td><span class="badge ' . $badge . '">' . $seller->getStars() . '</span></td>';
        echo '</tr>';
        $rank++;
    }
    echo '</tbody></table></div>';
}

/* ---------- Page: connect, load the array, show it ---------- */
$conn    = getConnection();
$sellers = loadSellers($conn);
$conn->close();

// average rating: another loop over the array of objects
$sum = 0;
foreach ($sellers as $s) { $sum += $s->getRating(); }
$average = count($sellers) > 0 ? $sum / count($sellers) : 0;

$pageTitle = 'Our Sellers';
require 'includes/header.php';
?>
    <section class="bg-success-subtle text-success-emphasis text-center py-5">
      <div class="container">
        <h1 class="display-4 fw-bold">Our Sellers</h1>
        <p class="lead mb-0">The local makers behind SAN'AH, read live from the database.</p>
      </div>
    </section>

    <section class="container py-5">
      <p class="text-secondary">
        <?= count($sellers) ?> sellers &middot; average rating <?= number_format($average, 1) ?> / 5
      </p>
      <?php displaySellersTable($sellers); ?>
    </section>
<?php require 'includes/footer.php'; ?>
