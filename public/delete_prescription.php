<?php
require_once "auth.php";
checkRole("admin");
require_once "../models/PrescriptionModel.php";
$model = new PrescriptionModel();
$id = $_GET["id"];
$model->delete($id);
$_SESSION["flash"] = [
    "type" => "success",
    "message" => "Prescription deleted successfully"
];
header("Location: prescriptions.php");
exit;