<?php
session_start();
require_once 'conexao.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id_pedido = (int)$_GET['id'];

// Busca informações do pedido
$stmt = $conexao->prepare("SELECT * FROM pedidos WHERE id = ?");
$stmt->execute([$id_pedido]);
$pedido = $stmt->fetch();

if (!$pedido) {
    die("Pedido não encontrado");
}

// Busca itens do pedido
$stmt = $conexao->prepare("SELECT pi.*, p.nome FROM pedido_itens pi JOIN produtos p ON pi.id_produto = p.id WHERE pi.id_pedido = ?");
$stmt->execute([$id_pedido]);
$itens = $stmt->fetchAll();

// Busca transação
$stmt = $conexao->prepare("SELECT * FROM transacoes WHERE id_pedido = ?");
$stmt->execute([$id_pedido]);
$transacao = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pedido Confirmado - Império das Bebidas</title>
    <style>
        .order-success {
            text-align: center;
            padding: 30px;
        }
        .pix-code {
            background: #f0f8ff;
            padding: 20px;
            border-radius: 8px;
            margin: 20px auto;
            max-width: 400px;
        }
    </style>
</head>
<body>
    <!-- Cabeçalho -->
    
    <main class="container">
        <div class="order-success">
            <h1><i class="fas fa-check-circle" style="color: green;"></i> Pedido #<?= $pedido['id'] ?> Confirmado!</h1>
            
            <p>Status: <strong><?= ucfirst($pedido['status']) ?></strong></p>
            <p>Total: <strong>R$ <?= number_format($pedido['total'], 2, ',', '.') ?></strong></p>
            
            <?php if ($pedido['forma_pagamento'] === 'pix' && $transacao): ?>
                <div class="pix-code">
                    <h3>Pagamento via PIX</h3>
                    <p>Escaneie o QR Code ou copie o código:</p>
                    <p><strong><?= $transacao['codigo_transacao'] ?></strong></p>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= urlencode($transacao['codigo_transacao']) ?>" 
                         alt="QR Code PIX">
                    <p>Valor: R$ <?= number_format($pedido['total'], 2, ',', '.') ?></p>
                </div>
            <?php endif; ?>
            
            <a href="index.php" class="button">Voltar à Loja</a>
        </div>
    </main>
    
    <!-- Rodapé -->
</body>
</html>