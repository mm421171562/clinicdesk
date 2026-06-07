<?php
require_once "auth.php";
checkRole("admin");
require_once "../core/Database.php";
$db = Database::getInstance()->getConnection();
$id = $_GET["id"];
$user = $db->query("
    SELECT is_active
    FROM users
    WHERE id = $id
")->fetch_assoc();
$newStatus = $user["is_active"] ? 0 : 1;
$db->query("
    UPDATE users
    SET is_active = $newStatus
    WHERE id = $id
");
header("Location: users.php");
exit;