<?php
require __DIR__ . '/require_login.php';
require __DIR__ . '/layout.php';

$news = news_with_deliveries($conn);
$stats = $conn->query(
    "SELECT COALESCE(SUM(unsubscribed_at IS NULL AND lang = 'cs'), 0) AS cs,
            COALESCE(SUM(unsubscribed_at IS NULL AND lang = 'en'), 0) AS en,
            COALESCE(SUM(unsubscribed_at >= NOW() - INTERVAL 30 DAY), 0) AS gone
     FROM subscribers"
)->fetch_assoc();
$active = $stats['cs'] + $stats['en'];

admin_header('Overview', 'index', '', '<a class="btn btn-primary" href="news_edit.php">Write article</a>');
?>
<section class="card">
    <div class="card-header"><h2 class="card-title">Latest news</h2><a href="news.php">All <?= count($news) ?> articles</a></div>
    <div class="card-body">
        <?php if ($news): ?>
            <ul class="list"><?php array_map('news_row', array_slice($news, 0, 3)); ?></ul>
        <?php else: ?>
            <p class="empty-state">No articles yet. Write the first one.</p>
        <?php endif; ?>
    </div>
</section>

<section class="card">
    <div class="card-header"><h2 class="card-title">Subscribers</h2><a href="subscribers.php">Manage subscribers</a></div>
    <div class="card-body">
        <?php if ($active): ?>
            <p><strong><?= $active ?></strong> people receive news: <?= $stats['cs'] ?> in Czech and <?= $stats['en'] ?> in English.</p>
        <?php else: ?>
            <p>Nobody receives news by e-mail yet. Add the first subscribers.</p>
        <?php endif; ?>
        <?php if ($stats['gone']): ?><p class="muted">Unsubscribed in the last 30 days: <?= $stats['gone'] ?></p><?php endif; ?>
    </div>
</section>
<?php admin_footer(); ?>
