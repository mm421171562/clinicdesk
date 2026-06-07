<?php
require_once "auth.php";
require_once "../core/CSRF.php";
checkRole("admin");
require_once "../models/DoctorModel.php";
require_once "../models/SpecializationModel.php";
$doctorModel = new DoctorModel();
$specializationModel = new SpecializationModel();
$specializations = $specializationModel->getAll();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!CSRF::validateToken($_POST["csrf_token"] ?? "")) {
    $_SESSION["flash"] = [
        "type" => "danger",
        "message" => "Invalid CSRF Token"
    ];
    header("Location: add_doctor.php");
    exit;
    }
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $specialization_id = $_POST["specialization_id"];
    $bio = "Cardiology Doctor";
    $consultation_fee = $_POST["consultation_fee"];
    $available_days = $_POST["available_days"];
    require_once "../models/UserModel.php";
    $userModel = new UserModel();
    $user_id = $userModel->create([
    "name" => $name,
    "email" => $email,
    "password" => $password,
    "role" => "doctor",
    "phone" => ""

]);
    $doctorModel->create(
    $user_id,
    $specialization_id,
    $bio,
    $consultation_fee,
    $available_days
);
    $_SESSION["flash"] = [
    "type" => "success",
    "message" => "Doctor added successfully"];
header("Location: doctors.php");
exit;
}
?>
<?php require_once "../views/partials/header.php"; ?>
<?php require_once "../views/partials/navbar.php"; ?>
<div class="wrapper">
    <?php require_once "../views/partials/alerts.php"; ?>
    <?php require_once "../views/partials/sidebar.php"; ?>
    <div class="content-wrapper">
        <section class="content pt-3">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            Add Doctor
                        </h3>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= CSRF::generateToken() ?>">
                            <div class="form-group">
                                <label>Doctor Name</label>
                                <input
                                    type="text"
                                    name="name"
                                    class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input
                                    type="email"
                                    name="email"
                                    class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input
                                    type="password"
                                    name="password"
                                    class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Specialization</label>
                                <select
                                    name="specialization_id"
                                    class="form-control">
                                    <?php foreach($specializations as $specialization): ?>
                                    <option
                                    value="<?= $specialization["id"] ?>">
                                    <?= $specialization["name"] ?>
                                    </option>
                                    <?php endforeach; ?>
                                    </select>
                            </div>
                            <div class="form-group">
                                <label>Consultation Fee</label>
                                <input
                                    type="number"
                                    name="consultation_fee"
                                    class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Available Days</label>
                                <input
                                    type="text"
                                    name="available_days"
                                    class="form-control">
                            </div>
                            <button
                                type="submit"
                                class="btn btn-primary">
                                Save Doctor
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
<?php require_once "../views/partials/footer.php"; ?>