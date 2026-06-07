<?php
require_once "auth.php";
checkRole("admin");
require_once "../models/SpecializationModel.php";
$specializationModel = new SpecializationModel();
$specializations = $specializationModel->getAll();
?>
<?php require_once "../views/partials/header.php"; ?>
<?php require_once "../views/partials/navbar.php"; ?>
<div class="wrapper">
    <?php require_once "../views/partials/sidebar.php"; ?>
    <div class="content-wrapper">
        <section class="content pt-3">
            <div class="container-fluid">
                <?php require_once "../views/partials/alerts.php"; ?>
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            Specializations List
                        </h3>
                        <div class="card-tools">
                            <a href="add_specialization.php"
                            class="btn btn-primary btn-sm">
                            Add Specialization
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($specializations as $specialization): ?>
                                <tr>
                                    <td><?= $specialization["id"] ?></td>
                                    <td><?= $specialization["name"] ?></td>
                                    <td>
                                        <a href="edit_specialization.php?id=<?= $specialization["id"] ?>"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                        </a>
                                        <a href="delete_specialization.php?id=<?= $specialization["id"] ?>"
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