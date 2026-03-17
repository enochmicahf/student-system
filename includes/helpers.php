<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function redirect_to(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }

    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }

    $value = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);

    return $value;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function has_role(array|string $roles): bool
{
    $user = current_user();

    if (!$user) {
        return false;
    }

    return in_array($user['role'], (array) $roles, true);
}

function page_title(string $title): string
{
    return $title . ' | ' . APP_NAME;
}

function role_label(string $role): string
{
    return ucfirst($role);
}

function count_rows(string $table): int
{
    try {
        return (int) db()->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
    } catch (Throwable $e) {
        return 0;
    }
}

function fetch_all_safe(string $sql, array $params = []): array
{
    try {
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

function sum_safe(string $table, string $column): float
{
    try {
        return (float) db()->query("SELECT COALESCE(SUM({$column}), 0) FROM {$table}")->fetchColumn();
    } catch (Throwable $e) {
        return 0;
    }
}

function fetch_value_safe(string $sql, array $params = [], mixed $default = null): mixed
{
    try {
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        $value = $stmt->fetchColumn();
        return $value !== false ? $value : $default;
    } catch (Throwable $e) {
        return $default;
    }
}

function fetch_one_safe(string $sql, array $params = []): ?array
{
    try {
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

function log_action(?int $userId, string $action, ?string $details = null): void
{
    try {
        db()->prepare('INSERT INTO audit_logs (user_id, action_name, action_details) VALUES (?, ?, ?)')
            ->execute([$userId, $action, $details]);
    } catch (Throwable $e) {
    }
}

function ensure_upload_dir(): void
{
    if (!is_dir(UPLOAD_PATH)) {
        @mkdir(UPLOAD_PATH, 0777, true);
    }
}

function upload_document(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }

    ensure_upload_dir();

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $safeName = uniqid('doc_', true) . ($ext ? '.' . strtolower($ext) : '');
    $target = rtrim(UPLOAD_PATH, '/\\') . DIRECTORY_SEPARATOR . $safeName;

    if (move_uploaded_file($file['tmp_name'], $target)) {
        return $safeName;
    }

    return null;
}
