<?php
/* Home page: header, horizontal navigation, left sidebar, content area, footer. All text comes from the database. */
require 'includes/init.php';
require 'includes/cards.php';
$title = 'Home';
$hero = content('home_hero');
$why = content('home_why');
include 'includes/header.php';
?>
<section class="hero"><div>
  <h1><?= e($hero['title']) ?></h1>
  <p><?= e($hero['body']) ?></p>
  <form action="destinations.php" class="search">
    <input name="search" placeholder="Where do you want to go?" maxlength="60" required>
    <button class="btn">Search trips</button>
  </form>
  </div><img src="<?= url('assets/img/travel.svg') ?>" alt="Mountains and a plane">
</section>
<div class="layout">
  <?php include 'includes/sidebar.php'; ?>
  <main>
    <h2>Featured destinations</h2>
    <?php destination_cards(rows("SELECT * FROM destinations WHERE status = 'active' LIMIT 4")); ?>
    <h2>Popular packages</h2>
    <?php package_cards(rows(PACKAGE_SQL . ' LIMIT 4')); ?>
    <h2><?= e($why['title']) ?></h2>
    <div class="grid"><?php foreach (array_filter(explode("\n", $why['body'])) as $line): ?><div class="box feature"><?= e(trim($line)) ?></div><?php endforeach; ?></div>
  </main>
</div>
<?php include 'includes/footer.php'; ?>
