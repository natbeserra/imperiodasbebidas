<?php
require_once 'auth.php';
requireStaff();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produto_id = $_POST['produto_id'] ?? null;
    $ativo = $_POST['ativo'] ?? 0;

    if (!$produto_id) {
        echo json_encode(['success' => false, 'message' => 'ID do produto não informado']);
        exit;
    }

    try {
        global $conexao;
        
        // Verificar se o produto existe
        $stmt = $conexao->prepare("SELECT * FROM produtos WHERE id = :id");
        $stmt->bindParam(':id', $produto_id);
        $stmt->execute();
        
        if ($stmt->rowCount() === 0) {
            echo json_encode(['success' => false, 'message' => 'Produto não encontrado']);
            exit;
        }
        
        // Atualizar status do produto
        $query = "UPDATE produtos SET ativo = :ativo WHERE id = :id";
        $stmt = $conexao->prepare($query);
        $stmt->bindParam(':ativo', $ativo, PDO::PARAM_INT);
        $stmt->bindParam(':id', $produto_id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao atualizar produto']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
}