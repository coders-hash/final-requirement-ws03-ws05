<?php
require_once '../config/db.php';
require_once '../core/security.php';
require_once '../core/logger.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf_token']);

    if (isset($_POST['login'])) {
        $username = trim($_POST['username']);
        $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE username = ? AND is_archived = 0");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($user = $res->fetch_assoc()) {
            if (password_verify($_POST['password'], $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                log_action($conn, $user['id'], 'LOGIN', 'User logged into the system.');
                header("Location: ../public/dashboard.php");
                exit();
            }
        }
        $_SESSION['toast'] = ['type' => 'danger', 'msg' => 'Invalid credentials or archived account.'];
        header("Location: ../public/index.php");
    }

    if (isset($_POST['logout'])) {
        log_action($conn, $_SESSION['user_id'], 'LOGOUT', 'User logged out.');
        session_destroy();
        header("Location: ../public/index.php");
    }
}
?>