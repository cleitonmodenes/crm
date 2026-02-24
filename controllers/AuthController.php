<?php

class AuthController {
    public function criaruser() {
    global $pdo; // Usa a conexão PDO definida no escopo global

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Obtém os dados do formulário de forma segura
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        // Validação simples: verifica se os campos estão preenchidos
        if (empty($username) || empty($password)) {
            $error = "Por favor, preencha todos os campos.";
        } else {
            // Verifica se o nome de usuário já existe no banco de dados
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user) {
                $error = "Nome de usuário já cadastrado.";
            } else {
                // Criptografa a senha com segurança
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // Insere o novo usuário no banco de dados
                $insertStmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
                if ($insertStmt->execute([$username, $hashedPassword])) {
                    // Se inserção for bem-sucedida, inicia a sessão do usuário
                    $_SESSION['user_id'] = $pdo->lastInsertId();
                    $_SESSION['username'] = $username;

                    // Redireciona para o dashboard
                    header('Location: /dashboard');
                    exit();
                } else {
                    $error = "Erro ao criar conta. Tente novamente.";
                }
            }
        }
    }
    $pageTitle = "Novo Usuário";
    include __DIR__ . '/../views/criaruser.php';
}
    public function login() {
        global $pdo; // Access the PDO connection

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Obtém os dados do formulário de forma segura
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? ''; // senha original digitada

            // Validação básica
            if (empty($username) || empty($password)) {
                $error = "Por favor, preencha todos os campos.";
            } else {
                // Consulta usuário no banco
                $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
                $stmt->execute([$username]);
                $user = $stmt->fetch();

            // Verifica se usuário existe e se a senha está correta
                if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: /dashboard');
                exit();
                } else {
                    $error = "Usuário ou SENHA incorretos.";
                }
            }
        }
        $pageTitle = "Login";
        include __DIR__ . '/../views/login.php';
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: /home');
        exit();
    }
}

?>