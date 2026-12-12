<?php
/*
 * login_process.php
 * Receives the BUYER login form and the SELLER login form (both send POST data here).
 * It looks for the email in the "users" table and checks the password.
 */
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: login_and_register.html');
    exit;
}

$isSeller = (isset($_POST['account_type']) && $_POST['account_type'] === 'seller');
$type     = $isSeller ? 'seller' : 'buyer';
$backPage = $isSeller ? 'seller_login.html' : 'buyer_login.html';

$email    = trim($isSeller ? ($_POST['seller_email'] ?? '')        : ($_POST['customer_email'] ?? ''));
$password =      $isSeller ? ($_POST['seller_password'] ?? '')     : ($_POST['customer_password'] ?? '');

$error = '';
$user  = null;

if ($email === '' || $password === ''){
    $error = 'Please enter your email and password.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $error = 'The email address is not valid.';
} else {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT user_id, full_name, email, phone, city, account_type, password_hash, created_at
                            FROM users WHERE email = ? AND account_type = ?");
    $stmt->bind_param('ss', $email, $type);
    $stmt->execute();
    $found = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();

    if ($found && password_verify($password, $found['password_hash'])) {
        $user = $found;
    } else {
        $error = 'Wrong email or password.';
    }
}

$pageTitle = 'Login';
require 'includes/header.php';
?>
    <section class="container py-5">
      <div class="row justify-content-center"><div class="col-12 col-md-8 col-lg-6">

      <?php if ($error !== ''): ?>
        <div class="alert alert-danger">
          <h1 class="h5">Login failed</h1>
          <p class="mb-0"><?= e($error) ?></p>
        </div>
        <a class="btn btn-success" href="<?= e($backPage) ?>">Try again</a>

      <?php else: ?>
        <div class="alert alert-success">
          <h1 class="h4">Welcome back, <?= e($user['full_name']) ?>!</h1>
          <p class="mb-0">You are logged in as a <?= e($user['account_type']) ?>.</p>
        </div>
        <table class="table table-bordered bg-white shadow-sm">
          <tbody>
            <tr><th scope="row">Name</th><td><?= e($user['full_name']) ?></td></tr>
            <tr><th scope="row">Email</th><td><?= e($user['email']) ?></td></tr>
            <tr><th scope="row">Phone</th><td><?= e($user['phone']) ?></td></tr>
            <tr><th scope="row">City</th><td><?= e(ucfirst($user['city'])) ?></td></tr>
            <tr><th scope="row">Member since</th><td><?= e($user['created_at']) ?></td></tr>
          </tbody>
        </table>
        <a class="btn btn-success" href="index.html">Go to home page</a>
      <?php endif; ?>

      </div></div>
    </section>
<?php require 'includes/footer.php'; ?>
