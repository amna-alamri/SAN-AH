<?php
/*
 * contact_process.php
 * Receives the "Send Us a Message" form of contact.html (POST),
 * validates it, saves it in the "contact_messages" table and shows a confirmation.
 */
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: contact.html');
    exit;
}

$name    = trim($_POST['name']      ??'');
$email   = trim($_POST['email']     ??'');
$subject = trim($_POST['subject']   ??'');
$message = trim($_POST['message']   ??'');

$errors = array();
if (strlen($name) < 3)                          { $errors[] = 'Please enter your full name (3 characters or more).';}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'The email address is not valid.';}
if ($subject === '' || strlen($subject) > 150)  { $errors[] = 'Please enter a subject (up to 150 characters).';}
if (strlen($message) < 10)                      { $errors[] = 'The message must be at least 10 characters.';}

$saved = false;
if (empty($errors)){
    $conn = getConnection();
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('ssss', $name, $email, $subject, $message);
    $stmt->execute();
    $saved = ($stmt->affected_rows === 1);
    $stmt->close();
    $conn->close();
}

$pageTitle = 'Message sent';
require 'includes/header.php';
?>
    <section class="container py-5">
      <div class="row justify-content-center"><div class="col-12 col-md-8 col-lg-6">

      <?php if (!$saved): ?>
        <div class="alert alert-danger">
          <h1 class="h5">Your message was not sent</h1>
          <ul class="mb-0">
            <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
          </ul>
        </div>
        <a class="btn btn-success" href="contact.html">Back to the form</a>

      <?php else: ?>
        <div class="alert alert-success">
          <h1 class="h4">Thank you, <?= e($name) ?>!</h1>
          <p class="mb-0">We received your message and will get back to you soon.</p>
        </div>
        <table class="table table-bordered bg-white shadow-sm">
          <tbody>
            <tr><th scope="row">Name</th><td><?= e($name) ?></td></tr>
            <tr><th scope="row">Email</th><td><?= e($email) ?></td></tr>
            <tr><th scope="row">Subject</th><td><?= e($subject) ?></td></tr>
            <tr><th scope="row">Message</th><td><?= nl2br(e($message)) ?></td></tr>
          </tbody>
        </table>
        <a class="btn btn-success" href="index.html">Back to home</a>
      <?php endif; ?>

      </div></div>
    </section>
<?php require 'includes/footer.php'; ?>
