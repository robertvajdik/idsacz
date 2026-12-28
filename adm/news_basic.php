<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>News Editor</title>
    <style>
        input[type="text"], textarea {
            font-size: 1.2em;
            padding: 10px;
            width: 100%;
        }
        textarea {
            height: 200px;
        }
    </style>
</head>
<?php
header('Content-Type: text/html; charset=utf-8');
// Database Connection
include 'configNews.php';

// Handle Create or Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'] ?? '';
    $shortcut = $_POST['shortcut'];
    $titleCZ = $_POST['message_title_CZ'];
    $shortCZ = $_POST['message_short_CZ'];
    $longCZ = $_POST['message_long_CZ'];
    $titleEN = $_POST['message_title_EN'];
    $shortEN = $_POST['message_short_EN'];
    $longEN = $_POST['message_long_EN'];
    $date = $_POST['date'];

    if ($id) {
        // Update
        $stmt = $conn->prepare("UPDATE news SET shortcut=?, message_title_CZ=?, message_short_CZ=?, message_long_CZ=?, message_title_EN=?, message_short_EN=?, message_long_EN=?, date=? WHERE id=?");
        $stmt->bind_param("ssssssssi", $shortcut, $titleCZ, $shortCZ, $longCZ, $titleEN, $shortEN, $longEN, $date, $id);
    } else {
        // Create
        $stmt = $conn->prepare("INSERT INTO news (shortcut, message_title_CZ, message_short_CZ, message_long_CZ, message_title_EN, message_short_EN, message_long_EN, date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $shortcut, $titleCZ, $shortCZ, $longCZ, $titleEN, $shortEN, $longEN, $date);
    }

    if ($stmt->execute()) echo "<p>Saved successfully.</p>";
    else echo "<p>Error: " . $stmt->error . "</p>";
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM news WHERE id = $id");
    echo "<p>Deleted successfully.</p>";
}

// Handle Edit
$editData = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = $conn->query("SELECT * FROM news WHERE id = $id");
    if ($res->num_rows > 0) {
        $editData = $res->fetch_assoc();
    }
}
?>

<h2><?= $editData ? "Edit News" : "Create News" ?></h2>
<form method="post">
    <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
    Shortcut: <input type="text" name="shortcut" value="<?= $editData['shortcut'] ?? '' ?>"><br>
    Title CZ: <input type="text" name="message_title_CZ" value="<?= $editData['message_title_CZ'] ?? '' ?>"><br>
    Short CZ: <textarea name="message_short_CZ"><?= $editData['message_short_CZ'] ?? '' ?></textarea><br>
    Long CZ: <textarea name="message_long_CZ"><?= $editData['message_long_CZ'] ?? '' ?></textarea><br>
    Title EN: <input type="text" name="message_title_EN" value="<?= $editData['message_title_EN'] ?? '' ?>"><br>
    Short EN: <textarea name="message_short_EN"><?= $editData['message_short_EN'] ?? '' ?></textarea><br>
    Long EN: <textarea name="message_long_EN"><?= $editData['message_long_EN'] ?? '' ?></textarea><br>
    Date: <input type="date" name="date" value="<?= $editData['date'] ?? '' ?>"><br>
    <input type="submit" value="<?= $editData ? "Update" : "Create" ?>">
</form>

<hr>
<h2>News List</h2>
<?php
$res = $conn->query("SELECT * FROM news ORDER BY id DESC, date DESC");
while ($row = $res->fetch_assoc()):
?>
    <div>
        <strong><?= htmlspecialchars($row['shortcut']) ?>:</strong>
        CZ: <?= htmlspecialchars($row['message_title_CZ']) ?> |
        EN: <?= htmlspecialchars($row['message_title_EN']) ?> |
        Date: <?= $row['date'] ?>
        <br>
        <a href="?edit=<?= $row['id'] ?>">Edit</a> |
        <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?');">Delete</a>
    </div>
    <hr>
<?php endwhile; ?>