<?php
// acesso_negado.php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acesso Negado - Império das Bebidas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #000814 0%, #001d3d 100%);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            padding: 40px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }
        .icon {
            font-size: 4rem;
            color: #FFC300;
            margin-bottom: 20px;
        }
        h1 {
            color: #FFC300;
            margin-bottom: 20px;
        }
        .button {
            background-color: #FFC300;
            color: #000814;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            margin-top: 20px;
            transition: all 0.3s;
        }
        .button:hover {
            background-color: #FF8E00;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon">
            <i class="fas fa-ban"></i>
        </div>
        <h1>Acesso Negado</h1>
        <p>Você não tem permissão para acessar esta página.</p>
        <p>Seu tipo de usuário: <strong><?php echo $_SESSION['user_type'] ?? 'Não logado'; ?></strong></p>
        <a href="index.php" class="button">
            <i class="fas fa-home"></i> Voltar para o Início
        </a>
    </div>
</body>
</html>