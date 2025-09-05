<?php
session_start();
// Caminhos corrigidos para acessar os arquivos fora da pasta 'balconista'
require_once '../conexao.php';
require_once '../auth.php';

// A linha original estava incorreta, a correção já está no seu contexto:
// if (isLoggedIn() && ($_SESSION['user_tipo'] === 'balconista' || $_SESSION['user_tipo'] === 'admin')) {

// A linha correta, que já está no seu contexto:
if (verificarLogin() && ($_SESSION['user_type'] === 'balconista' || $_SESSION['user_type'] === 'administrador')) {
    // Se já estiver logado como balconista ou administrador, redireciona para o dashboard apropriado
    redirectByUserType();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // O seu formulário HTML usa 'username', mas o auth.php espera um 'email'
    $email = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    // Agora o fazerLogin() do auth.php receberá o e-mail do campo 'username'
    if (fazerLogin($email, $password)) {
        // Após o login bem-sucedido, verificar o tipo de usuário e redirecionar
        if ($_SESSION['user_type'] === 'balconista' || $_SESSION['user_type'] === 'administrador') {
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Acesso permitido apenas para balconistas e administradores';
            logout();
        }
    } else {
        $error = 'Usuário ou senha incorretos';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Balconista</title>
    <style>
        /* ... (estilos CSS) ... */
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login Balconista</h2>
        
        <?php if (!empty($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="post" action="">
            <div class="form-group">
                <label for="username">Usuário:</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Senha:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit">Entrar</button>
        </form>
    </div>
</body>
</html>