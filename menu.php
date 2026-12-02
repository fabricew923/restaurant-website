<?php $pageTitle = 'Our Menu'; include 'includes/header.php';
$items = $conn->query("SELECT * FROM menu_items ORDER BY FIELD(category,'Starters','Main Courses','Desserts','Drinks'), item_name");
$cats  = $conn->query("SELECT DISTINCT category FROM menu_items ORDER BY FIELD(category,'Starters','Main Courses','Desserts','Drinks')"); ?>
<section class="page-banner"><h1>Our Menu</h1><p>Loaded live from our database.</p></section>
<section class="container section">
  <div class="filters">
    <input type="text" id="searchBox" placeholder="Search meals...">
    <div class="filter-buttons">
      <button class="filter-btn active" data-category="all">All</button>
      <?php while ($c = $cats->fetch_assoc()): ?>
        <button class="filter-btn" data-category="<?= e($c['category']) ?>"><?= e($c['category']) ?></button>
      <?php endwhile; ?>
    </div>
  </div>
  <div class="grid">
    <?php while ($row = $items->fetch_assoc()): ?>
    <article class="card menu-item" data-category="<?= e($row['category']) ?>" data-name="<?= e(strtolower($row['item_name'] . ' ' . $row['description'])) ?>">
      <img src="images/<?= e($row['image']) ?>" alt="<?= e($row['item_name']) ?>">
      <div class="card-body">
        <span class="tag"><?= e($row['category']) ?></span>
        <h3><?= e($row['item_name']) ?></h3>
        <p><?= e($row['description']) ?></p>
        <span class="price">$<?= number_format($row['price'], 2) ?></span>
      </div>
    </article>
    <?php endwhile; ?>
  </div>
  <p id="noResults" class="center" style="display:none;">No meals match your search.</p>
</section>
<?php include 'includes/footer.php'; ?>