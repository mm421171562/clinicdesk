<?php
require_once "auth.php";
checkRole("admin");
require_once "../models/DoctorModel.php";
$doctorModel = new DoctorModel();
$doctors = $doctorModel->getAll();
?>
<?php require_once "../views/partials/header.php"; ?>
<?php require_once "../views/partials/navbar.php"; ?>
<div class="wrapper">
    <?php require_once "../views/partials/sidebar.php"; ?>
    <div class="content-wrapper">
        <?php require_once "../views/partials/alerts.php"; ?>
        <section class="content pt-3">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            Doctors List
                        </h3>
                        <div class="card-tools">
                            <a href="add_doctor.php"
                            class="btn btn-primary btn-sm">
                            Add Doctor
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Specialization</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($doctors as $doctor): ?>
                                <tr>
                                    <td><?= $doctor["id"] ?></td>
                                    <td><?= $doctor["name"] ?></td>
                                    <td><?= $doctor["specialization"] ?></td>
                                    <td>
                                    <a href="edit_doctor.php?id=<?= $doctor['id'] ?>"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>
                                    <a href="delete_doctor.php?id=<?= $doctor['id'] ?>" 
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