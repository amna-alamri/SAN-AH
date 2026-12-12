<?php
/*
 * register_process.php
 * Receives the BUYER "Create an Account" form and the SELLER "Create a Shop Account" form.
 * It validates the data on the server, saves a new row in the "users" table,
 * and shows a confirmation table.
 */
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login_and_register.html');
    exit;
}

$isSeller = (isset($_POST['account_type']) && $_POST['account_type'] === 'seller');
$type     = $isSeller ? 'seller' : 'buyer';
$backPage = $isSeller ? 'seller_login.html' : 'buyer_login.html';

// ----- Read the fields (the two forms use different names) -----
$prefix   = $isSeller ? 'seller' : 'customer';
$name     = trim($isSeller ? ($_POST['shop_name'] ?? '') : ($_POST['customer_name'] ?? ''));
$email    = trim($_POST[$prefix . '_email'] ?? '');
$phone    = trim($_POST[$prefix . '_phone'] ?? '');
$password =      $_POST[$prefix . '_password'] ?? '';
$city     = trim($_POST['city'] ?? '');
$terms    = isset($_POST['terms']);                          // checkbox: set only when ticked
$product  = $isSeller ? trim($_POST['product_type'] ?? '') : null;

// ----- Server-side validation: collect every problem in the $errors array -----
$errors = array();
$allowedCities   = array('muscat', 'salalah', 'sohar', 'nizwa', 'other');
$allowedProducts = array('fashion', 'art', 'decor', 'food');

if (strlen($name) < 3) {
    $errors[] = 'The name must be at least 3 characters.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'The email address is not valid.';
}
// Omani mobile: optional +968 / 00968, then 7 or 9, then 7 digits
if (!preg_match('/^(\+968|00968)?\s?[79]\d{3}\s?\d{4}$/', $phone)) {
    $errors[] = 'Enter a valid Omani mobile number, e.g. 9123 4567.';
}
// Password: 8+ characters with at least one letter and one digit
if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,}$/', $password)) {
    $errors[] = 'The password must be 8 characters or more and contain letters and numbers.';
}
if (!in_array($city, $allowedCities, true)) {
    $errors[] = 'Please choose a city from the list.';
}
if ($isSeller && !in_array($product, $allowedProducts, true)) {
    $errors[] = 'Please choose a product type from the list.';
}
if (!$terms) {
    $errors[] = 'You must accept the terms and privacy policy.';
}

// ----- If the data is fine: make sure the email is new, then INSERT -----
$saved = false;
if (empty($errors)) {
    $conn = getConnection();

    $check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $check->bind_param('s', $email);
    $check->execute();
    $exists = $check->get_result()->num_rows > 0;
    $check->close();

    if ($exists) {
        $errors[] = 'This email is already registered. Please log in instead.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);   // never save the plain password
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password_hash, city, account_type, product_type)
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('sssssss', $name, $email, $phone, $hash, $city, $type, $product);
        $stmt->execute();
        $saved = ($stmt->affected_rows === 1);
        $stmt->close();
    }
    $conn->close();
}

$pageTitle = 'Register';
require 'includes/header.php';
?>
    <section class="container py-5">
      <div class="row justify-content-center"><div class="col-12 col-md-8 col-lg-6">

      <?php if (!$saved): ?>
        <div class="alert alert-danger">
          <h1 class="h5">We could not create your account</h1>
          <ul class="mb-0">
            <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
          </ul>
        </div>
        <a class="btn btn-success" href="<?= e($backPage) ?>">Back to the form</a>

      <?php else: ?>
        <div class="alert alert-success">
          <h1 class="h4">Account created successfully!</h1>
          <p class="mb-0">Welcome to SAN'AH, <?= e($name) ?>.</p>
        </div>
        <table class="table table-bordered bg-white shadow-sm">
          <tbody>
            <tr><th scope="row">Account type</th><td><?= e(ucfirst($type)) ?></td></tr>
            <tr><th scope="row"><?= $isSeller ? 'Shop name' : 'Name' ?></th><td><?= e($name) ?></td></tr>
            <tr><th scope="row">Email</th><td><?= e($email) ?></td></tr>
            <tr><th scope="row">Phone</th><td><?= e($phone) ?></td></tr>
            <tr><th scope="row">City</th><td><?= e(ucfirst($city)) ?></td></tr>
            <?php if ($isSeller): ?>
              <tr><th scope="row">Product type</th><td><?= e(ucfirst($product)) ?></td></tr>
            <?php endif; ?>
          </tbody>
        </table>
        <a class="btn btn-success" href="<?= e($backPage) ?>">Go to login</a>
      <?php endif; ?>

      </div></div>
    </section>
<?php require 'includes/footer.php'; ?>
