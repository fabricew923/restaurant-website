<?php $pageTitle = 'Table Reservation'; include 'includes/header.php';
$errors = []; $success = false;
$name = $email = $phone = $date = $time = $guests = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['customer_name'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $phone  = trim($_POST['phone'] ?? '');
    $date   = trim($_POST['reservation_date'] ?? '');
    $time   = trim($_POST['reservation_time'] ?? '');
    $guests = trim($_POST['guests'] ?? '');

    if (strlen($name) < 3 || strlen($name) > 100) $errors[] = "Full name must be 3-100 characters.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Please enter a valid email address.";
    if (!preg_match('/^\+?[0-9 \-]{7,20}$/', $phone)) $errors[] = "Please enter a valid telephone number.";
    $d = DateTime::createFromFormat('Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date) $errors[] = "Please choose a valid date.";
    elseif ($date < date('Y-m-d')) $errors[] = "Date cannot be in the past.";
    if (!DateTime::createFromFormat('H:i', $time)) $errors[] = "Please choose a valid time.";
    elseif ($time < '10:00' || $time > '21:30') $errors[] = "Reservations are between 10:00 and 21:30.";
    if (!ctype_digit($guests) || (int)$guests < 1 || (int)$guests > 20) $errors[] = "Guests must be between 1 and 20.";

    if (!$errors) {
        $g = (int)$guests;
        $stmt = $conn->prepare("INSERT INTO reservations (customer_name, email, phone, reservation_date, reservation_time, guests) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("sssssi", $name, $email, $phone, $date, $time, $g);
        if ($stmt->execute()) { $success = true; $name = $email = $phone = $date = $time = $guests = ''; }
        else $errors[] = "Could not save your reservation. Please try again.";
        $stmt->close();
    }
}
?>
<section class="page-banner"><h1>Table Reservation</h1><p>Book your table in a minute.</p></section>
<section class="container section narrow">
  <?php if ($success): ?><div class="alert success">Thank you! Your reservation has been received.</div><?php endif; ?>
  <?php if ($errors): ?><div class="alert error"><ul><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div><?php endif; ?>
  <form method="post" action="reservation.php" id="reservationForm" novalidate>
    <label for="customer_name">Full Name</label>
    <input type="text" id="customer_name" name="customer_name" value="<?= e($name) ?>">
    <label for="email">Email Address</label>
    <input type="email" id="email" name="email" value="<?= e($email) ?>">
    <label for="phone">Telephone Number</label>
    <input type="tel" id="phone" name="phone" value="<?= e($phone) ?>" placeholder="+250 788 000 000">
    <div class="row">
      <div><label for="reservation_date">Date</label>
        <input type="date" id="reservation_date" name="reservation_date" value="<?= e($date) ?>" min="<?= date('Y-m-d') ?>"></div>
      <div><label for="reservation_time">Time</label>
        <input type="time" id="reservation_time" name="reservation_time" value="<?= e($time) ?>"></div>
    </div>
    <label for="guests">Number of Guests</label>
    <input type="number" id="guests" name="guests" min="1" max="20" value="<?= e($guests) ?>">
    <div id="formErrors"></div>
    <button type="submit" class="btn">Reserve Table</button>
  </form>
</section>
<?php include 'includes/footer.php'; ?>