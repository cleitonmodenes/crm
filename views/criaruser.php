<?php include __DIR__ . '/../includes/header.php'; ?>

<h2>Novo Usuário</h2>

<?php if (isset($error)): ?>
    <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form action="/novouser" method="POST">
    <div>
        <label for="username">Usuário:</label>
        <input type="text" id="username" name="username" required>
    </div>
    <div>
        <label for="password">Senha:</label>
        <input type="password" id="password" name="password" required>
    </div>
    <div>
        <button type="submit">Criar</button>
    </div>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
