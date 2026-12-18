<?php
session_start();

$conn = new mysqli("localhost", "root", "", "explore_kurdistan");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Make a secret token and keep it in the session
function csrf_token() {
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

// Check the token that came from the form
function csrf_ok() {
    return isset($_POST["csrf"], $_SESSION["csrf"])
        && hash_equals($_SESSION["csrf"], $_POST["csrf"]);
}