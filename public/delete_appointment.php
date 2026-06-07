<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
require_once "../core/Database.php";
$db = Database::getInstance()->getConnection();
$id = $_GET["id"];
$db->query("
DELETE FROM appointments
WHERE id = $id
");
$_SESSION["flash"] = [
    "type" => "success",
    "message" => "Appointment deleted successfully"
];
header("Location: appointments.php");
exit;