<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../db.php';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function require_login() {
    if (empty($_SESSION['admin_id'])) {
        redirect('login.php');
    }
}

function flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $message];
}
function get_flash() {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function keep_old(array $data) {
    $_SESSION['old'] = $data;
}
function take_old() {
    $o = $_SESSION['old'] ?? [];
    unset($_SESSION['old']);
    return $o;
}

function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_check($token) {
    return isset($_SESSION['csrf']) && is_string($token) && hash_equals($_SESSION['csrf'], $token);
}

function valid_date($s) {
    $d = DateTime::createFromFormat('Y-m-d', $s);
    return $d && $d->format('Y-m-d') === $s;
}

function post_str($key) {
    return trim((string)($_POST[$key] ?? ''));
}
