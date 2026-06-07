<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
require_once "../models/AppointmentModel.php";
require_once "../models/DoctorModel.php";
$doctorModel = new DoctorModel();
$doctors = $doctorModel->getAll();
$appointmentModel = new AppointmentModel();
$user = $_SESSION["user"];
$patient = null;
$doctor = $_GET["doctor"] ?? null;
$status = $_GET["status"] ?? null;
$date = $_GET["date"] ?? null;
if ($user["role"] == "doctor") {
    $doctor = $user["name"];
}
if ($user["role"] == "patient") {
    $patient = $user["name"];
}
$page = $_GET["page"] ?? 1;
$limit = 5;
$offset = ($page - 1) * $limit;
$appointments = $appointmentModel->getAll($status, $doctor, $date, $limit, $offset, $patient);
$totalAppointments = $appointmentModel->countAppointments();
$totalPages = ceil(
    $totalAppointments / $limit
);
require_once "../views/partials/header.php";
require_once "../views/partials/navbar.php";
?>
<div class="wrapper">
    <?php require_once "../views/partials/sidebar.php"; ?>
    <div class="content-wrapper">
        <section class="content pt-3">
            <div class="container-fluid">
                <?php require_once "../views/partials/alerts.php"; ?>
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            Appointments List
                        </h3>
                        <div class="card-tools">
                            <?php if (in_array($_SESSION["user"]["role"], ["admin", "patient"])): ?>
                                <a href="add_appointment.php" class="btn btn-primary">
                                    Add Appointment
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="GET" class="mb-3">
                            <select name="status" class="form-control">
                                <option value="">All Statuses</option>
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                            <br>
                            <?php if($_SESSION["user"]["role"] == "admin"): ?>
                            <select name="doctor" class="form-control">
                                <option value="">All Doctors</option>
                                <?php foreach($doctors as $doctor): ?>
                                    <option value="<?= $doctor["name"] ?>">
                                        <?= $doctor["name"] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <br>
                            <?php endif; ?>
                                <input
                                type="date"
                                name="date"
                                class="form-control"
                                value="<?= $_GET['date'] ?? '' ?>">
                            <br>
                            <button type="submit" class="btn btn-primary">
                                Filter
                            </button>
                        </form>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Doctor Notes</th>
                                    <?php if ($_SESSION["user"]["role"] != "patient"): ?>
                                    <th>Actions</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($appointments as $appointment): ?>
                                <tr>
                                    <td><?= $appointment["id"] ?></td>
                                    <td><?= $appointment["patient_name"] ?></td>
                                    <td><?= $appointment["doctor_name"] ?></td>
                                    <td><?= $appointment["appt_date"] ?></td>
                                    <td>
                                        <?php
                                        $statusClass = "badge-warning";
                                        if ($appointment["status"] == "confirmed") {
                                            $statusClass = "badge-info";
                                        }
                                        if ($appointment["status"] == "completed") {
                                            $statusClass = "badge-success";
                                        }
                                        if ($appointment["status"] == "cancelled") {
                                            $statusClass = "badge-danger";
                                        }
                                        ?>
                                        <span class="badge <?= $statusClass ?>">
                                            <?= $appointment["status"] ?>
                                        </span>
                                    </td>

                                    <td><?= $appointment["doctor_notes"] ?></td>
                                    <?php if ($_SESSION["user"]["role"] != "patient"): ?>
                                    <td>
                                        <?php if ($_SESSION["user"]["role"] == "admin"): ?>
                                            <a href="edit_appointment.php?id=<?= $appointment["id"] ?>"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                            </a>
                                            <a href="delete_appointment.php?id=<?= $appointment["id"] ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure?')">
                                            Delete
                                            </a>
                                        <?php elseif ($_SESSION["user"]["role"] == "doctor"): ?>
                                            <a href="edit_appointment.php?id=<?= $appointment["id"] ?>"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div class="mt-3">
                            <?php for($i = 1; $i <= $totalPages; $i++): ?>
                            <a
                            href="?page=<?= $i ?>"
                            class="btn btn-sm <?= ($i == $page) ? 'btn-primary' : 'btn-secondary' ?>"
                            >
                            <?= $i ?>
                            </a>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
<?php require_once "../views/partials/footer.php"; ?>