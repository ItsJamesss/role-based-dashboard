<?php
declare(strict_types=1);

function app_base_path(): string {
    $script = str_replace('\\\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/');
    $parts = array_values(array_filter(explode('/', trim($script, '/')), 'strlen'));
    if (isset($parts[1]) && in_array($parts[1], ['admin','staff','resident'], true)) {
        return '/' . $parts[0];
    }
    return count($parts) ? '/' . $parts[0] : '';
}
function app_url(string $path): string {
    return app_base_path() . '/' . ltrim($path, '/');
}
function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
function redirect(string $path): never {
    header('Location: ' . app_url($path));
    exit;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Invalid or expired form token. Go back and try again.');
    }
}
function flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function take_flash(): ?array {
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}
function dashboard_path(string $role): string {
    return match ($role) {
        'admin' => '/admin/dashboard.php',
        'staff' => '/staff/dashboard.php',
        default => '/resident/dashboard.php',
    };
}
function scalar(PDO $pdo, string $sql): int {
    return (int)$pdo->query($sql)->fetchColumn();
}
