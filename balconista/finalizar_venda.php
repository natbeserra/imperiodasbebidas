<?php
require_once 'auth.php';
requireStaff();

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pedido_id = $_POST['pedido_id'] ?? null;
    $valor_recebido = $_POST['valor_recebido'] ?? null;
    $valor_total = $_POST['valor_total'] ?? null;

    if (!$pedido_id || !is_numeric($valor_recebido) || !is_numeric($valor_total)) {
        $response['message'] = 'Dados inválidos.';
        echo json_encode($response);
        exit;
    }

    try {
        global $conexao;
        $conexao->beginTransaction();
        
        // 1. Calcular o troco
        $troco = max(0, $valor_recebido - $valor_total);

        // 2. Inserir o registro de pagamento na nova tabela
        $query_pagamento = "INSERT INTO pagamentos (id_pedido, valor_total, valor_recebido, troco) VALUES (?, ?, ?, ?)";
        $stmt_pagamento = $conexao->prepare($query_pagamento);
        $stmt_pagamento->execute([$pedido_id, $valor_total, $valor_recebido, $troco]);

        // 3. Atualizar o status do pedido para 'finalizado'
        $query_pedido = "UPDATE pedidos SET status = 'finalizado' WHERE id = ?";
        $stmt_pedido = $conexao->prepare($query_pedido);
        $stmt_pedido->execute([$pedido_id]);

        $conexao->commit();
        
        $response['success'] = true;
        $response['troco'] = number_format($troco, 2, ',', '.');
        
    } catch (PDOException $e) {
        $conexao->rollBack();
        $response['message'] = 'Erro no banco de dados: ' . $e->getMessage();
    }
    
    echo json_encode($response);
} else {
    $response['message'] = 'Método de requisição inválido.';
    echo json_encode($response);
}

?>