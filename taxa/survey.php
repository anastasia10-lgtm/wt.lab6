
<?php

require_once __DIR__ . "/includes/bootstrap.php";

$pageTitle = "Опитування про такс";

$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!verifyCsrf($_POST["csrf_token"] ?? "")) {
        $errors[] = "Помилка перевірки запиту. Оновіть сторінку.";
    } else {

        $data = [
            "name" => trim($_POST["name"] ?? ""),
            "email" => trim($_POST["email"] ?? ""),
            "q1" => $_POST["q1"] ?? "",
            "q2" => $_POST["q2"] ?? "",
            "q3" => $_POST["q3"] ?? "",
            "q4" => trim($_POST["q4"] ?? "")
        ];

        $errors = validateSurvey($data);

        if (empty($errors)) {
            saveSurveyResponse($pdo, $data);

            header("Location: survey.php?success=1");
            exit;
        }
    }
}

if (isset($_GET["success"])) {
    $success = true;
}

include __DIR__ . "/includes/header.php";
?>

<div class="container">
    <div class="content">

        <?php if ($success): ?>

            <h2>Дякуємо за участь!</h2>
            <p>Вашу відповідь успішно збережено.</p>
            <p>Дата та час: <?php echo date("d.m.Y H:i:s"); ?></p>

        <?php else: ?>

            <?php include __DIR__ . "/includes/survey-form.php"; ?>

        <?php endif; ?>

    </div>
</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
