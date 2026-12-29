<?php
require __DIR__ . '/require_login.php';
require __DIR__ . '/layout.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $error = 'The page has expired. Please try again.';
    } else {
        $id = (int)($_POST['delete'] ?? 0);
        $stmt = $conn->prepare('DELETE FROM news WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        redirect_with('news.php', 'Article deleted.');
    }
}

$news = news_with_deliveries($conn);
admin_header('News', 'news', $error, '<a class="btn btn-primary" href="news_edit.php">Write article</a>');
?>
<div class="card">
    <div class="card-body">
        <?php if ($news): ?>
            <div class="list-tools">
                <input type="search" data-filter="#news" placeholder="Search by title, shortcut or date" aria-label="Search news">
            </div>
            <ul class="list" id="news"><?php array_map('news_row', $news); ?></ul>
            <p class="empty-state" id="no-match" hidden>No article matches. Try fewer words.</p>
        <?php else: ?>
            <p class="empty-state">No articles yet. Write the first one.</p>
        <?php endif; ?>
    </div>
</div>
<?php admin_footer(); ?>
