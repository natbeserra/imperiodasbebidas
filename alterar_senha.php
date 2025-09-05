<?php
require_once 'auth.php';
requireClient();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $senha_atual = $_POST['senha_atual'] ?? '';
    $nova_senha = $_POST['nova_senha'] ?? '';
    $confirmar_senha = $_POST['confirmar_senha'] ?? '';
    
    $errors = [];
    
    if (empty($senha_atual) || empty($nova_senha) || empty($confirmar_senha)) {
        $errors[] = 'Todos os campos são obrigatórios.';
    }
    
    if ($nova_senha !== $confirmar_senha) {
        $errors[] = 'A nova senha e a confirmação não coincidem.';
    }
    
    if (strlen($nova_senha) < 6) {
        $errors[] = 'A nova senha deve ter pelo menos 6 caracteres.';
    }
    
    if (empty($errors)) {
        // Verificar se a senha atual está correta
        global $conexao;
        $stmt = $conexao->prepare("SELECT senha FROM usuarios WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $usuario = $stmt->fetch();
        
        if ($usuario && password_verify($senha_atual, $usuario['senha'])) {
            // Atualizar a senha
            $nova_senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
            $stmt = $conexao->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
            
            if ($stmt->execute([$nova_senha_hash, $_SESSION['user_id']])) {
                $success = 'Senha alterada com sucesso!';
            } else {
                $errors[] = 'Erro ao atualizar a senha. Tente novamente.';
            }
        } else {
            $errors[] = 'Senha atual incorreta.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Senha - Império das Bebidas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Estilos similares aos outros formulários */
        :root {
            --dark: #000814;
            --primary: #FFC300;
            --light: #FFF8E0;
            --secondary: #FF8E00;
            --gray: #7D7D7D;
            --success: #6BCB77;
            --danger: #f44336;
        }

        .change-password-container {
            max-width: 500px;
            margin: 40px auto;
            padding: 30px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .change-password-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: var(--dark);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
        }

        .form-group input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 195, 0, 0.2);
        }

        .btn-submit {
            background-color: var(--primary);
            color: var(--dark);
            padding: 12px 25px;
            border: none;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .btn-submit:hover {
            background-color: var(--secondary);
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-error {
            background-color: #ffebee;
            color: #c62828;
            border-left: 4px solid #c62828;
        }

        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #2e7d32;
        }
    </style>
</head>
<body>
    <!-- Incluir o header igual às outras páginas -->
    <?php include 'header.php'; ?>
    
    <div class="container">
        <div class="change-password-container">
            <h2><i class="fas fa-lock"></i> Alterar Senha</h2>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success">
                    <p><?php echo $success; ?></p>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="senha_atual">Senha Atual</label>
                    <input type="password" id="senha_atual" name="senha_atual" required>
                </div>
                
                <div class="form-group">
                    <label for="nova_senha">Nova Senha</label>
                    <input type="password" id="nova_senha" name="nova_senha" required minlength="6">
                </div>
                
                <div class="form-group">
                    <label for="confirmar_senha">Confirmar Nova Senha</label>
                    <input type="password" id="confirmar_senha" name="confirmar_senha" required minlength="6">
                </div>
                
                <button type="submit" class="btn-submit">Alterar Senha</button>
            </form>
        </div>
    </div>
    
    <!-- Incluir o footer igual às outras páginas -->
    <?php include 'footer.php'; ?>
</body>
</html>