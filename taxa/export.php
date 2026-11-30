
<?php

session_start();

require_once __DIR__ . "/includes/db.php";

// Перевірка авторизації
if (!isset($_SESSION["admin_id"])) {
    http_response_code(403);
    exit("Доступ заборонено. Увійдіть як адміністратор.");
}

// Отримання всіх відповідей
$stmt = $pdo->query(
    "SELECT * FROM responses ORDER BY created_at DESC"
);

$rows = $stmt->fetchAll();

// Заголовки CSV-файлу
header("Content-Type: text/csv; charset=UTF-8");
header('Content-Disposition: attachment; filename="taxa_responses.csv"');

// Створення вихідного потоку
$output = fopen("php://output", "w");

// BOM для коректного відображення української мови в Excel
fwrite($output, "\xEF\xBB\xBF");

// Заголовки таблиці
fputcsv($output, [
    "ID",
    "Ім'я",
    "Email",
    "Питання 1",
    "Питання 2",
    "Питання 3",
    "Питання 4",
    "Дата"
], ";");

// Запис відповідей
foreach ($rows as $row) {

    fputcsv($output, [
        $row["id"],
        $row["name"],
        $row["email"],
        $row["q1"],
        $row["q2"],
        $row["q3"],
        $row["q4"],
        $row["created_at"]
    ], ";");
}

fclose($output);
exit;
