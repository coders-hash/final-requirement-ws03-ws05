<?php
require_once '../config/db.php';
require_once '../core/security.php';
require_once '../core/logger.php';
require_once '../core/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf_token']);
    $action = $_POST['action'];

    if ($action === 'add') {
        $name = $_POST['item_name'];
        $qty = (int) $_POST['quantity'];
        $hash = generate_hash();
        $approved = ($_SESSION['role'] === 'regular') ? 0 : 1;
        $uid = $_SESSION['user_id'];

        $stmt = $conn->prepare("INSERT INTO items (item_hash, item_name, quantity, is_approved, created_by) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiii", $hash, $name, $qty, $approved, $uid);
        $stmt->execute();

        log_action($conn, $uid, 'ADD_ITEM', "Added item: $name");
        $_SESSION['toast'] = ['type' => 'success', 'msg' => 'Item added successfully.'];
    }

    if ($action === 'update' && in_array($_SESSION['role'], ['admin', 'super_admin'])) {
        $hash = $_POST['item_hash'];
        $qty = (int) $_POST['quantity'];
        $stmt = $conn->prepare("UPDATE items SET quantity = ? WHERE item_hash = ?");
        $stmt->bind_param("is", $qty, $hash);
        $stmt->execute();
        log_action($conn, $_SESSION['user_id'], 'UPDATE_ITEM', "Updated quantity for item hash: $hash");
        $_SESSION['toast'] = ['type' => 'success', 'msg' => 'Item updated.'];
    }

    if ($action === 'archive' && in_array($_SESSION['role'], ['admin', 'super_admin'])) {
        $stmt = $conn->prepare("UPDATE items SET is_archived = 1 WHERE item_hash = ?");
        $stmt->bind_param("s", $_POST['item_hash']);
        $stmt->execute();
        log_action($conn, $_SESSION['user_id'], 'ARCHIVE_ITEM', "Archived item hash: {$_POST['item_hash']}");
        $_SESSION['toast'] = ['type' => 'warning', 'msg' => 'Item archived.'];
    }

    if ($action === 'restore' && in_array($_SESSION['role'], ['admin', 'super_admin'])) {
        $stmt = $conn->prepare("UPDATE items SET is_archived = 0 WHERE item_hash = ?");
        $stmt->bind_param("s", $_POST['item_hash']);
        $stmt->execute();
        log_action($conn, $_SESSION['user_id'], 'RESTORE_ITEM', "Restored item hash: {$_POST['item_hash']}");
        $_SESSION['toast'] = ['type' => 'success', 'msg' => 'Item restored.'];
    }

    if ($action === 'approve' && in_array($_SESSION['role'], ['admin', 'super_admin'])) {
        $stmt = $conn->prepare("UPDATE items SET is_approved = 1 WHERE item_hash = ?");
        $stmt->bind_param("s", $_POST['item_hash']);
        $stmt->execute();
        log_action($conn, $_SESSION['user_id'], 'APPROVE_ITEM', "Approved item hash: {$_POST['item_hash']}");
        $_SESSION['toast'] = ['type' => 'success', 'msg' => 'Item approved.'];
    }

    header("Location: ../public/dashboard.php");
    exit();
}
?>