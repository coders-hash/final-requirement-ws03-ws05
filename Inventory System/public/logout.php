<?php
// inventory_system/public/logout.php
session_start();
session_unset();
session_destroy();
header("Location: index.php");
exit();
?>