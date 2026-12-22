<?php
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8"); }
function csrf_token() {
    if (empty($_SESSION["csrf_token"])) $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    return $_SESSION["csrf_token"];
}
function check_csrf() {
    $token = $_POST["csrf_token"] ?? "";
    if (!is_string($token) || empty($_SESSION["csrf_token"]) || !hash_equals($_SESSION["csrf_token"], $token)) {
        http_response_code(403); exit("Invalid CSRF token.");
    }
}
function is_staff() { return in_array($_SESSION["role"] ?? "", ["admin", "librarian", "libririan"], true); }
function require_staff() {
    if (!is_staff()) { $_SESSION["access_error"] = "Access denied."; header("Location: home.php"); exit; }
}
function flash($key, $message) { $_SESSION[$key] = $message; }
function go($page) { header("Location: " . $page); exit; }
