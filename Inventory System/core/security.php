<?php
function generate_csrf()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf($token)
{
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        $_SESSION['toast'] = ['type' => 'danger', 'msg' => 'Security token validation failed.'];
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}

function esc($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function generate_hash()
{
    return hash('sha256', uniqid(microtime(), true));
}
?>