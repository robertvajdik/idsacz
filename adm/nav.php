<?php if (!isset($currentAdmin)) { http_response_code(404); exit; } ?>
<nav class="header-nav">
    <a href="news.php">News</a>
    <a href="subscribers.php">Subscribers</a>
    <a href="users.php">Users</a>
    <a href="logout.php">Log out (<?= htmlspecialchars($currentAdmin['username']) ?>)</a>
</nav>
