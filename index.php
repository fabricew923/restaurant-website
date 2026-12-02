<?php $pageTitle = 'Home'; include 'includes/header.php';
$featured = $conn->query("SELECT * FROM menu_items ORDER BY price DESC LIMIT 3"); ?>
<section class="hero"><div class="hero-text">
  <h1>Welcome to Savoria</h1>
  <p>Fresh flavours, warm hospitality and unforgettable meals in Kigali.</p>
  <a class="btn" href="reservation.php">Reserve a Table</a>
  <a class="btn btn-outline" href="menu.php">View Menu</a>
</div></section>
<section class="container section">
  <h2 class="title">A Taste of Home, Made Fresh</h2>
  <p class="lead">Savoria is a family-owned restaurant serving local Rwandan dishes and international favourites, prepared daily with fresh ingredients.</p>
</section>
<section class="container section">
  <h2 class="title">Featured Meals</h2>
  <div class="grid">
    <?php while ($row = $featured->fetch_assoc()): ?>
    <article class="card">
      <img src="images/<?= e($row['image']) ?>" alt="<?= e($row['item_name']) ?>">
      <div class="card-body">
        <h3><?= e($row['item_name']) ?></h3>
        <p><?= e($row['description']) ?></p>
        <span class="price">$<?= number_format($row['price'], 2) ?></span>
      </div>
    </article>
    <?php endwhile; ?>
  </div>
</section>
<?php include 'includes/footer.php'; ?>