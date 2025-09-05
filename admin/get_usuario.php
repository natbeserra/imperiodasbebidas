<?php
require_once '../auth.php';
requireAdmin();

header('Content-Type: application/json');

try {
    if (!isset($_GET['id'])) {
        throw new Exception('ID do usuário não especificado');
    }
    
    $id = $_GET['id'];
    $stmt = $conexao->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$usuario) {
        throw new Exception('Usuário não encontrado');
    }
    
    // Não retornar a senha por segurança
    unset($usuario['senha']);
    
    echo json_encode([
        'success' => true,
        'usuario' => $usuario
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>