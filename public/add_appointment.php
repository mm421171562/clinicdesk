<?php
require_once "auth.php";
require_once "../core/CSRF.php";
if (!isset($_SESSION["user"]) || !in_array($_SESSION["user"]["role"], ["admin", "patient"])) {
    header("Location: login.php");
    exit;
}
require_once "../core/Database.php";
$db = Database::getInstance()->getConnection();
$patients = $db->query("
SELECT * FROM users
WHERE role = 'patient'
")->fetch_all(MYSQLI_ASSOC);
$doctors = $db->query("
SELECT doctors.id, users.name
FROM doctors
JOIN users ON doctors.user_id = users.id
")->fetch_all(MYSQLI_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!CSRF::validateToken($_POST["csrf_token"] ?? "")) {
    $_SESSION["flash"] = [
        "type" => "danger",
        "message" => "Invalid CSRF Token"
    ];
    header("Location: add_appointment.php");
    exit;}
    $patient_id = $_POST["patient_id"];
    $doctor_id = $_POST["doctor_id"];
    $appt_date = $_POST["appt_date"];
    $appt_time = $_POST["appt_time"];
    $status = $_POST["status"];
    $sql = "INSERT INTO appointments
    (patient_id, doctor_id, appt_date, appt_time, status)
    VALUES
    ('$patient_id', '$doctor_id', '$appt_date', '$appt_time', '$status')";
    try {
    $db->query($sql);
    $_SESSION["flash"] = [
        "type" => "success",
        "message" => "Appointment added successfully"
    ];
} catch (mysqli_sql_exception $e) {
    $_SESSION["flash"] = [
        "type" => "danger",
        "message" => "This doctor already has an appointment at this time"
    ];
}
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
                        <h3 class="card-title">Add Appointment</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= CSRF::generateToken() ?>">
                            <div class="form-group">
                                <label>Patient</label>
                                <select name="patient_id" class="form-control">
                                    <?php foreach($patients as $patient): ?>
                                        <option value="<?= $patient['id'] ?>">
                                            <?= $patient['name'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Doctor</label>
                                <select name="doctor_id" class="form-control">
                                    <?php foreach($doctors as $doctor): ?>
                                        <option value="<?= $doctor['id'] ?>">
                                            <?= $doctor['name'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Date</label>
                                <input type="date"
                                       name="appt_date"
                                       class="form-control"
                                       required>
                            </div>
                            <div class="form-group">
                                <label>Time</label>
                                <input type="time"
                                       name="appt_time"
                                       class="form-control"
                                       required>
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="pending">Pending</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="completed">completed</option>
                                    <option value="cancelled">cancelled</option>
                                </select>
                            </div>
                            <button type="submit"
                                    class="btn btn-primary">
                                Add Appointment
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
<?php require_once "../views/partials/footer.php"; ?>