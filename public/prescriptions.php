<?php
require_once "auth.php";
checkRole("admin");
require_once "../models/PrescriptionModel.php";
$model = new PrescriptionModel();
$prescriptions = $model->getAll();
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
                            Prescriptions List
                        </h3>
                        <div class="card-tools">
                            <a href="add_prescription.php"
                               class="btn btn-primary btn-sm">
                                Add Prescription
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Date</th>
                                    <th>Diagnosis</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach($prescriptions as $prescription): ?>
                                <tr>
                                    <td><?= $prescription["id"] ?></td>
                                    <td><?= $prescription["patient_name"] ?></td>
                                    <td><?= $prescription["doctor_name"] ?></td>
                                    <td><?= $prescription["appt_date"] ?></td>
                                    <td><?= $prescription["diagnosis"] ?></td>
                                    <td>
                                        <a href="edit_prescription.php?id=<?= $prescription["id"] ?>"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                            </a>
                                            <a href="delete_prescription.php?id=<?= $prescription["id"] ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure?')">
                                            Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
<?php require_once "../views/partials/footer.php"; ?>