<?php
require_once "auth.php";
checkRole("admin");
require_once "../models/DoctorModel.php";
$doctorModel = new DoctorModel();
$id = $_GET["id"];
$doctorModel->delete($id);
$_SESSION["flash"] = [
    "type" => "success",
    "message" => "Doctor deleted successfully"
];
header("Location: doctors.php");
exit;