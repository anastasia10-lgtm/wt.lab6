
<?php

require_once __DIR__ . "/includes/bootstrap.php";

$message = "";

$count = (int)$pdo->query(
    "SELECT COUNT(*) FROM admins"
)->fetchColumn();

if ($_SERVER["REQUEST_METHOD"] === "POST" && $count === 0) {

    if (!verifyCsrf($_POST["csrf_token"] ?? "")) {
        $message = "Помилка перевірки запиту.";
    } else {

        $username = trim($_POST["username"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($username === "" || strlen($password) < 8) {

            $message = "Введіть логін та пароль від 8 символів.";

        } else {

            $hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $pdo->prepare(
                "INSERT INTO admins (username, password_hash)
                 VALUES (:username, :password)"
            );

            $stmt->execute([
                ":username" => $username,
                ":password" => $hash
            ]);

            $message = "Адміністратора створено.";
            $count = 1;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Створення адміністратора</title>
</head>
<body>

<h2>Створення адміністратора</h2>

<p><?php echo h($message); ?></p>

<?php if ($count === 0): ?>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?php echo h(csrfToken()); ?>">

        <label>Логін:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Пароль:</label><br>
        <input type="password" name="password"
               minlength="8" required><br><br>

        <button type="submit">Створити адміністратора</button>

    </form>

<?php else: ?>

    <p>Обліковий запис адміністратора вже створений.</p>

<?php endif; ?>

</body>
</html>
