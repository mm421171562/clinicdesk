<?php
require_once "auth.php";
require_once "../core/CSRF.php";
checkRole("admin");
require_once "../models/DoctorModel.php";
$doctorModel = new DoctorModel();
$id = $_GET["id"];
$doctor = $doctorModel->getById($id);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!CSRF::validateToken($_POST["csrf_token"] ?? "")) {
    $_SESSION["flash"] = [
        "type" => "danger",
        "message" => "Invalid CSRF Token"
    ];
    header("Location: edit_doctor.php?id=" . $id);
    exit;
    }
    $consultation_fee = $_POST["consultation_fee"];
    $available_days = $_POST["available_days"];
    $doctorModel->update(
        $id,
        $consultation_fee,
        $available_days
    );
    $_SESSION["flash"] = [
    "type" => "success",
    "message" => "Doctor updated successfully"];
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
                        <h3>Edit Doctor</h3>
                    </div>
                <div class="card-body">
                    <form method="POST">
                        <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= CSRF::generateToken() ?>">
                        <div class="form-group">
                            <label>Consultation Fee</label>
                            <input type="number"
                                name="consultation_fee"
                                class="form-control"
                                value="<?= $doctor["consultation_fee"] ?>">
                        </div>
                        <div class="form-group">
                            <label>Available Days</label>
                            <input type="text"
                                name="available_days"
                                class="form-control"
                                value="<?= $doctor["available_days"] ?>">
                        </div>
                        <button type="submit"
                            class="btn btn-warning">
                            Update Doctor
                        </button>
                    </form>
                </div>
            </div>
        </div>
        </section>
    </div>
</div>
<?php require_once "../views/partials/footer.php"; ?>