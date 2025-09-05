<?php
// login.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'auth.php';

// Verifica se o usuário já está logado e redireciona conforme o tipo
if (verificarLogin()) {
    redirectByUserType();
}

// Processamento do formulário de login
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    if (empty($email) || empty($senha)) {
        $error = 'Por favor, preencha todos os campos.';
    } else {
        if (fazerLogin($email, $senha)) {
            // Login bem-sucedido - redireciona conforme o tipo de usuário
            redirectByUserType();
        } else {
            $error = 'E-mail ou senha incorretos.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Império das Bebidas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --dark: #000814;
            --primary: #FFC300;
            --light: #FFF8E0;
            --secondary: #FF8E00;
            --gray: #7D7D7D;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--light);
            color: var(--dark);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* Header */
        header {
            background-color: var(--dark);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }

        .logo a {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
        }

        .logo span {
            color: var(--light);
        }

        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin-left: 25px;
        }

        nav ul li a {
            text-decoration: none;
            color: var(--light);
            font-weight: 500;
            transition: color 0.3s;
        }

        nav ul li a:hover {
            color: var(--primary);
        }

        .button {
            background-color: var(--primary);
            color: var(--dark);
            padding: 10px 20px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }

        .button:hover {
            background-color: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Login Page Styles */
        .login-page {
            padding: 60px 0;
            flex: 1;
            display: flex;
            align-items: center;
        }

        .login-container {
            max-width: 500px;
            margin: 0 auto;
            width: 100%;
        }

        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .login-header h1 {
            font-size: 2.5rem;
            color: var(--dark);
            margin-bottom: 15px;
        }

        .login-header h1 span {
            color: var(--primary);
        }

        .login-header p {
            font-size: 1.1rem;
            color: var(--dark);
            opacity: 0.9;
        }

        .login-form {
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-group input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 195, 0, 0.2);
        }

        .form-actions {
            margin-top: 30px;
            text-align: center;
        }

        .form-actions button {
            background-color: var(--primary);
            color: var(--dark);
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
            max-width: 250px;
        }

        .form-actions button:hover {
            background-color: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.95rem;
        }

        .register-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .error-message {
            background-color: #ffebee;
            color: #c62828;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Footer */
        footer {
            background-color: var(--dark);
            color: white;
            padding: 40px 0 20px;
        }

        .footer-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }

        .footer-logo a {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            margin-bottom: 15px;
            display: block;
        }

        .footer-logo span {
            color: var(--primary);
        }

        .footer-links h4 {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--primary);
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: white;
            text-decoration: none;
            font-size: 0.9rem;
            opacity: 0.8;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-links a:hover {
            opacity: 1;
            color: var(--primary);
        }

        .footer-links a i {
            color: var(--primary);
        }

        .footer-copyright {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 195, 0, 0.2);
            font-size: 0.9rem;
            opacity: 0.7;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                text-align: center;
            }

            nav ul {
                margin-top: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }

            nav ul li {
                margin: 5px 10px;
            }

            .login-header h1 {
                font-size: 2rem;
            }

            .footer-container {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .footer-links a {
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .login-header h1 {
                font-size: 1.8rem;
            }

            .login-header p {
                font-size: 1rem;
            }

            .login-form {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <!-- Cabeçalho -->
    <header>
        <div class="header-container container">
            <div class="logo">
                <a href="index.php">Império <span>Das</span> Bebidas</a>
            </div>
            <nav>
                <ul class="leftside">
                    <li><a href="index.php"><i class="fas fa-home"></i> Início</a></li>
                    <li><a href="carrinho.php"><i class="fas fa-shopping-cart"></i> Carrinho</a></li>
                    <li><a href="contato.php"><i class="fas fa-envelope"></i> Contato</a></li>
                </ul>
                <div class="rightside">
                        <i class="fas fa-user-plus"></i> Cadastrar
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Conteúdo Principal -->
    <div class="login-page">
        <div class="container">
            <div class="login-container">
                <!-- Cabeçalho da seção -->
                <div class="login-header">
                    <h1>Faça seu <span>login</span></h1>
                    <p>Acesse sua conta para fazer pedidos e acompanhar suas compras!</p>
                </div>

                <!-- Formulário de Login -->
                <form class="login-form" action="login.php" method="POST">
                    <?php if (!empty($error)): ?>
                        <div class="error-message">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" required placeholder="Digite seu e-mail" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="senha">Senha</label>
                        <input type="password" id="senha" name="senha" required placeholder="Digite sua senha">
                    </div>

                    <div class="form-actions">
                        <button type="submit">Entrar</button>
                    </div>

                    <div class="register-link">
                        Não tem uma conta? <a href="cadastrar.php">Cadastre-se</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Rodapé -->
    <footer>
        <div class="container">
            <div class="footer-container">
                <!-- Logo da loja -->
                <div class="footer-logo">
                    <a href="">Império <span>das</span> Bebidas</a>
                    <p>Sabor e qualidade em cada produto. Venha conhecer nossos diferenciais!</p>
                </div>

                <!-- Seção de Links Úteis -->
                <div class="footer-links">
                    <h4>Links Úteis</h4>
                    <ul>
                        <li><a href="sobre.php"><i class="fas fa-info-circle"></i> Sobre Nós</a></li>
                        <li><a href="politica-privacidade.php"><i class="fas fa-shield-alt"></i> Política de Privacidade</a></li>
                        <li><a href="termos.php"><i class="fas fa-file-contract"></i> Termos de Uso</a></li>
                        <li><a href="contato.php"><i class="fas fa-headset"></i> Fale Conosco</a></li>
                    </ul>
                </div>

                <!-- Seção de Redes Sociais -->
                <div class="footer-links">
                    <h4>Redes Sociais</h4>
                    <ul>
                        <li>
                            <a href="#"><i class="fab fa-instagram"></i> Instagram</a>
                        </li>
                        <li>
                            <a href="#"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                        </li>
                        <li>
                            <a href="#"><i class="fab fa-facebook-f"></i> Facebook</a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-copyright">
                <p>&copy; <?php echo date('Y'); ?> Império das Bebidas. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>
</body>
</html>