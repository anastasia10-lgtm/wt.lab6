
<?php

// Безпечне виведення тексту
function h($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        "UTF-8"
    );
}

// Створення захисного токена
function csrfToken() {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(
            random_bytes(32)
        );
    }

    return $_SESSION["csrf_token"];
}

// Перевірка захисного токена
function verifyCsrf($token) {
    return isset($_SESSION["csrf_token"]) &&
        is_string($token) &&
        hash_equals($_SESSION["csrf_token"], $token);
}

// Перевірка відповідей анкети
function validateSurvey($data) {

    $errors = [];

    if (
        trim($data["name"]) === "" ||
        strlen($data["name"]) > 100
    ) {
        $errors[] = "Перевірте ім'я.";
    }

    if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Некоректна електронна пошта.";
    }

    if (!in_array($data["q1"], ["Так", "Ні", "Не знаю"], true)) {
        $errors[] = "Некоректна відповідь на питання 1.";
    }

    if (!in_array($data["q2"], [
        "Гладкошерста",
        "Довгошерста",
        "Жорсткошерста"
    ], true)) {
        $errors[] = "Некоректна відповідь на питання 2.";
    }

    if (!in_array($data["q3"], [
        "Щодня",
        "Кілька разів на тиждень",
        "Рідко"
    ], true)) {
        $errors[] = "Некоректна відповідь на питання 3.";
    }

    if (trim($data["q4"]) === "" || strlen($data["q4"]) > 2000) {
        $errors[] = "Заповніть четверте питання.";
    }

    return $errors;
}

// Збереження відповіді в MySQL
function saveSurveyResponse($pdo, $data) {

    $sql = "INSERT INTO responses
        (name, email, q1, q2, q3, q4)
        VALUES
        (:name, :email, :q1, :q2, :q3, :q4)";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ":name" => $data["name"],
        ":email" => $data["email"],
        ":q1" => $data["q1"],
        ":q2" => $data["q2"],
        ":q3" => $data["q3"],
        ":q4" => $data["q4"]
    ]);
}

// Отримання всіх відповідей
function getAllResponses($pdo) {

    $stmt = $pdo->query(
        "SELECT * FROM responses ORDER BY created_at DESC"
    );

    return $stmt->fetchAll();
}

// Видалення відповіді
function deleteResponse($pdo, $id) {

    $stmt = $pdo->prepare(
        "DELETE FROM responses WHERE id = :id"
    );

    return $stmt->execute([
        ":id" => $id
    ]);
}

// Перевірка адміністратора
function isAdmin() {
    return isset($_SESSION["admin_id"]);
}

// Перевірка логіна і пароля
function authenticateAdmin($pdo, $username, $password) {

    $stmt = $pdo->prepare(
        "SELECT * FROM admins WHERE username = :username"
    );

    $stmt->execute([
        ":username" => $username
    ]);

    $admin = $stmt->fetch();

    if ($admin && password_verify(
        $password,
        $admin["password_hash"]
    )) {
        return $admin;
    }

    return false;
}
