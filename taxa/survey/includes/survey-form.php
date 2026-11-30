
<h2>Опитування про породу такса</h2>

<?php if (!empty($errors)): ?>
    <div class="error">
        <?php foreach ($errors as $error): ?>
            <p><?php echo h($error); ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="survey.php">

    <input type="hidden" name="csrf_token"
           value="<?php echo h(csrfToken()); ?>">

    <label>Ваше ім'я:</label><br>
    <input type="text" name="name" maxlength="100" required><br><br>

    <label>Ваш Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>1. Чи подобаються вам такси?</label><br>
    <input type="radio" name="q1" value="Так" required> Так<br>
    <input type="radio" name="q1" value="Ні"> Ні<br>
    <input type="radio" name="q1" value="Не знаю"> Не знаю<br><br>

    <label>2. Який тип шерсті вам подобається?</label><br>
    <select name="q2" required>
        <option value="">Оберіть відповідь</option>
        <option value="Гладкошерста">Гладкошерста</option>
        <option value="Довгошерста">Довгошерста</option>
        <option value="Жорсткошерста">Жорсткошерста</option>
    </select><br><br>

    <label>3. Як часто потрібно вигулювати таксу?</label><br>
    <select name="q3" required>
        <option value="">Оберіть відповідь</option>
        <option value="Щодня">Щодня</option>
        <option value="Кілька разів на тиждень">Кілька разів на тиждень</option>
        <option value="Рідко">Рідко</option>
    </select><br><br>

    <label>4. Чому вам подобається ця порода?</label><br>
    <textarea name="q4" rows="4" maxlength="2000" required></textarea><br><br>

    <button type="submit">Надіслати відповіді</button>

</form>
