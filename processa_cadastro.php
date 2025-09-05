<?php
// processa_cadastro.php
session_start();
require_once 'conexao.php';
require_once 'auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $senha = trim($_POST['senha'] ?? '');
    $confirmar_senha = trim($_POST['confirmar_senha'] ?? '');

    // Validações básicas
    if (empty($nome) || empty($email) || empty($senha) || empty($confirmar_senha)) {
        $_SESSION['cadastro_erro'] = 'Por favor, preencha todos os campos obrigatórios.';
        header('Location: cadastrar.php');
        exit;
    }

    if ($senha !== $confirmar_senha) {
        $_SESSION['cadastro_erro'] = 'As senhas não coincidem.';
        header('Location: cadastrar.php');
        exit;
    }

    if (strlen($senha) < 6) {
        $_SESSION['cadastro_erro'] = 'A senha deve ter pelo menos 6 caracteres.';
        header('Location: cadastrar.php');
        exit;
    }

    // Verifica se o email já está cadastrado
    $stmt = $conexao->prepare("INSERT INTO usuarios (nome, email, telefone, senha, tipo) VALUES (:nome, :email, :telefone, :senha, 'cliente')");
    $stmt = $conexao->prepare("SELECT id FROM usuarios WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->fetch()) {
        $_SESSION['cadastro_erro'] = 'Este e-mail já está cadastrado.';
        header('Location: cadastrar.php');
        exit;
    }

    // Hash da senha
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    // Insere o novo usuário (garantindo que seja sempre cliente)
    $stmt = $conexao->prepare("INSERT INTO usuarios (nome, email, telefone, senha, tipo) VALUES (:nome, :email, :telefone, :senha, 'cliente')");
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':telefone', $telefone);
    $stmt->bindParam(':senha', $senha_hash);

    if ($stmt->execute()) {
        // Login automático após cadastro
        fazerLogin($email, $senha);
        
        $_SESSION['cadastro_sucesso'] = 'Cadastro realizado com sucesso!';
        header('Location: index.php');
        exit;
    } else {
        $_SESSION['cadastro_erro'] = 'Ocorreu um erro ao cadastrar. Por favor, tente novamente.';
        header('Location: cadastrar.php');
        exit;
    }
}

header('Location: cadastrar.php');
exit;
?>