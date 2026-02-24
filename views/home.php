<?php include __DIR__ . '/../includes/header.php'; ?>

<h1>Bem-vindo à Home!</h1>
<p>Esta é a página inicial do seu sistema PHP.</p>

<?php if (isset($_SESSION['user_id'])): ?>
    <p>Olá, <?php echo htmlspecialchars($_SESSION['username']); ?>! <a href="/logout">Sair</a></p>
    <p><a href="/dashboard">Ir para o Painel</a></p>
<?php else: ?>
    <p><a href="/login">Fazer Login</a></p>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>