<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/helpers.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") go("home.php");
check_csrf();
session_unset(); session_destroy();
go("login.php");
