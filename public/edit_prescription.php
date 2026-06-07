<?php
require_once "auth.php";
require_once "../core/CSRF.php";
checkRole("admin");
require_once "../models/PrescriptionModel.php";
$model = new PrescriptionModel();
$id = $_GET["id"];
$prescription = $model->findById($id);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!CSRF::validateToken($_POST["csrf_token"] ?? "")) {
        $_SESSION["flash"] = [
            "type" => "danger",
            "message" => "Invalid CSRF Token"
        ];
        header("Location: edit_prescription.php?id=" . $id);
        exit;
    }
    $data = [
        "diagnosis" => $_POST["diagnosis"],
        "medications" => $_POST["medications"],
        "notes" => $_POST["notes"]
    ];
    $model->update($id, $data);
    $_SESSION["flash"] = [
        "type" => "success",
        "message" => "Prescription updated successfully"
    ];
    header("Location: prescriptions.php");
    exit;
}
require_once "../views/partials/header.php";
require_once "../views/partials/navbar.php";
?>
<div class="wrapper">
    <?php require_once "../views/partials/sidebar.php"; ?>
        <div class="content-wrapper">
            <section class="content pt-3">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Edit Prescription</h3>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= CSRF::generateToken(); ?>">
                                <div class="form-group">
                                    <label>Diagnosis</label>
                                    <textarea
                                    name="diagnosis"
                                    class="form-control"
                                    required><?= $prescription["diagnosis"] ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Medications</label>
                                    <textarea
                                    name="medications"
                                    class="form-control"
                                    required><?= $prescription["medications"] ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Notes</label>
                                    <textarea
                                    name="notes"
                                    class="form-control"><?= $prescription["notes"] ?></textarea>
                                </div>
                                <button
                                type="submit"
                                class="btn btn-primary">
                                Update
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>
</div>
<?php require_once "../views/partials/footer.php"; ?>