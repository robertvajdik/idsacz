<?php
// Shared page frame. Pages call admin_header() and admin_footer() around their content.

function admin_header(string $title, string $section, string $error = '', string $actions = ''): void
{
    global $currentAdmin;
    $success = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    $sections = ['index' => 'Overview', 'news' => 'News', 'people' => 'People', 'contact' => 'Contact', 'subscribers' => 'Subscribers', 'users' => 'Users', 'seo' => 'SEO', 'settings' => 'Settings'];
    // Pages under Settings
    $settingsPages = ['settings' => 'Website', 'sitemap' => 'Sitemap', 'mail_test' => 'Mail test'];
    $inSettings = isset($settingsPages[$section]);
    ?>
<!DOCTYPE html>
<html lang="en">
<?php admin_head($title); ?>
<body>
    <header class="rail">
        <a class="rail-logo" href="index.php"><img src="../images/logo.svg" alt="IDS Advisory admin"></a>
        <button type="button" class="menu-toggle" aria-expanded="false" aria-controls="menu">
            <span class="menu-icon" aria-hidden="true"></span>Menu
        </button>
        <div class="rail-menu" id="menu">
        <nav class="rail-nav" aria-label="Admin">
            <?php foreach ($sections as $key => $label): ?>
                <a href="<?= $key ?>.php" <?= $key === ($inSettings ? 'settings' : $section) ? 'aria-current="page"' : '' ?>><?= $label ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="rail-user"><?= htmlspecialchars($currentAdmin['username']) ?> <a href="logout.php">Log out</a></div>
        </div>
    </header>
    <main class="main-container">
        <div class="page-head">
            <h1><?= htmlspecialchars($title) ?></h1>
            <?= $actions ?>
        </div>
        <?php if ($inSettings): ?>
            <nav class="sub-nav" aria-label="Settings">
                <?php foreach ($settingsPages as $key => $label): ?>
                    <a href="<?= $key ?>.php" <?= $key === $section ? 'aria-current="page"' : '' ?>><?= $label ?></a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert error" role="alert"><?= htmlspecialchars($error) ?></div>
        <?php elseif ($success): ?>
            <div class="alert success" role="status"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
    <?php
}

function admin_footer(): void
{
    echo "    </main>\n</body>\n</html>\n";
}

function admin_head(string $title): void
{
    // The file time in the address makes browsers load a changed file at once
    $asset = fn(string $file) => $file . '?v=' . filemtime(__DIR__ . '/' . $file);
    ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex">
    <title><?= htmlspecialchars($title) ?> | IDSA admin</title>
    <link rel="stylesheet" href="<?= $asset('idsa-styles.css') ?>">
    <link rel="icon" href="../images/favicon.ico">
    <script src="<?= $asset('admin.js') ?>"></script>
</head>
    <?php
}

/** One line of plain text, or null when it cannot be saved. */
function clean_line($value): ?string
{
    // The database cannot store characters outside the basic plane (emoji)
    if (!is_string($value) || !mb_check_encoding($value, 'UTF-8') || preg_match('/[\x{10000}-\x{10FFFF}]/u', $value)) {
        return null;
    }
    return trim(preg_replace('/\s+/u', ' ', $value));
}

/** Address of a picture such as /images/photo.jpg for the admin pages. The website can be in a folder. */
function image_src(string $path): string
{
    return preg_match('~^/(?!/)~', $path) ? "..$path" : $path;
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

/** Shows a message on the next page. */
function redirect_with(string $url, string $message): void
{
    $_SESSION['flash'] = $message;
    header("Location: $url");
    exit;
}

/** All articles, newest first, with the number of e-mails sent and failed. */
function news_with_deliveries(mysqli $conn): array
{
    return $conn->query(
        'SELECT n.*, COALESCE(d.sent, 0) AS sent, COALESCE(d.failed, 0) AS failed
         FROM news n
         LEFT JOIN (SELECT news_id, SUM(error IS NULL) AS sent, SUM(error IS NOT NULL) AS failed
                    FROM news_deliveries GROUP BY news_id) d ON d.news_id = n.id
         ORDER BY n.date DESC, n.id DESC'
    )->fetch_all(MYSQLI_ASSOC);
}

function news_row(array $row): void
{
    ?>
    <li class="row">
        <?php if ($row['image_path']): ?>
            <img class="thumb" src="<?= htmlspecialchars(image_src($row['image_path'])) ?>" alt="" loading="lazy" onerror="this.remove()">
        <?php endif; ?>
        <div class="row-main">
            <div class="titles">
                <span lang="cs"><?= htmlspecialchars($row['message_title_CZ']) ?></span>
                <span lang="en"><?= htmlspecialchars($row['message_title_EN']) ?></span>
            </div>
            <div class="row-meta">
                <span><?= date('j M Y', strtotime($row['date'])) ?></span>
                <span><?= htmlspecialchars($row['shortcut']) ?></span>
                <?php if ($row['sent']): ?><span class="is-ok">E-mailed to <?= (int)$row['sent'] ?></span><?php endif; ?>
                <?php if ($row['failed']): ?><span class="is-bad"><?= (int)$row['failed'] ?> failed</span><?php endif; ?>
                <?php if (!$row['sent'] && !$row['failed']): ?><span>Not e-mailed</span><?php endif; ?>
            </div>
        </div>
        <div class="row-actions">
            <a class="btn" href="../article.php?lang=cs&amp;id=<?= (int)$row['id'] ?>" target="_blank" rel="noopener">View</a>
            <a class="btn" href="news_edit.php?id=<?= (int)$row['id'] ?>">Edit</a>
            <a class="btn" href="news_send.php?id=<?= (int)$row['id'] ?>">E-mail</a>
            <form method="post" action="news.php" data-confirm="Delete this article? This cannot be undone.">
                <?= csrf_field() ?>
                <input type="hidden" name="delete" value="<?= (int)$row['id'] ?>">
                <button class="btn btn-danger">Delete</button>
            </form>
        </div>
    </li>
    <?php
}
