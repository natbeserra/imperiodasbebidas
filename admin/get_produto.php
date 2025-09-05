<?php
require_once '../auth.php';
requireAdmin();

header('Content-Type: application/json');

try {
    if (!isset($_GET['id'])) {
        throw new Exception('ID do produto não especificado');
    }
    
    $id = $_GET['id'];
    $stmt = $conexao->prepare("SELECT * FROM produtos WHERE id = ?");
    $stmt->execute([$id]);
    $produto = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$produto) {
        throw new Exception('Produto não encontrado');
    }
    
    // Garantir que o preço seja um número
    $produto['preco'] = floatval($produto['preco']);
    
    echo json_encode([
        'success' => true,
        'produto' => $produto
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>