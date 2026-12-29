<?php
// Sends one news article to all e-mail subscribers, in batches driven by the browser.
require __DIR__ . '/require_login.php';
require __DIR__ . '/newsletter.php';
require __DIR__ . '/layout.php';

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
admin_header('E-mail to subscribers', 'news');
?>
<div id="error" class="alert error" role="alert" hidden></div>
<div class="card">
    <div class="card-header"><h2 class="card-title"><?= htmlspecialchars($news['message_title_CZ']) ?></h2></div>
    <div class="card-body">
        <progress id="bar" value="<?= $counts['sent'] + $counts['failed'] ?>" max="<?= max(1, array_sum($counts)) ?>" aria-label="Processed e-mails"></progress>
        <p id="status" role="status">
            Waiting <strong id="waiting"><?= $counts['waiting'] ?></strong>,
            sent <strong id="sent"><?= $counts['sent'] ?></strong>,
            failed <strong id="failed"><?= $counts['failed'] ?></strong>
            <span id="progress"></span>
        </p>
        <small>Each person gets an article only once. About 30 e-mails go out per minute, so keep this page open and your phone unlocked until it finishes. If it stops, you can continue later.</small>
        <div class="form-actions">
            <a href="news.php" class="btn">Back to news</a>
            <a href="mail_test.php?news=<?= $id ?>" class="btn">Send me a test</a>
            <?php if ($failures): ?><button type="button" id="retry" class="btn">Retry failed</button><?php endif; ?>
            <button type="button" id="send" class="btn btn-primary" <?= $counts['waiting'] ? '' : 'disabled' ?>><?= $counts['waiting'] ? "Send to {$counts['waiting']} " . ($counts['waiting'] === 1 ? 'person' : 'people') : 'Nobody left to send to' ?></button>
        </div>
    </div>
</div>

<?php if ($failures): ?>
    <div class="card">
        <div class="card-header"><h2 class="card-title">Failed</h2></div>
        <div class="card-body">
            <ul class="list">
                <?php foreach ($failures as $failure): ?>
                    <li class="row"><div class="row-main"><strong><?= htmlspecialchars($failure['email']) ?></strong><br><small><?= htmlspecialchars($failure['error']) ?></small></div></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>

<div class="language-switch" role="group" aria-label="Preview language">
    <button type="button" class="btn" value="cs" aria-pressed="true">Czech</button>
    <button type="button" class="btn" value="en" aria-pressed="false">English</button>
</div>
<div class="languages" data-show="cs">
    <?php foreach (['cs' => 'Czech', 'en' => 'English'] as $lang => $label): ?>
        <?php $email = news_email($news, $lang, '#'); ?>
        <section class="language" data-lang="<?= $lang ?>">
            <h2><?= $label ?> preview</h2>
            <p class="muted">Subject: <?= htmlspecialchars($email['subject']) ?></p>
            <iframe class="email-preview" title="<?= $label ?> e-mail preview" sandbox srcdoc="<?= htmlspecialchars(str_replace('cid:logo', '/' . EMAIL_LOGO, $email['html'])) ?>"></iframe>
        </section>
    <?php endforeach; ?>
</div>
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
            const bar = document.getElementById('bar');
            bar.max = Math.max(1, result.waiting + result.sent + result.failed);
            bar.value = result.sent + result.failed;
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
            progress.textContent = 'Sending...';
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
<?php admin_footer(); ?>
