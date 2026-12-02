<?php $pageTitle = 'Contact Us'; include 'includes/header.php';
$errors = []; $success = false; $name = $email = $subject = $message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['customer_name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (strlen($name) < 3 || strlen($name) > 100) $errors[] = "Name must be 3-100 characters.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Please enter a valid email address.";
    if (strlen($subject) < 3 || strlen($subject) > 150) $errors[] = "Subject must be 3-150 characters.";
    if (strlen($message) < 10) $errors[] = "Message must be at least 10 characters.";

    if (!$errors) {
        $stmt = $conn->prepare("INSERT INTO messages (customer_name, email, subject, message) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        if ($stmt->execute()) { $success = true; $name = $email = $subject = $message = ''; }
        else $errors[] = "Your message could not be sent. Please try again.";
        $stmt->close();
    }
}
?>
<section class="page-banner"><h1>Contact Us</h1><p>We would love to hear from you.</p></section>
<section class="container section two-col">
  <div>
    <h2 class="title left">Get in Touch</h2>
    <p><strong>Address:</strong> KG 11 Ave, Kigali, Rwanda</p>
    <p><strong>Telephone:</strong> +250 788 000 000</p>
    <p><strong>Email:</strong> info@savoria.example</p>
  </div>
  <div>
    <?php if ($success): ?><div class="alert success">Thank you! Your message has been sent successfully.</div><?php endif; ?>
    <?php if ($errors): ?><div class="alert error"><ul><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div><?php endif; ?>
    <form method="post" action="contact.php" id="contactForm" novalidate>
      <label for="customer_name">Your Name</label>
      <input type="text" id="customer_name" name="customer_name" value="<?= e($name) ?>">
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" value="<?= e($email) ?>">
      <label for="subject">Subject</label>
      <input type="text" id="subject" name="subject" value="<?= e($subject) ?>">
      <label for="message">Message</label>
      <textarea id="message" name="message" rows="5"><?= e($message) ?></textarea>
      <div id="formErrors"></div>
      <button type="submit" class="btn">Send Message</button>
    </form>
  </div>
</section>
<?php include 'includes/footer.php'; ?>