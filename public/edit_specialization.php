<?php
require_once "auth.php";
checkRole("admin");
require_once "../core/CSRF.php";
require_once "../models/SpecializationModel.php";
$model = new SpecializationModel();
$id = $_GET["id"];
$specialization = $model->findById($id);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!CSRF::validateToken($_POST["csrf_token"] ?? "")) {
        $_SESSION["flash"] = [
            "type" => "danger",
            "message" => "Invalid CSRF Token"
        ];
        header("Location: edit_specialization.php?id=" . $id);
        exit;
    }
    $model->update(
        $id,
        $_POST["name"]
    );
    $_SESSION["flash"] = [
    "type" => "success",
    "message" => "Specialization updated successfully"];
    header("Location: specializations.php");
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
                        <div  class="card-header">
                            <h3 class="card-title">
                                Edit Specialization
                            </h3>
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
                                        value="<?= $specialization["name"] ?>"
                                        required>
                                </div>
                                <button
                                    type="submit"
                                    class="btn btn-primary">
                                    Update
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>
</div>
<?php require_once "../views/partials/footer.php"; ?>