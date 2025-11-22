<?php
session_start();

require_once __DIR__ . '/db.php';

function sanitize(string $value): string
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function find_user(string $identifier): ?array
{
    $sql = '
        SELECT id, username, email, password, created_at
        FROM users
        WHERE username = :username OR email = :email
        LIMIT 1
    ';
    $stmt = db()->prepare($sql);
    $stmt->execute([
        'username' => $identifier,
        'email' => $identifier,
    ]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function find_user_by_id(int $id): ?array
{
    $stmt = db()->prepare('SELECT id, username, email, password, created_at FROM users WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function create_user(string $username, string $email, string $passwordHash): array
{
    $stmt = db()->prepare('
        INSERT INTO users (username, email, password, created_at)
        VALUES (:username, :email, :password, NOW())
    ');
    $stmt->execute([
        'username' => $username,
        'email' => $email,
        'password' => $passwordHash,
    ]);

    $id = (int) db()->lastInsertId();
    return find_user_by_id($id);
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_auth(): void
{
    if (!current_user()) {
        header('Location: signin.php');
        exit;
    }
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function all_posts(): array
{
    $stmt = db()->query('
        SELECT id, title, caption, created_at, updated_at
        FROM posts
        ORDER BY COALESCE(updated_at, created_at) DESC
    ');
    return $stmt->fetchAll();
}

function find_post(int $id): ?array
{
    $stmt = db()->prepare('SELECT id, title, caption, created_at, updated_at FROM posts WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $post = $stmt->fetch();

    return $post ?: null;
}

function create_post(array $data): int
{
    $stmt = db()->prepare('
        INSERT INTO posts (title, caption, user_id, created_at)
        VALUES (:title, :caption, :user_id, NOW())
    ');
    $stmt->execute([
        'title' => $data['title'],
        'caption' => $data['caption'],
        'user_id' => $data['user_id'],
    ]);

    return (int) db()->lastInsertId();
}

function update_post(int $id, array $data): void
{
    $stmt = db()->prepare('
        UPDATE posts
        SET title = :title,
            caption = :caption,
            updated_at = NOW()
        WHERE id = :id
    ');
    $stmt->execute([
        'title' => $data['title'],
        'caption' => $data['caption'],
        'id' => $id,
    ]);
}

function delete_post(int $id): void
{
    $stmt = db()->prepare('DELETE FROM posts WHERE id = :id');
    $stmt->execute(['id' => $id]);
}

