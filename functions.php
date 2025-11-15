<?php

function start_session_once(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
}

function e(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function is_logged_in(): bool { start_session_once(); return isset($_SESSION['user']); }
function current_user(): ?array { return is_logged_in() ? $_SESSION['user'] : null; }
function require_login(): void { if (!is_logged_in()) { header('Location: login.php'); exit; } }

function csrf_token(): string {
    start_session_once();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    start_session_once();
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        $ok = isset($_POST['csrf']) && hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf']);
        if (!$ok) { http_response_code(400); exit('Invalid CSRF'); }
    }
}

function whitelist(array $allowed, string $val, string $def): string {
    return in_array($val, $allowed, true) ? $val : $def;
}

function format_date(?string $d): string {
    if (!$d) return '';
    $t = strtotime($d); return $t ? date('d/m/Y', $t) : '';
}

/* Data helpers */
function get_user_categories(PDO $pdo, int $userId): array {
    $st = $pdo->prepare('SELECT * FROM categories WHERE user_id = :u ORDER BY name');
    $st->execute([':u'=>$userId]);
    return $st->fetchAll();
}
function get_priorities(PDO $pdo): array {
    return $pdo->query('SELECT * FROM priorities ORDER BY id')->fetchAll();
}

function status_options(): array {
    return [
        'pending'     => ['label'=>'Pending',     'badge'=>'secondary'],
        'in_progress' => ['label'=>'In Progress', 'badge'=>'info'],
        'completed'   => ['label'=>'Completed',   'badge'=>'success'],
    ];
}
