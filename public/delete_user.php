<?php
require_once "auth.php";
checkRole("admin");
require_once "../core/Database.php";
$db = Database::getInstance()->getConnection();

$id = $_GET["id"];

$db->query("DELETE FROM users WHERE id = $id");

$_SESSION["flash"] = [
    "type" => "success",
    "message" => "User deleted successfully"
];

header("Location: users.php");
exit;