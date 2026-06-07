<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION["user"]["role"] != "doctor") {
    header("Location: dashboard.php");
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
                    <div class="card-body">
                        <h1>
                            Welcome 
                            <?= $_SESSION["user"]["name"] ?>
                        </h1>
                        <h4>
                            Doctor Dashboard
                        </h4>
                        <hr>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="small-box bg-success">
                                    <div class="inner">
                                        <h3>Appointments</h3>
                                        <p>Manage Your Appointments</p>
                                    </div>
                                    <a href="appointments.php"
                                    class="small-box-footer">
                                        View Appointments
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
<?php require_once "../views/partials/footer.php"; ?>