
<h2>Адміністративна панель</h2>

<p>
    Вітаємо,
    <strong><?php echo h($_SESSION["admin_name"]); ?></strong>!
</p>

<form method="POST" action="logout.php">
    <input type="hidden" name="csrf_token"
           value="<?php echo h(csrfToken()); ?>">
    <button type="submit">Вийти</button>
</form>

<p>
    <a href="export.php">Експортувати відповіді у CSV</a>
</p>

<h3>Відповіді користувачів</h3>

<?php if (empty($responses)): ?>

    <p>Поки що відповідей немає.</p>

<?php else: ?>

    <?php foreach ($responses as $response): ?>

        <div style="border:1px solid #ccc; padding:15px; margin:15px 0;">

            <h3>Відповідь №<?php echo h($response["id"]); ?></h3>

            <p>
                <strong>Ім'я:</strong>
                <?php echo h($response["name"]); ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?php echo h($response["email"]); ?>
            </p>

            <p>
                <strong>Питання 1:</strong>
                <?php echo h($response["q1"]); ?>
            </p>

            <p>
                <strong>Питання 2:</strong>
                <?php echo h($response["q2"]); ?>
            </p>

            <p>
                <strong>Питання 3:</strong>
                <?php echo h($response["q3"]); ?>
            </p>

            <p>
                <strong>Питання 4:</strong>
                <?php echo h($response["q4"]); ?>
            </p>

            <p>
                <strong>Дата:</strong>
                <?php echo h($response["created_at"]); ?>
            </p>

            <form method="POST" action="admin.php"
                  onsubmit="return confirm('Видалити цю відповідь?');">

                <input type="hidden" name="csrf_token"
                       value="<?php echo h(csrfToken()); ?>">

                <input type="hidden" name="delete_id"
                       value="<?php echo h($response["id"]); ?>">

                <button type="submit">Видалити відповідь</button>

            </form>

        </div>

    <?php endforeach; ?>

<?php endif; ?>
