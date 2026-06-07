<?php
require_once "auth.php";
checkRole("admin");
require_once "../models/DoctorModel.php";
$doctorModel = new DoctorModel();
$doctors = $doctorModel->getAll();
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
                            <h3 class="card-title">
                                Reports
                            </h3>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="export_report.php">
                                <div class="form-group">
                                    <label>Doctor</label>
                                        <select
                                            name="doctor"
                                            class="form-control"
                                            >
                                            <?php foreach($doctors as $doctor): ?>
                                                <option value="<?= $doctor["id"] ?>">
                                                <?= $doctor["name"] ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                </div>
                                <br>
                                <div class="form-group">
                                    <label>Date From</label>
                                        <input
                                        type="date"
                                        name="from"
                                        class="form-control"
                                        >
                                </div>
                                <br>
                                <div class="form-group">
                                    <label>Date To</label>
                                        <input
                                        type="date"
                                        name="to"
                                        class="form-control"
                                        >
                                </div>
                                <br>
                                    <button
                                    type="submit"
                                    class="btn btn-success">
                                    Export CSV
                                    </button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>
</div>
<?php require_once "../views/partials/footer.php"; ?>