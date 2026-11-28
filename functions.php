<?php
require_once __DIR__ . '/config.php';

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect(string $url): never { header('Location: ' . $url); exit; }
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if (!current_user()) redirect('index.php'); }
function require_admin(): void { require_login(); if (current_user()['role'] !== 'admin') redirect('customer.php'); }
function require_customer(): void { require_login(); if (current_user()['role'] !== 'customer') redirect('admin.php'); }
function flash(string $message, string $type='success'): void { $_SESSION['flash'] = ['message'=>$message,'type'=>$type]; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="alert alert-' . e($f['type']) . ' alert-dismissible fade show" role="alert">' . e($f['message']) . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}
function csrf_field(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf'] ?? '';
        if (!$token || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
            http_response_code(419); exit('Invalid request token. Refresh the page and try again.');
        }
    }
}
function points_balance(PDO $pdo, int $userId): int {
    $q=$pdo->prepare("SELECT COALESCE(SUM(points),0) FROM point_transactions WHERE user_id=?");
    $q->execute([$userId]); return (int)$q->fetchColumn();
}
function make_code(): string { return strtoupper(bin2hex(random_bytes(6))); }
function upload_bill(string $field): ?string {
    if (empty($_FILES[$field]['name'])) return null;
    $file=$_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5*1024*1024) throw new RuntimeException('Bill upload failed or file is larger than 5 MB.');
    $ext=strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext,['jpg','jpeg','png','pdf'],true)) throw new RuntimeException('Only JPG, PNG or PDF bills are allowed.');
    $name=bin2hex(random_bytes(16)).'.'.$ext;
    $dir=__DIR__.'/uploads/bills/';
    if (!move_uploaded_file($file['tmp_name'],$dir.$name)) throw new RuntimeException('Could not save the uploaded bill.');
    return 'uploads/bills/'.$name;
}
function admin_count(PDO $pdo): int { return (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn(); }
verify_csrf();
