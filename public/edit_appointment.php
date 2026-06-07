<?php
require_once "auth.php";
require_once "../core/CSRF.php";
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
require_once "../core/Database.php";
$db = Database::getInstance()->getConnection();
$id = $_GET["id"];
$appointment = $db->query("
SELECT *
FROM appointments
WHERE id = $id
")->fetch_assoc();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!CSRF::validateToken($_POST["csrf_token"] ?? "")) {
        $_SESSION["flash"] = [
            "type" => "danger",
            "message" => "Invalid CSRF Token"
        ];
        header("Location: edit_appointment.php?id=" . $id);
        exit;}
    $appt_date = $_POST["appt_date"];
    $status = $_POST["status"];
    $doctor_notes = $_POST["doctor_notes"];
    $db->query("
    UPDATE appointments
    SET
    appt_date = '$appt_date',
    status = '$status',
    doctor_notes = '$doctor_notes'
    WHERE id = $id
    ");
    $_SESSION["flash"] = [
    "type" => "success",
    "message" => "Appointment updated successfully"];
    header("Location: appointments.php");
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
                            <h3 class="card-title">Edit Appointment</h3>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= CSRF::generateToken(); ?>">
                                <div class="form-group">
                                    <label>Date</label>
                                        <input
                                        type="date"
                                        name="appt_date"
                                        class="form-control"
                                        value="<?= $appointment["appt_date"] ?>">
                                </div>
                                <div class="form-group">
                                    <label>Status</label>
                                        <select name="status" class="form-control">
                                        <option value="pending"
                                        <?= $appointment["status"]=="pending"?"selected":"" ?>>
                                        Pending
                                        </option>
                                        <option value="confirmed"
                                        <?= $appointment["status"]=="confirmed"?"selected":"" ?>>
                                         Confirmed
                                        </option>
                                        <option value="completed"
                                        <?= $appointment["status"]=="completed"?"selected":"" ?>>
                                         completed
                                        </option>
                                        <option value="cancelled"
                                        <?= $appointment["status"]=="cancelled"?"selected":"" ?>>
                                         cancelled
                                        </option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Doctor Notes</label>
                                    <textarea
                                    name="doctor_notes"
                                    class="form-control"
                                    rows="4"><?= $appointment["doctor_notes"] ?? "" ?></textarea>
                                </div>
                                    <button
                                        type="submit"
                                        class="btn btn-primary">
                                        Update Appointment
                                    </button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>
</div>
<?php require_once "../views/partials/footer.php"; ?>