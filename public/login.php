<?php
require_once "../controllers/AuthController.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $authController =
    new AuthController();
    $authController->login();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta
    name="viewport"content="width=device-width,initial-scale=1.0">
    <title>ClinicDesk Login</title>
    <link rel="stylesheet"
    href="/clinicdesk/public/assets/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet"
    href="/clinicdesk/public/assets/dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page">
    <?php require_once "../views/partials/alerts.php"; ?>
<div class="login-box">
    <div class="login-logo">
        <b>ClinicDesk</b>
    </div>

    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">
                Sign in to start session
            </p>
            <form method="POST">
                <div class="input-group mb-3">
                    <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Email">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>
                </div>
                <div class="input-group mb-3">
                    <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Password">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>
                <button
                type="submit"
                class="btn btn-primary btn-block">
                    Login
                </button>
            </form>
        </div>
    </div>
</div>
<script src="/clinicdesk/public/assets/plugins/jquery/jquery.min.js"></script>
<script src="/clinicdesk/public/assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/clinicdesk/public/assets/dist/js/adminlte.min.js"></script>
</body>
</html>