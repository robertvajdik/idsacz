<?php
require __DIR__ . '/require_login.php';
require __DIR__ . '/layout.php';
require __DIR__ . '/../php/seo.php';
require __DIR__ . '/../php/people.php';

try {
    $people = people_read($conn);
} catch (mysqli_sql_exception $e) {
    error_log('People: ' . $e->getMessage());
    admin_header('People', 'people', 'The database table for people is missing. Import the file db/idsacz.sql in phpMyAdmin and reload this page.');
    admin_footer();
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $error = 'The page has expired. Please try again.';
    } elseif (isset($_POST['delete'])) {
        $id = (int)$_POST['delete'];
        $stmt = $conn->prepare('DELETE FROM people WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        redirect_with('people.php', 'Person deleted.');
    } else {
        $ids = array_map('intval', array_column($people, 'id'));
        $from = array_search((int)($_POST['id'] ?? 0), $ids, true);
        $to = $from === false ? -1 : $from + (($_POST['move'] ?? '') === 'up' ? -1 : 1);
        if (isset($ids[$to])) {
            [$ids[$from], $ids[$to]] = [$ids[$to], $ids[$from]];
            $stmt = $conn->prepare('UPDATE people SET position = ? WHERE id = ?');
            foreach ($ids as $position => $id) {
                $stmt->bind_param('ii', $position, $id);
                $stmt->execute();
            }
        }
        redirect_with('people.php', 'Order saved.');
    }
}

$h = fn(string $text) => htmlspecialchars($text);
admin_header('People', 'people', $error, '<a class="btn btn-primary" href="people_edit.php">Add person</a>');
?>
<div class="card">
    <div class="card-body">
        <?php if ($people): ?>
            <ul class="list">
                <?php foreach ($people as $i => $person): ?>
                    <li class="row">
                        <?php if ($person['image_path']): ?>
                            <img class="thumb portrait" src="<?= $h(image_src($person['image_path'])) ?>" alt="" loading="lazy" onerror="this.remove()">
                        <?php endif; ?>
                        <div class="row-main">
                            <strong><?= $h($person['name']) ?></strong>
                            <div class="row-meta">
                                <span><?= $h($person['job']) ?></span>
                                <span>#<?= $h(person_tag($person)) ?></span>
                                <?php if (!$person['visible']): ?><span class="is-bad">Hidden</span><?php endif; ?>
                            </div>
                        </div>
                        <div class="row-actions">
                            <form method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int)$person['id'] ?>">
                                <button class="btn" name="move" value="up" aria-label="Move <?= $h($person['name']) ?> up" <?= $i === 0 ? 'disabled' : '' ?>>Up</button>
                                <button class="btn" name="move" value="down" aria-label="Move <?= $h($person['name']) ?> down" <?= $i === count($people) - 1 ? 'disabled' : '' ?>>Down</button>
                            </form>
                            <?php if ($person['visible']): ?>
                                <a class="btn" href="../people.php?lang=cs#<?= $h(person_tag($person)) ?>" target="_blank" rel="noopener">View</a>
                            <?php endif; ?>
                            <a class="btn" href="people_edit.php?id=<?= (int)$person['id'] ?>">Edit</a>
                            <form method="post" data-confirm="Delete <?= $h($person['name']) ?>? This cannot be undone. To only hide the person, use Edit.">
                                <?= csrf_field() ?>
                                <input type="hidden" name="delete" value="<?= (int)$person['id'] ?>">
                                <button class="btn btn-danger">Delete</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="empty-state">Nobody here yet. Add the first person.</p>
        <?php endif; ?>
    </div>
</div>
<?php admin_footer(); ?>
