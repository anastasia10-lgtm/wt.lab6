<?php

require_once __DIR__ . "/includes/bootstrap.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Метод не дозволений.");
}

if (!verifyCsrf($_POST["csrf_token"] ?? "")) {
    http_response_code(403);
    exit("Помилка перевірки запиту.");
}

$_SESSION = [];

session_destroy();

header("Location: login.php");
exit;