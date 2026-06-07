<?php
require_once "auth.php";
require_once "../core/CSRF.php";
checkRole("admin");
require_once "../models/UserModel.php";
$userModel = new UserModel();
$id = (int)($_GET["id"] ?? 0);
$user = $userModel->findById($id);
if (!$user) {
    header("Location: users.php");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!CSRF::validateToken($_POST["csrf_token"] ?? "")) {
        $_SESSION["flash"] = [
            "type" => "danger",
            "message" => "Invalid CSRF Token"
        ];
        header("Location: edit_user.php?id=" . $id);
        exit;
    }
    $data = [
        "name" => $_POST["name"],
        "phone" => $_POST["phone"]
    ];
    $userModel->update($id, $data);
    $_SESSION["flash"] = [
        "type" => "success",
        "message" => "User updated successfully"
    ];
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
                        <h3 class="card-title">Edit User</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input 
                                type="hidden" 
                                name="csrf_token" 
                                value="<?= CSRF::generateToken(); ?>">
                            <div class="form-group">
                                <label>Name</label>
                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    value="<?= $user["name"] ?>"
                                    required>
                            </div>
                            <div class="form-group">
                                <label>Phone</label>
                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control"
                                    value="<?= $user["phone"] ?>">
                            </div>
                            <button
                                type="submit"
                                class="btn btn-primary">
                                Update User
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
<?php require_once "../views/partials/footer.php"; ?>