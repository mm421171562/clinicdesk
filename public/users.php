<?php
require_once "auth.php";
checkRole("admin");
require_once "../models/UserModel.php";
$userModel = new UserModel();
$page = $_GET["page"] ?? 1;
$limit = 5;
$offset = ($page - 1) * $limit;
$users = $userModel->getUsersPaginated(
    $limit,
    $offset
);
$totalUsers = $userModel->countUsers();
$totalPages = ceil(
    $totalUsers / $limit
);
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
                            <h3 class="card-title">Users List</h3>
                                <div   div class="card-tools">
                                    <a href="add_user.php" class="btn btn-primary btn-sm">
                                    Add User</a>
                                </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                            <tbody>
                                <?php foreach($users as $user): ?>
                                    <tr>
                                        <td><?= $user["id"] ?></td>
                                        <td><?= $user["name"] ?></td>
                                        <td><?= $user["email"] ?></td>
                                        <td><?= $user["role"] ?></td>
                                        <td>
                                            <?php if($user["is_active"] == 1): ?>
                                                <span class="badge badge-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="edit_user.php?id=<?= $user["id"] ?>"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                            </a>
                                            <a href="toggle_user.php?id=<?= $user["id"] ?>"
                                            class="btn btn-secondary btn-sm">
                                                <?= $user["is_active"] ? "Deactivate" : "Activate" ?>
                                            </a>
                                            <a href="delete_user.php?id=<?= $user['id'] ?>" 
                                                class="btn btn-danger btn-sm" 
                                                onclick="return confirm('Are you sure?')">
                                                Delete
                                            </a>
                                        </td>
                            <?php endforeach; ?>
                            </tbody>
                            </table>
                            <div class="mt-3">
                                <?php for($i = 1; $i <= $totalPages; $i++): ?>
                                <a
                                href="?page=<?= $i ?>"
                                class="btn btn-sm <?= ($i == $page) ? 'btn-primary' : 'btn-secondary' ?>"
                                >
                                <?= $i ?>
                                </a>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
</div>
<?php require_once "../views/partials/footer.php"; ?>