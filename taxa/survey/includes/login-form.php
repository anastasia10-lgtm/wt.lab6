<h2>Вхід адміністратора</h2>

<?php if (!empty($error)): ?>
    <p style="color:red;"><?php echo h($error); ?></p>
<?php endif; ?>

<form method="POST" action="login.php">

    <input type="hidden" name="csrf_token"
           value="<?php echo h(csrfToken()); ?>">

    <label>Логін:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Пароль:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Увійти</button>

</form>