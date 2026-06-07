<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
function checkRole($role)
{
    if ($_SESSION["user"]["role"] != $role) {
        header("Location: login.php");
        exit;
    }
}