<?php
require_once "auth.php";
require_once "../core/CSRF.php";
checkRole("admin");
require_once "../core/Database.php";
require_once "../models/PrescriptionModel.php";
$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("
SELECT appointments.id,
       patient.name AS patient_name,
       doctor.name AS doctor_name
FROM appointments
JOIN users AS patient ON appointments.patient_id = patient.id
JOIN doctors ON appointments.doctor_id = doctors.id
JOIN users AS doctor ON doctors.user_id = doctor.id
WHERE appointments.status = ?
");

$status = "completed";
$stmt->bind_param("s", $status);
$stmt->execute();
$appointments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!CSRF::validateToken($_POST["csrf_token"] ?? "")) {
    $_SESSION["flash"] = [
        "type" => "danger",
        "message" => "Invalid CSRF Token"
    ];

    header("Location: add_prescription.php");
    exit;
    }
    $model = new PrescriptionModel();
    $filePath = "";
if (!empty($_FILES["pdf_file"]["name"])) {
    $fileName = time() . "_" . $_FILES["pdf_file"]["name"];
    $targetPath = "uploads/prescriptions/" . $fileName;
    move_uploaded_file(
        $_FILES["pdf_file"]["tmp_name"],
        $targetPath
    );
    $filePath = $targetPath;
}
    $data = [
        "appointment_id" => $_POST["appointment_id"],
        "diagnosis" => $_POST["diagnosis"],
        "medications" => $_POST["medications"],
        "notes" => $_POST["notes"],
        "file_path" => $filePath
    ];
    $model->create($data);
    $_SESSION["flash"] = [
        "type" => "success",
        "message" => "Prescription added successfully"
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
                            <h3 class="card-title">Add Prescription</h3>
                        </div>
                        <div class="card-body">
                            <form method="POST" enctype="multipart/form-data">
                                <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= CSRF::generateToken(); ?>">
                                <div class="form-group">
                                    <label>Appointment</label>
                                    <select name="appointment_id" class="form-control">
                                        <?php foreach($appointments as $appointment): ?>
                                        <option value="<?= $appointment["id"] ?>">
                                        <?= $appointment["patient_name"] ?>
                                        -
                                        <?= $appointment["doctor_name"] ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Diagnosis</label>
                                    <textarea
                                    name="diagnosis"
                                    class="form-control"
                                    required></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Medications</label>
                                    <textarea
                                    name="medications"
                                    class="form-control"
                                    required></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Notes</label>
                                    <textarea
                                    name="notes"
                                    class="form-control"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Prescription PDF</label>
                                    <input
                                    type="file"
                                    name="pdf_file"
                                    class="form-control"
                                    accept=".pdf">
                                </div>
                                <button
                                type="submit"
                                class="btn btn-primary">
                                Add Prescription
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>
</div>
<?php require_once "../views/partials/footer.php"; ?>