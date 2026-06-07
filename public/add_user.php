<?php
require_once "auth.php";
require_once "../core/CSRF.php";
checkRole("admin");
require_once "../models/UserModel.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
     if (!CSRF::validateToken($_POST["csrf_token"] ?? "")) {
        $_SESSION["flash"] = [
            "type" => "danger",
            "message" => "Invalid CSRF Token"];
            header("Location: add_user.php");
            exit;
     }
    $userModel = new UserModel();
    $data = [
        "name" => $_POST["name"],
        "email" => $_POST["email"],
        "password" => $_POST["password"],
        "role" => $_POST["role"],
        "phone" => $_POST["phone"]
    ];
    $userModel->create($data);
    $_SESSION["flash"] = [
    "type" => "success",
    "message" => "User added successfully"];
    header("Location: users.php");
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
                            <h3 class="card-title">Add User</h3>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= CSRF::generateToken() ?>">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Phone</label>
                                    <input type="text" name="phone" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Role</label>
                                    <select name="role" class="form-control">
                                        <option value="patient">Patient</option>
                                        <option value="doctor">Doctor</option>
                                        <option value="admin">Admin</option>
                                </select>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                Add User
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            /section>
        </div>
</div>
<?php require_once "../views/partials/footer.php"; ?>