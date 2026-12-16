<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$pdo = db();
$gameSql = 'SELECT g.*, c.name AS category_name, (SELECT COUNT(*) FROM game_download_files df WHERE df.game_id = g.id) AS download_file_count FROM games g LEFT JOIN categories c ON c.id = g.category_id';

$featured = $pdo->query($gameSql . ' WHERE g.is_featured = 1 ORDER BY g.downloads DESC, g.created_at DESC LIMIT 4')->fetchAll();
$popular = $pdo->query($gameSql . ' WHERE g.downloads > 0 ORDER BY g.downloads DESC, g.created_at DESC LIMIT 4')->fetchAll();
$latest = $pdo->query($gameSql . ' ORDER BY g.created_at DESC LIMIT 8')->fetchAll();
if (!$featured) {
    $featured = array_slice($latest, 0, 4);
}
$categories = all_categories($pdo);
$stats = [
    'games' => (int)$pdo->query('SELECT COUNT(*) FROM games')->fetchColumn(),
    'categories' => (int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
    'downloads' => (int)$pdo->query('SELECT COALESCE(SUM(downloads),0) FROM games')->fetchColumn(),
];

$pageTitle = 'Home';
$bodyClass = 'home-3d';
$homeCards = true;
require __DIR__ . '/includes/header.php';
?>
<section class="hero hero-3d" data-hero>
  <h1 data-depth="10">Play Beyond <span class="grad">Limits</span></h1>
  <p data-depth="6">Discover featured titles, browse every category, and download your next adventure. All game information on this site comes straight from the database and is managed by the admin.</p>
  <div class="hero-actions" data-depth="14">
    <a class="btn btn-primary" href="games.php">Browse Games</a>
    <a class="btn btn-ghost" href="games.php?sort=downloads">Most Downloaded</a>
  </div>
  <div class="stats" data-depth="4">
    <div class="stat"><b><?= $stats['games'] ?></b><span>Games</span></div>
    <div class="stat"><b><?= $stats['categories'] ?></b><span>Categories</span></div>
    <div class="stat"><b><?= number_format($stats['downloads']) ?></b><span>Total downloads</span></div>
  </div>
</section>

<h2 class="section-title" data-reveal>Browse by Category</h2>
<div class="category-chips" data-reveal>
  <?php foreach ($categories as $cat): ?>
    <a href="games.php?category=<?= e(urlencode($cat['slug'])) ?>"><?= e($cat['name']) ?> (<?= (int)$cat['game_count'] ?>)</a>
  <?php endforeach; ?>
</div>

<h2 class="section-title" data-reveal>Featured Games</h2>
<?php if ($featured): ?>
  <div class="games-grid games-grid-3d">
    <?php foreach ($featured as $game): require __DIR__ . '/includes/game_card.php'; endforeach; ?>
  </div>
<?php else: ?>
  <div class="empty">No games yet. The admin can add the first game from the Admin Dashboard.</div>
<?php endif; ?>

<?php if ($popular): ?>
<h2 class="section-title" data-reveal>Most Downloaded</h2>
  <div class="games-grid games-grid-3d">
    <?php foreach ($popular as $game): require __DIR__ . '/includes/game_card.php'; endforeach; ?>
  </div>
<?php endif; ?>

<h2 class="section-title" data-reveal>Latest Games</h2>
<?php if ($latest): ?>
  <div class="games-grid games-grid-3d">
    <?php foreach ($latest as $game): require __DIR__ . '/includes/game_card.php'; endforeach; ?>
  </div>
<?php else: ?>
  <div class="empty">No games have been added yet.</div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
