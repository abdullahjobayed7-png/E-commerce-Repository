<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$pdo = db();
$q = trim((string)($_GET['q'] ?? ''));
$categorySlug = trim((string)($_GET['category'] ?? ''));
$platform = trim((string)($_GET['platform'] ?? ''));
$sort = (string)($_GET['sort'] ?? 'newest');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;

$where = [];
$params = [];
if ($q !== '') {
    $where[] = '(g.title LIKE ? OR g.description LIKE ?)';
    $params[] = '%' . $q . '%';
    $params[] = '%' . $q . '%';
}
if ($categorySlug !== '') {
    $where[] = 'c.slug = ?';
    $params[] = $categorySlug;
}
if (in_array($platform, PLATFORMS, true)) {
    $where[] = 'g.platform = ?';
    $params[] = $platform;
} else {
    $platform = '';
}
$whereSql = $where ? (' WHERE ' . implode(' AND ', $where)) : '';

$order = match ($sort) {
    'title' => 'g.title ASC',
    'downloads' => 'g.downloads DESC, g.created_at DESC',
    default => 'g.created_at DESC',
};
if (!in_array($sort, ['newest', 'title', 'downloads'], true)) {
    $sort = 'newest';
}

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM games g LEFT JOIN categories c ON c.id = g.category_id' . $whereSql);
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));
$page = min($page, $pages);
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare(
    'SELECT g.*, c.name AS category_name, (SELECT COUNT(*) FROM game_download_files df WHERE df.game_id = g.id) AS download_file_count FROM games g LEFT JOIN categories c ON c.id = g.category_id'
    . $whereSql . ' ORDER BY ' . $order . ' LIMIT ? OFFSET ?'
);
foreach ($params as $i => $value) {
    $stmt->bindValue($i + 1, $value);
}
$stmt->bindValue(count($params) + 1, $perPage, PDO::PARAM_INT);
$stmt->bindValue(count($params) + 2, $offset, PDO::PARAM_INT);
$stmt->execute();
$games = $stmt->fetchAll();

$categories = all_categories($pdo);
$pageTitle = 'Games';
require __DIR__ . '/includes/header.php';

$queryBase = ['q' => $q, 'category' => $categorySlug, 'platform' => $platform, 'sort' => $sort];
?>
<h1>Games</h1>
<form class="filters" method="get" action="games.php">
  <div class="filters-grid">
    <div>
      <label for="q">Search</label>
      <input type="text" id="q" name="q" value="<?= e($q) ?>" placeholder="Search games…">
    </div>
    <div>
      <label for="category">Category</label>
      <select id="category" name="category">
        <option value="">All categories</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= e($cat['slug']) ?>" <?= $categorySlug === $cat['slug'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label for="platform">Platform</label>
      <select id="platform" name="platform">
        <option value="">All platforms</option>
        <?php foreach (PLATFORMS as $p): ?>
          <option value="<?= e($p) ?>" <?= $platform === $p ? 'selected' : '' ?>><?= e($p) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label for="sort">Sort by</label>
      <select id="sort" name="sort">
        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
        <option value="title" <?= $sort === 'title' ? 'selected' : '' ?>>Title (A–Z)</option>
        <option value="downloads" <?= $sort === 'downloads' ? 'selected' : '' ?>>Most Downloaded</option>
      </select>
    </div>
    <button class="btn btn-primary" type="submit">Filter</button>
  </div>
</form>

<p class="help"><?= $total ?> game<?= $total === 1 ? '' : 's' ?> found<?= $q !== '' ? ' for “' . e($q) . '”' : '' ?>.</p>

<?php if ($games): ?>
  <div class="games-grid">
    <?php foreach ($games as $game): require __DIR__ . '/includes/game_card.php'; endforeach; ?>
  </div>
<?php else: ?>
  <div class="empty">No games match your search. Try a different keyword or category.</div>
<?php endif; ?>

<?php if ($pages > 1): ?>
  <nav class="pagination" aria-label="Pages">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
      <?php if ($i === $page): ?>
        <span class="current"><?= $i ?></span>
      <?php else: ?>
        <a href="games.php?<?= e(http_build_query(array_merge($queryBase, ['page' => $i]))) ?>"><?= $i ?></a>
      <?php endif; ?>
    <?php endfor; ?>
  </nav>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
