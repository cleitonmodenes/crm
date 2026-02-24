<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Meu Sistema PHP'; ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="/home">Home</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="/dashboard">Painel</a></li>
                    <li><a href="/logout">Sair</a></li>
                <?php else: ?>
                    <li><a href="/login">Login</a></li>
                    <li><a href="/novouser">Novo Usuário</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    <main>