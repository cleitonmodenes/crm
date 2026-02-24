<?php include __DIR__ . '/../includes/header.php'; ?>

<h2>Login</h2>

<?php if (isset($error)): ?>
    <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form action="/login" method="POST">
    <div>
        <label for="username">Usuário:</label>
        <input type="text" id="username" name="username" required>
    </div>
    <div>
        <label for="password">Senha:</label>
        <input type="password" id="password" name="password" required>
    </div>
    <div>
        <button type="submit">Entrar</button>
    </div>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
