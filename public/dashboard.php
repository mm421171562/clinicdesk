<?php
require_once "auth.php";
checkRole("admin");
require_once "../models/DashboardModel.php";
$dashboardModel = new DashboardModel();
$stats = $dashboardModel->getStats();
require_once "../views/partials/header.php";
require_once "../views/partials/navbar.php";
?>
<div class="wrapper">
    <?php require_once "../views/partials/alerts.php"; ?>
    <?php require_once "../views/partials/sidebar.php"; ?>
    <div class="content-wrapper">
        <section class="content pt-3">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-body">
                        <h1 class="mb-2">ClinicDesk Dashboard</h1>
                            <p class="text-muted">
                                Manage Users, Doctors, Appointments and Reports
                            </p>
                        <hr>
                        <div class="row">
                            <div class="col-lg-3 col-6">
                                <a href="users.php" style="text-decoration:none;color:white;">
                                    <div class="small-box bg-info">
                                        <div class="inner">
                                            <h3><?= $stats["users"] ?></h3>
                                            <p>Users</p>
                                            <div class="icon">
                                                <i class="fas fa-users"></i>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-3 col-6">
                                <a href="doctors.php" style="text-decoration:none;color:white;">
                                    <div class="small-box bg-success">
                                        <div class="inner">
                                            <h3><?= $stats["doctors"] ?></h3>
                                            <p>Doctors</p>
                                            <div class="icon">
                                                <i class="fas fa-user-md"></i>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-3 col-6">
                                <a href="appointments.php" style="text-decoration:none;color:white;">
                                    <div class="small-box bg-warning">
                                        <div class="inner">
                                            <h3><?= $stats["appointments"] ?></h3>
                                            <p>Appointments</p>
                                            <div class="icon">
                                                <i class="fas fa-calendar-check"></i>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-3 col-6">
                                <a href="specializations.php" style="text-decoration:none;color:white;">
                                    <div class="small-box bg-danger">
                                        <div class="inner">
                                            <h3><?= $stats["specializations"] ?></h3>
                                            <p>Specializations</p>
                                            <div class="icon">
                                                <i class="fas fa-stethoscope"></i>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
<?php require_once "../views/partials/footer.php"; ?>