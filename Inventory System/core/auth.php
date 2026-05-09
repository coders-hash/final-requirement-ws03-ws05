<?php
function require_login()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../public/index.php");
        exit();
    }
}

function require_role($roles)
{
    require_login();
    if (!in_array($_SESSION['role'], $roles)) {
        $_SESSION['toast'] = ['type' => 'danger', 'msg' => 'Unauthorized Access.'];
        header("Location: dashboard.php");
        exit();
    }
}
?>