<?php
// Login check and database connection
require __DIR__ . '/require_login.php';

// Initialize variables
$message = '';
$messageType = '';

// Handle Create or Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'] ?? '';
    $shortcut = trim($_POST['shortcut']);
    $titleCZ = trim($_POST['message_title_CZ']);
    $shortCZ = trim($_POST['message_short_CZ']);
    $longCZ = trim($_POST['message_long_CZ']);
    $titleEN = trim($_POST['message_title_EN']);
    $shortEN = trim($_POST['message_short_EN']);
    $longEN = trim($_POST['message_long_EN']);
    $htmlLinkCZ = trim($_POST['html_link_CZ']);
    $htmlLinkEN = trim($_POST['html_link_EN']);
    $imagePath = trim($_POST['image_path']);
    $date = $_POST['date'];

    // Basic validation
    if (empty($shortcut) || empty($titleCZ) || empty($titleEN) || empty($date)) {
        $message = "Required fields cannot be empty.";
        $messageType = "error";
    } else {
        if ($id) {
            // Update
            $stmt = $conn->prepare("UPDATE news SET shortcut=?, message_title_CZ=?, message_short_CZ=?, message_long_CZ=?, message_title_EN=?, message_short_EN=?, message_long_EN=?, html_link_CZ=?, html_link_EN=?, image_path=?, date=? WHERE id=?");
            $stmt->bind_param("sssssssssssi", $shortcut, $titleCZ, $shortCZ, $longCZ, $titleEN, $shortEN, $longEN, $htmlLinkCZ, $htmlLinkEN, $imagePath, $date, $id);
        } else {
            // Create
            $stmt = $conn->prepare("INSERT INTO news (shortcut, message_title_CZ, message_short_CZ, message_long_CZ, message_title_EN, message_short_EN, message_long_EN, html_link_CZ, html_link_EN, image_path, date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssssssss", $shortcut, $titleCZ, $shortCZ, $longCZ, $titleEN, $shortEN, $longEN, $htmlLinkCZ, $htmlLinkEN, $imagePath, $date);
        }

        if ($stmt->execute()) {
            if (!$id && isset($_POST['send_email'])) {
                // Preview and confirm before anything is sent
                header('Location: news_send.php?created=1&id=' . $conn->insert_id);
                exit;
            }
            $message = $id ? "News updated successfully!" : "News created successfully!";
            $messageType = "success";
        } else {
            $message = "Error: " . $stmt->error;
            $messageType = "error";
        }
        $stmt->close();
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM news WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "News deleted successfully!";
        $messageType = "success";
    } else {
        $message = "Error deleting news.";
        $messageType = "error";
    }
    $stmt->close();
}

// Handle Edit
$editData = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM news WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        $editData = $res->fetch_assoc();
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IDSA News Management System</title>
    <link rel="stylesheet" href="idsa-styles.css">
    <meta name="author" content="Ing. Robert Vajdík">
    <!--<meta name="robots" content="all,follow">-->
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="header-logo">IDSA</div>
            <div class="header-divider"></div>
            <div class="header-title">News Management System</div>
            <link href="../images/favicon.ico" rel="icon" type="image/x-icon" />
            <?php include __DIR__ . '/nav.php'; ?>
        </div>
    </header>

    <main class="main-container">
        <?php if ($message): ?>
            <div class="alert <?= $messageType ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <!-- Form Section -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <?php if ($editData): ?>
                        Edit News Article
                    <?php else: ?>
                        Create New Article
                    <?php endif; ?>
                </h2>
            </div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="shortcut">Shortcut <span class="required">*</span></label>
                            <input type="text" id="shortcut" name="shortcut" value="<?= htmlspecialchars($editData['shortcut'] ?? '') ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="date">Date <span class="required">*</span></label>
                            <input type="date" id="date" name="date" value="<?= $editData['date'] ?? date('Y-m-d') ?>" required>
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="image_path">Image Path</label>
                            <input type="text" id="image_path" name="image_path" value="<?= htmlspecialchars($editData['image_path'] ?? '') ?>" placeholder="/images/news/article-image.jpg">
                            <small>Enter the relative or absolute path to the image file</small>
                        </div>
                        
                        <div class="form-group full-width">
                            <div class="title-row">
                                <div class="title-field">
                                    <label for="title_cz">Title (Czech) <span class="required">*</span></label>
                                    <input type="text" id="title_cz" name="message_title_CZ" value="<?= htmlspecialchars($editData['message_title_CZ'] ?? '') ?>" required>
                                </div>
                                <div class="title-field">
                                    <label for="title_en">Title (English) <span class="required">*</span></label>
                                    <input type="text" id="title_en" name="message_title_EN" value="<?= htmlspecialchars($editData['message_title_EN'] ?? '') ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="short_cz">Short Description (Czech)</label>
                            <textarea id="short_cz" name="message_short_CZ"><?= htmlspecialchars($editData['message_short_CZ'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="short_en">Short Description (English)</label>
                            <textarea id="short_en" name="message_short_EN"><?= htmlspecialchars($editData['message_short_EN'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="long_cz">Full Content (Czech)</label>
                            <textarea id="long_cz" name="message_long_CZ" style="min-height: 120px;"><?= htmlspecialchars($editData['message_long_CZ'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="long_en">Full Content (English)</label>
                            <textarea id="long_en" name="message_long_EN" style="min-height: 120px;"><?= htmlspecialchars($editData['message_long_EN'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="form-group full-width">
                            <div class="title-row">
                                <div class="title-field">
                                    <label for="html_link_cz">HTML Link (Czech)</label>
                                    <input type="url" id="html_link_cz" name="html_link_CZ" value="<?= htmlspecialchars($editData['html_link_CZ'] ?? '') ?>" placeholder="https://example.com/article-cz">
                                </div>
                                <div class="title-field">
                                    <label for="html_link_en">HTML Link (English)</label>
                                    <input type="url" id="html_link_en" name="html_link_EN" value="<?= htmlspecialchars($editData['html_link_EN'] ?? '') ?>" placeholder="https://example.com/article-en">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <?php if ($editData): ?>
                            <a href="?" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">Update Article</button>
                        <?php else: ?>
                            <label class="checkbox-label">
                                <input type="checkbox" name="send_email" value="1">
                                Send to e-mail subscribers (preview first)
                            </label>
                            <button type="submit" class="btn btn-primary">Create Article</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- News List Section -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">News Articles</h2>
            </div>
            <div class="card-body">
                <div class="news-grid">
                    <?php
                    $stmt = $conn->prepare("SELECT * FROM news ORDER BY date DESC");
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows > 0):
                        while ($row = $result->fetch_assoc()):
                    ?>
                        <div class="news-item">
                            <div class="news-header">
                                <span class="news-shortcut"><?= htmlspecialchars($row['shortcut']) ?></span>
                                <span class="news-date"><?= date('M j, Y', strtotime($row['date'])) ?></span>
                            </div>
                            
                            <?php if (!empty($row['image_path'])): ?>
                                <div class="news-image">
                                    <img src="<?= htmlspecialchars($row['image_path']) ?>" 
                                         alt="<?= htmlspecialchars($row['message_title_EN']) ?>" 
                                         style="max-width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 1rem;"
                                         onerror="this.style.display='none';">
                                </div>
                            <?php endif; ?>
                            
                            <div class="news-content">
                                <div class="news-languages">
                                    <div class="news-lang">
                                        <h4>Czech Version</h4>
                                        <div class="title"><?= htmlspecialchars($row['message_title_CZ']) ?></div>
                                        <?php if ($row['message_short_CZ']): ?>
                                            <div class="excerpt"><?= htmlspecialchars(substr($row['message_short_CZ'], 0, 150)) ?><?= strlen($row['message_short_CZ']) > 150 ? '...' : '' ?></div>
                                        <?php endif; ?>
                                        <?php if ($row['html_link_CZ']): ?>
                                            <div class="link-preview">
                                                <a href="<?= htmlspecialchars($row['html_link_CZ']) ?>" target="_blank" class="btn-link">View Czech Link</a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="news-lang">
                                        <h4>English Version</h4>
                                        <div class="title"><?= htmlspecialchars($row['message_title_EN']) ?></div>
                                        <?php if ($row['message_short_EN']): ?>
                                            <div class="excerpt"><?= htmlspecialchars(substr($row['message_short_EN'], 0, 150)) ?><?= strlen($row['message_short_EN']) > 150 ? '...' : '' ?></div>
                                        <?php endif; ?>
                                        <?php if ($row['html_link_EN']): ?>
                                            <div class="link-preview">
                                                <a href="<?= htmlspecialchars($row['html_link_EN']) ?>" target="_blank" class="btn-link">View English Link</a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <?php if (!empty($row['image_path'])): ?>
                                    <div class="image-info">
                                        <small><strong>Image:</strong> <?= htmlspecialchars($row['image_path']) ?></small>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="news-actions">
                                    <a href="?edit=<?= $row['id'] ?>" class="btn btn-primary">Edit</a>
                                    <a href="news_send.php?id=<?= $row['id'] ?>" class="btn btn-secondary">Send by e-mail</a>
                                    <a href="?delete=<?= $row['id'] ?>" 
                                       class="btn btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this news article?');">
                                       Delete
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php 
                        endwhile;
                    else:
                    ?>
                        <div class="empty-state">
                            <h3>No news articles yet</h3>
                            <p>Create your first news article using the form above.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Auto-hide success messages after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const successAlert = document.querySelector('.alert.success');
            if (successAlert) {
                setTimeout(() => {
                    successAlert.style.opacity = '0';
                    successAlert.style.transform = 'translateY(-1rem)';
                    setTimeout(() => {
                        successAlert.remove();
                    }, 300);
                }, 5000);
            }
        });

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('input[required], textarea[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = 'var(--idsa-error)';
                    field.style.boxShadow = '0 0 0 3px rgba(220, 38, 38, 0.1)';
                    isValid = false;
                } else {
                    field.style.borderColor = 'var(--idsa-border)';
                    field.style.boxShadow = 'none';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });

        // Reset form validation styling on input
        document.querySelectorAll('input, textarea').forEach(field => {
            field.addEventListener('input', function() {
                this.style.borderColor = 'var(--idsa-border)';
                this.style.boxShadow = 'none';
            });
        });

        // URL validation for link fields
        document.querySelectorAll('input[type="url"]').forEach(field => {
            field.addEventListener('blur', function() {
                if (this.value && !this.value.match(/^https?:\/\/.+/)) {
                    this.style.borderColor = 'var(--idsa-warning)';
                    this.style.boxShadow = '0 0 0 3px rgba(217, 119, 6, 0.1)';
                } else {
                    this.style.borderColor = 'var(--idsa-border)';
                    this.style.boxShadow = 'none';
                }
            });
        });

        // Image path preview functionality
        document.getElementById('image_path').addEventListener('input', function() {
            const imagePath = this.value.trim();
            let previewContainer = document.getElementById('image-preview');
            
            // Remove existing preview
            if (previewContainer) {
                previewContainer.remove();
            }
            
            // Create new preview if path is provided
            if (imagePath) {
                previewContainer = document.createElement('div');
                previewContainer.id = 'image-preview';
                previewContainer.style.marginTop = '0.5rem';
                
                const img = document.createElement('img');
                img.src = imagePath;
                img.alt = 'Image preview';
                img.style.maxWidth = '200px';
                img.style.maxHeight = '150px';
                img.style.objectFit = 'cover';
                img.style.borderRadius = '4px';
                img.style.border = '1px solid var(--idsa-border)';
                
                img.onerror = function() {
                    previewContainer.innerHTML = '<small style="color: var(--idsa-error);">Image not found or invalid path</small>';
                };
                
                previewContainer.appendChild(img);
                this.parentNode.appendChild(previewContainer);
            }
        });
    </script>
</body>
</html>