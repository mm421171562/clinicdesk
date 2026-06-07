<?php
class CSRF {
    public static function generateToken() {
        $token = bin2hex(random_bytes(32));
        $_SESSION["csrf_token"] = $token;
        return $token;
    }
    public static function validateToken($token) {
        if (!isset($_SESSION["csrf_token"])) {
            return false;
        }
        return hash_equals(
            $_SESSION["csrf_token"],
            $token
        );
    }
}