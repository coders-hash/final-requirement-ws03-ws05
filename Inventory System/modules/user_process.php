<?php
require_once '../config/db.php';
require_once '../core/security.php';
require_once '../core/logger.php';
require_once '../core/auth.php';
require_role(['admin', 'super_admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf_token']);
    $action = $_POST['action'];

    if ($action === 'add') {
        $username = trim($_POST['username']);
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $role = $_POST['role'];
        $hash = generate_hash();

        // Security check: Admins cannot create Super Admins
        if ($_SESSION['role'] === 'admin' && $role !== 'regular')
            die("Unauthorized");

        $stmt = $conn->prepare("INSERT INTO users (user_hash, username, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $hash, $username, $password, $role);
        $stmt->execute();

        log_action($conn, $_SESSION['user_id'], 'ADD_USER', "Created user: $username");
        $_SESSION['toast'] = ['type' => 'success', 'msg' => 'User created.'];
    }

    if ($action === 'archive') {
        $stmt = $conn->prepare("UPDATE users SET is_archived = 1 WHERE user_hash = ? AND role != 'super_admin'");
        $stmt->bind_param("s", $_POST['user_hash']);
        $stmt->execute();
        log_action($conn, $_SESSION['user_id'], 'ARCHIVE_USER', "Archived user hash: {$_POST['user_hash']}");
        $_SESSION['toast'] = ['type' => 'warning', 'msg' => 'User archived.'];
    }

    if ($action === 'reset_pass') {
        $new_pass = password_hash('default123', PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_hash = ?");
        $stmt->bind_param("ss", $new_pass, $_POST['user_hash']);
        $stmt->execute();
        log_action($conn, $_SESSION['user_id'], 'RESET_PASS', "Reset password for user hash: {$_POST['user_hash']}");
        $_SESSION['toast'] = ['type' => 'info', 'msg' => 'Password reset to default123.'];
    }

    header("Location: ../public/dashboard.php");
    exit();
}
?>