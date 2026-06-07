<?php
require_once "auth.php";
checkRole("admin");
require_once "../models/SpecializationModel.php";
$model = new SpecializationModel();
try {
    $model->delete($_GET["id"]);
    $_SESSION["flash"] = [
        "type" => "success",
        "message" => "Specialization deleted successfully"
    ];
    header("Location: specializations.php");
    exit;
} catch (Exception $e) {
    $_SESSION["flash"] = [
        "type" => "danger",
        "message" => "Cannot delete specialization because it is assigned to doctors."
    ];
    header("Location: specializations.php");
    exit;
}