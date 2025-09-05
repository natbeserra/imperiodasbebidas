<?php
// auth.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'conexao.php';

function fazerLogin($email, $senha) {
    global $conexao;
    
    $stmt = $conexao->prepare("SELECT id, nome, senha, tipo FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();
    
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario'] = [
            'id' => $usuario['id'],
            'nome' => $usuario['nome'],
            'tipo' => $usuario['tipo'],
            'email' => $email
        ];
        
        // Set também as variáveis de sessão antigas para compatibilidade
        $_SESSION['logged_in'] = true;
        $_SESSION['user_id'] = $usuario['id'];
        $_SESSION['user_name'] = $usuario['nome'];
        $_SESSION['user_type'] = $usuario['tipo'];
        
        return true;
    }
    return false;
}

function verificarLogin() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function isAdmin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'administrador';
}

function isBalconista() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'balconista';
}

function isCliente() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'cliente';
}

function getUserType() {
    return $_SESSION['user_type'] ?? null;
}

function requireAuth() {
    if (!verificarLogin()) {
        header('Location: login.php');
        exit;
    }
}

function requireAdmin() {
    requireAuth();
    if (!isAdmin()) {
        header('Location: acesso_negado.php');
        exit;
    }
}

function requireStaff() {
    requireAuth();
    if (!isAdmin() && !isBalconista()) {
        header('Location: acesso_negado.php');
        exit;
    }
}

function requireClient() {
    requireAuth();
    if (!isCliente()) {
        header('Location: acesso_negado.php');
        exit;
    }
}

function logout() {
    session_unset();
    session_destroy();
}

// Função para redirecionar baseado no tipo de usuário
function redirectByUserType() {
    if (verificarLogin()) {
        switch ($_SESSION['user_type']) {
            case 'administrador':
                header('Location: admin/dashboard.php');
                break;
            case 'balconista':
                header('Location: balconista/dashboard.php');
                break;
            case 'cliente':
                header('Location: index.php');
                break;
            default:
                header('Location: index.php');
                break;
        }
        exit;
    }
}