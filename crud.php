<?php
require __DIR__ . '/includes/utils.php';
require_auth();

$user = current_user();
$posts = all_posts();
$flash = get_flash();
$errors = [];
$isEditing = false;
$form = ['title' => '', 'caption' => ''];
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : null;

if (isset($_GET['delete'])) {
    $deleteId = (int) $_GET['delete'];
    delete_post($deleteId);
    set_flash('success', 'Post deleted.');
    header('Location: crud.php');
    exit;
}

if ($editId) {
    $post = find_post($editId);
    if ($post) {
        $form = $post;
        $isEditing = true;
    } else {
        set_flash('error', 'Post not found.');
        header('Location: crud.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['title'] = sanitize($_POST['title'] ?? '');
    $form['caption'] = sanitize($_POST['caption'] ?? '');
    $postId = isset($_POST['post_id']) ? (int) $_POST['post_id'] : 0;

    if ($form['title'] === '') {
        $errors['title'] = 'Title is required.';
    }
    if ($form['caption'] === '') {
        $errors['caption'] = 'Caption is required.';
    }

    if (!$errors) {
        if ($postId) {
            update_post($postId, [
                'title' => $form['title'],
                'caption' => $form['caption'],
            ]);
            set_flash('success', 'Post updated!');
        } else {
            create_post([
                'title' => $form['title'],
                'caption' => $form['caption'],
                'user_id' => isset($user['id']) && is_numeric($user['id']) ? (int) $user['id'] : null,
            ]);
            set_flash('success', 'Post created!');
        }
        header('Location: crud.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>InstaLite CRUD</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell" style="width: min(1200px, 100%);">
    <div class="nav">
        <div style="color:white;font-weight:700;">Post Manager</div>
        <div>
            <a href="dashboard.php">Back to Dashboard</a>
        </div>
    </div>
    <?php if ($flash): ?>
        <div class="alert <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-error' ?>">
            <?= $flash['message'] ?>
        </div>
    <?php endif; ?>
    <div class="split">
        <div class="card">
            <h2><?= $isEditing ? 'Edit Post' : 'Create Post' ?></h2>
            <form method="post">
                <input type="hidden" name="post_id" value="<?= $isEditing ? htmlspecialchars($form['id']) : '' ?>">
                <div>
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" value="<?= htmlspecialchars($form['title']) ?>">
                    <?php if (isset($errors['title'])): ?>
                        <p class="inline-error"><?= $errors['title'] ?></p>
                    <?php endif; ?>
                </div>
                <div>
                    <label for="caption">Caption</label>
                    <textarea id="caption" name="caption" rows="4"><?= htmlspecialchars($form['caption']) ?></textarea>
                    <?php if (isset($errors['caption'])): ?>
                        <p class="inline-error"><?= $errors['caption'] ?></p>
                    <?php endif; ?>
                </div>
                <button type="submit" class="btn btn-primary"><?= $isEditing ? 'Save Changes' : 'Create Post' ?></button>
                <?php if ($isEditing): ?>
                    <a class="link" href="crud.php" style="margin-left:1rem;">Cancel edit</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="crud-grid">
            <?php if (!$posts): ?>
                <div class="post-card">
                    <p>No posts yet. Start by creating one.</p>
                </div>
            <?php else: ?>
                <?php foreach ($posts as $post): ?>
                    <div class="post-card">
                        <h3><?= htmlspecialchars($post['title']) ?></h3>
                        <p><?= nl2br(htmlspecialchars($post['caption'])) ?></p>
                        <small>Last updated: <?= htmlspecialchars($post['updated_at'] ?? $post['created_at']) ?></small>
                        <div class="actions" style="margin-top:1rem;">
                            <a href="crud.php?edit=<?= urlencode($post['id']) ?>">Edit</a>
                            <a href="crud.php?delete=<?= urlencode($post['id']) ?>" onclick="return confirm('Delete this post?')">Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>

