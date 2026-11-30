
<?php

require_once __DIR__ . "/includes/bootstrap.php";

$pageTitle = "Адміністративна панель";

// Перевірка авторизації
if (!isAdmin()) {
    header("Location: login.php");
    exit;
}

// Обробка видалення відповіді
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["delete_id"])) {

    if (!verifyCsrf($_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Помилка перевірки запиту.");
    }

    $id = filter_var(
        $_POST["delete_id"],
        FILTER_VALIDATE_INT
    );

    if ($id === false || $id <= 0) {
        http_response_code(400);
        exit("Некоректний номер відповіді.");
    }

    deleteResponse($pdo, $id);

    header("Location: admin.php");
    exit;
}

// Отримання відповідей
$responses = getAllResponses($pdo);

include __DIR__ . "/includes/header.php";
?>

<div class="container">
    <div class="content">

        <?php include __DIR__ . "/includes/admin-list.php"; ?>

    </div>
</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
