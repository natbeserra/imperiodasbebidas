<?php
require_once 'auth.php';
requireStaff();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pedido_id = $_POST['pedido_id'] ?? null;
    $novo_status = $_POST['novo_status'] ?? '';
    $motivo = $_POST['motivo'] ?? '';

    if (!$pedido_id || !$novo_status) {
        echo json_encode(['success' => false, 'message' => 'Dados incompletos']);
        exit;
    }

    try {
        global $conexao;
        
        // Verificar se o pedido existe
        $stmt = $conexao->prepare("SELECT * FROM pedidos WHERE id = :id");
        $stmt->bindParam(':id', $pedido_id);
        $stmt->execute();
        
        if ($stmt->rowCount() === 0) {
            echo json_encode(['success' => false, 'message' => 'Pedido não encontrado']);
            exit;
        }
        
        // Atualizar status
        $query = "UPDATE pedidos SET status = :status WHERE id = :id";
        $stmt = $conexao->prepare($query);
        $stmt->bindParam(':status', $novo_status);
        $stmt->bindParam(':id', $pedido_id);
        
        if ($stmt->execute()) {
            // Registrar histórico se for cancelamento
            if ($novo_status === 'cancelado' && !empty($motivo)) {
                $query_hist = "INSERT INTO historico_pedidos (pedido_id, status, observacao) 
                               VALUES (:pedido_id, 'cancelado', :motivo)";
                $stmt_hist = $conexao->prepare($query_hist);
                $stmt_hist->bindParam(':pedido_id', $pedido_id);
                $stmt_hist->bindParam(':motivo', $motivo);
                $stmt_hist->execute();
            }
            
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao atualizar status']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
}