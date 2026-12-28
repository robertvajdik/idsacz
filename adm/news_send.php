<?php
// Sends one news article to all e-mail subscribers, in batches driven by the browser.
require __DIR__ . '/require_login.php';
require __DIR__ . '/newsletter.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM news WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$news = $stmt->get_result()->fetch_assoc();
if (!$news) {
    header('Location: news.php');
    exit;
}
$csrf = csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $response = ['error' => null];
    if (!csrf_valid()) {
        $response['error'] = 'The page has expired. Please reload it.';
    } else {
        session_write_close(); // do not block other admin pages while sending
        set_time_limit(300);
        // Only one sender at a time, otherwise people could get the e-mail twice.
        $locked = $conn->query("SELECT GET_LOCK('idsa_news_send', 0)")->fetch_row()[0];
        if (!$locked) {
            $response['error'] = 'Another sending is in progress. Please try again in a minute.';
        } else {
            try {
                if (($_POST['action'] ?? '') === 'retry') {
                    $stmt = $conn->prepare('DELETE FROM news_deliveries WHERE news_id = ? AND error IS NOT NULL');
                    $stmt->bind_param('i', $id);
                    $stmt->execute();
                } else {
                    send_news_batch($conn, $news);
                }
            } catch (PHPMailer\PHPMailer\Exception $e) {
                $response['error'] = 'Mail server problem: ' . $e->getMessage();
            } finally {
                $conn->query("SELECT RELEASE_LOCK('idsa_news_send')");
            }
        }
    }
    header('Content-Type: application/json');
    echo json_encode($response + delivery_counts($conn, $id));
    exit;
}

$counts = delivery_counts($conn, $id);
$stmt = $conn->prepare('SELECT s.email, d.error FROM news_deliveries d JOIN subscribers s ON s.id = d.subscriber_id WHERE d.news_id = ? AND d.error IS NOT NULL ORDER BY s.email');
$stmt->bind_param('i', $id);
$stmt->execute();
$failures = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IDSA Send News by E-mail</title>
    <link rel="stylesheet" href="idsa-styles.css">
    <link href="../images/favicon.ico" rel="icon" type="image/x-icon">
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="header-logo">IDSA</div>
            <div class="header-divider"></div>
            <div class="header-title">Send News by E-mail</div>
            <?php include __DIR__ . '/nav.php'; ?>
        </div>
    </header>

    <main class="main-container">
        <?php if (isset($_GET['created'])): ?>
            <div class="alert success" role="status">News created. Check the e-mail below and send it to subscribers.</div>
        <?php endif; ?>
        <div id="error" class="alert error" role="alert" hidden></div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><?= htmlspecialchars($news['message_title_EN']) ?></h2>
            </div>
            <div class="card-body">
                <p id="status" role="status">
                    Waiting: <strong id="waiting"><?= $counts['waiting'] ?></strong>,
                    sent: <strong id="sent"><?= $counts['sent'] ?></strong>,
                    failed: <strong id="failed"><?= $counts['failed'] ?></strong>
                    <span id="progress"></span>
                </p>
                <small>Each subscriber gets an article only once. Large lists are sent gradually (about 30 e-mails a minute), so keep this page open until it finishes. If you close it, you can continue later.</small>
                <div class="form-actions">
                    <a href="news.php" class="btn btn-secondary">Back to news</a>
                    <?php if ($failures): ?>
                        <button type="button" id="retry" class="btn btn-secondary">Retry failed</button>
                    <?php endif; ?>
                    <button type="button" id="send" class="btn btn-primary" <?= $counts['waiting'] ? '' : 'disabled' ?>>
                        <?= $counts['waiting'] ? "Send to {$counts['waiting']} subscribers" : 'Nobody is waiting for this article' ?>
                    </button>
                </div>
            </div>
        </div>

        <?php if ($failures): ?>
            <div class="card">
                <div class="card-header"><h2 class="card-title">Failed</h2></div>
                <div class="card-body">
                    <?php foreach ($failures as $failure): ?>
                        <div class="user-row">
                            <div class="user-info"><strong><?= htmlspecialchars($failure['email']) ?></strong><br><small><?= htmlspecialchars($failure['error']) ?></small></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php foreach (['cs' => 'Czech', 'en' => 'English'] as $lang => $label): ?>
            <?php $email = news_email($news, $lang, '#'); ?>
            <div class="card">
                <div class="card-header"><h2 class="card-title"><?= $label ?> e-mail: <?= htmlspecialchars($email['subject']) ?></h2></div>
                <iframe class="email-preview" title="<?= $label ?> e-mail preview" sandbox srcdoc="<?= htmlspecialchars($email['html']) ?>"></iframe>
            </div>
        <?php endforeach; ?>
    </main>

    <script>
        const pauseSeconds = <?= SEND_BATCH_PAUSE_SECONDS ?>;
        const sendButton = document.getElementById('send');
        const retryButton = document.getElementById('retry');
        const errorBox = document.getElementById('error');
        const progress = document.getElementById('progress');
        let sending = false;

        async function post(action) {
            const response = await fetch(location.href, {
                method: 'POST',
                body: new URLSearchParams({ action, csrf: <?= json_encode($csrf) ?> }),
            });
            if (!response.ok || response.redirected) {
                throw new Error('The server did not respond correctly. Reload the page and continue.');
            }
            const result = await response.json();
            for (const key of ['waiting', 'sent', 'failed']) {
                document.getElementById(key).textContent = result[key];
            }
            if (result.error) {
                throw new Error(result.error);
            }
            return result;
        }

        function showError(error) {
            sending = false;
            progress.textContent = '';
            errorBox.textContent = error.message;
            errorBox.hidden = false;
            sendButton.disabled = false;
            sendButton.textContent = 'Continue sending';
        }

        sendButton.addEventListener('click', async () => {
            sending = true;
            sendButton.disabled = true;
            errorBox.hidden = true;
            progress.textContent = '- sending...';
            try {
                let previous = Number(document.getElementById('sent').textContent);
                let result = await post('send');
                while (result.waiting > 0) {
                    if (result.sent === previous) {
                        throw new Error('A whole batch failed, so sending was stopped. Reload the page to see the reasons.');
                    }
                    previous = result.sent;
                    await new Promise(resolve => setTimeout(resolve, pauseSeconds * 1000));
                    result = await post('send');
                }
                sending = false;
                location.replace('news_send.php?id=<?= $id ?>');
            } catch (error) {
                showError(error);
            }
        });

        if (retryButton) {
            retryButton.addEventListener('click', async () => {
                try {
                    await post('retry');
                    location.replace('news_send.php?id=<?= $id ?>');
                } catch (error) {
                    showError(error);
                }
            });
        }

        window.addEventListener('beforeunload', event => {
            if (sending) {
                event.preventDefault();
            }
        });
    </script>
</body>
</html>
