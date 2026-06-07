<?php
session_start();
class Auth{
    public static function login($user) {
        $_SESSION["user"] = [
            "id" => $user["id"],
            "name" =>$user["name"],
            "role" =>$user["role"],
        ];
        session_regenerate_id(true);
    }
    public static function logout() {
        session_unset();
        session_destroy();

    }
    public static function check(){
        return isset($_SESSION["user"]);

    }
    public static function user() {
        return $_SESSION["user"] ?? null;

    }
    public static function role() {
        return $_SESSION["user"]["role"] ?? null;
    }
}