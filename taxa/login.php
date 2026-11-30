
<?php

require_once __DIR__ . "/includes/bootstrap.php";

$pageTitle = "Вхід адміністратора";
$error = "";

if (isAdmin()) {
    header("Location: admin.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!verifyCsrf($_POST["csrf_token"] ?? "")) {

        $error = "Помилка перевірки запиту.";

    } else {

        $username = trim($_POST["username"] ?? "");
        $password = $_POST["password"] ?? "";

        $admin = authenticateAdmin(
            $pdo,
            $username,
            $password
        );

        if ($admin) {

            session_regenerate_id(true);

            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_name"] = $admin["username"];

            header("Location: admin.php");
            exit;

        } else {

            $error = "Неправильний логін або пароль.";

        }
    }
}

include __DIR__ . "/includes/header.php";
?>

<div class="container">
    <div class="content">

        <?php include __DIR__ . "/includes/login-form.php"; ?>

    </div>
</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
