<?php
require_once __DIR__ . "/../models/UserModel.php";
require_once __DIR__ . "/../core/Auth.php";
class AuthController {
    public function login() {
        $email = trim($_POST["email"]);
        $password = $_POST["password"];
        $userModel = new UserModel();
        $user =
        $userModel->findByEmail($email);
            if($user && password_verify($password, $user["password"])){
            Auth::login($user);
                if ($user["role"] == "admin") {
                    header("Location: dashboard.php");
                }
                elseif ($user["role"] == "doctor") {
                    header("Location: doctor_dashboard.php");
                }
                elseif ($user["role"] == "patient") {
                    header("Location: patient_dashboard.php");
                }
                exit;
        }else{
           $_SESSION["flash"] = [
            "type" => "danger",
            "message" => "Invalid email or password"];
            header("Location: login.php");
            exit;
        }
    }
}