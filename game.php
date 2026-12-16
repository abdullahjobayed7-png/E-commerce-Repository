<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare(
    'SELECT g.*, c.name AS category_name, c.slug AS category_slug
     FROM games g LEFT JOIN categories c ON c.id = g.category_id WHERE g.id = ?'
);
$stmt->execute([$id]);
$game = $stmt->fetch();

if (!$game) {
    http_response_code(404);
    $pageTitle = 'Game not found';
    require __DIR__ . '/includes/header.php';
    echo '<div class="empty">This game could not be found. <a href="games.php">Browse all games</a>.</div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$screenshots = game_screenshots(db(), $id);
$downloadFiles = game_download_files(db(), $id);
$previewVideoUrl = preview_video_url($game['preview_video'] ?? null);
$trailerEmbed = trailer_embed_url($game['trailer_url'] ?? null);

$related = [];
if (!empty($game['category_id'])) {
    $rel = db()->prepare(
        'SELECT g.*, c.name AS category_name, (SELECT COUNT(*) FROM game_download_files df WHERE df.game_id = g.id) AS download_file_count FROM games g LEFT JOIN categories c ON c.id = g.category_id
         WHERE g.category_id = ? AND g.id <> ? ORDER BY g.downloads DESC LIMIT 4'
    );
    $rel->execute([(int)$game['category_id'], $id]);
    $related = $rel->fetchAll();
}
if (count($related) < 4) {
    // Fill remaining slots with the most downloaded other games.
    $exclude = array_merge([$id], array_map(static fn($r) => (int)$r['id'], $related));
    $placeholders = implode(',', array_fill(0, count($exclude), '?'));
    $fill = db()->prepare(
        "SELECT g.*, c.name AS category_name, (SELECT COUNT(*) FROM game_download_files df WHERE df.game_id = g.id) AS download_file_count FROM games g LEFT JOIN categories c ON c.id = g.category_id
         WHERE g.id NOT IN ({$placeholders}) ORDER BY g.downloads DESC, g.created_at DESC LIMIT " . (4 - count($related))
    );
    $fill->execute($exclude);
    $related = array_merge($related, $fill->fetchAll());
}

$pageTitle = $game['title'];
require __DIR__ . '/includes/header.php';
?>
<div class="game-hero fade-in">
  <div>
    <div class="game-cover">
      <img data-gallery-main src="<?= e(game_image_url($game['image_path'] ?? null)) ?>" alt="<?= e($game['title']) ?> cover">
    </div>
    <?php if ($screenshots): ?>
      <div class="gallery-thumbs" role="group" aria-label="Game images">
        <button class="gallery-thumb" type="button" data-gallery-thumb="<?= e(game_image_url($game['image_path'] ?? null)) ?>" data-gallery-alt="<?= e($game['title']) ?> cover" aria-pressed="true">
          <img src="<?= e(game_image_url($game['image_path'] ?? null)) ?>" alt="" loading="lazy">
          <span>Cover</span>
        </button>
        <?php foreach ($screenshots as $i => $shot): ?>
          <button class="gallery-thumb" type="button" data-gallery-thumb="<?= e(game_image_url($shot['image_path'])) ?>" data-gallery-alt="<?= e($game['title']) ?> screenshot <?= $i + 1 ?>" aria-pressed="false">
            <img src="<?= e(game_image_url($shot['image_path'])) ?>" alt="" loading="lazy">
            <span>Shot <?= $i + 1 ?></span>
          </button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
  <section class="detail-panel">
    <h1><?= e($game['title']) ?></h1>
    <dl class="detail-list">
      <dt>Category</dt><dd><?= e($game['category_name'] ?? 'Uncategorized') ?></dd>
      <dt>Platform</dt><dd><?= e($game['platform']) ?></dd>
      <?php $displaySize = game_display_size($game); ?>
      <?php if ($displaySize !== ''): ?><dt>Size</dt><dd><?= e($displaySize) ?></dd><?php endif; ?>
      <?php if (!empty($game['version'])): ?><dt>Version</dt><dd><?= e($game['version']) ?></dd><?php endif; ?>
      <?php if ($downloadFiles): ?>
        <dt>Download files</dt><dd><?= count($downloadFiles) ?> file<?= count($downloadFiles) === 1 ? '' : 's' ?> (<?= e(implode(', ', array_map(static fn($f) => (string)$f['file_type'], $downloadFiles))) ?>)</dd>
      <?php endif; ?>
      <dt>Downloads</dt><dd><?= number_format((int)$game['downloads']) ?></dd>
      <dt>Added</dt><dd><?= e(format_date($game['created_at'])) ?></dd>
    </dl>

    <?php if ($downloadFiles): ?>
      <div class="download-list">
        <?php foreach ($downloadFiles as $file): ?>
          <div class="download-item">
            <div class="download-item-info">
              <span class="chip"><?= e($file['file_type']) ?></span>
              <strong><?= e(download_file_label($file)) ?></strong>
              <span class="download-item-meta">
                <?php $sizeText = download_file_size_text($file); ?>
                <?= $sizeText !== '' ? e($sizeText) . ' · ' : '' ?><?= number_format((int)$file['downloads']) ?> downloads
              </span>
            </div>
            <a class="btn btn-primary" href="download.php?file=<?= (int)$file['id'] ?>">⬇ Download</a>
          </div>
        <?php endforeach; ?>
      </div>
      <p class="help">Free download — no account needed.<?= count($downloadFiles) > 1 ? ' Download every file listed above (for example APK + OBB) and keep them together.' : '' ?></p>
    <?php else: ?>
      <button class="btn btn-ghost btn-download" type="button" disabled>Download coming soon</button>
      <p class="help">The admin has not added a download for this game yet.</p>
    <?php endif; ?>
  </section>
</div>

<h2 class="section-title">About this game</h2>
<p class="description"><?= e($game['description'] ?? '') ?></p>

<?php if ($previewVideoUrl): ?>
  <h2 class="section-title">Preview Video</h2>
  <div class="preview-video-wrap">
    <video controls preload="metadata" poster="<?= e(game_image_url($game['image_path'] ?? null)) ?>" src="<?= e($previewVideoUrl) ?>"></video>
  </div>
<?php endif; ?>

<?php if ($trailerEmbed): ?>
  <h2 class="section-title">Trailer</h2>
  <div class="trailer-wrap">
    <iframe src="<?= e($trailerEmbed) ?>" title="<?= e($game['title']) ?> trailer" loading="lazy"
      referrerpolicy="strict-origin-when-cross-origin"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      allowfullscreen></iframe>
  </div>
<?php endif; ?>

<?php if ($related): ?>
  <h2 class="section-title">Related Games</h2>
  <div class="games-grid">
    <?php foreach ($related as $relGame): $game = $relGame; require __DIR__ . '/includes/game_card.php'; endforeach; ?>
  </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
