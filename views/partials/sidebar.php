<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link">
        <span class="brand-text font-weight-light">
            ClinicDesk
        </span>
    </a>
    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column">
                <?php
                if ($_SESSION["user"]["role"] == "doctor") {
                    $dashboardLink = "doctor_dashboard.php";
                } elseif ($_SESSION["user"]["role"] == "patient") {
                    $dashboardLink = "patient_dashboard.php";
                } else {
                    $dashboardLink = "dashboard.php";
                }
                ?>

                <li class="nav-item">
                    <a href="<?= $dashboardLink ?>" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <?php if($_SESSION["user"]["role"] == "admin"): ?>
                <li class="nav-item">
                    <a href="doctors.php" class="nav-link">
                        <i class="nav-icon fas fa-user-md"></i>
                        <p>Doctors</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="users.php" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Users</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="specializations.php" class="nav-link">
                        <i class="nav-icon fas fa-list"></i>
                        <p>Specializations</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="appointments.php" class="nav-link">
                        <i class="nav-icon fas fa-calendar"></i>
                        <p>Appointments</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="prescriptions.php" class="nav-link">
                        <i class="nav-icon fas fa-file-medical"></i>
                        <p>Prescriptions</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="reports.php" class="nav-link">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>Reports</p>
                    </a>
                </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a href="logout.php" class="nav-link">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>