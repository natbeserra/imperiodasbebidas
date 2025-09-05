<?php
session_start();
require_once 'conexao.php';

// Verifica se há itens no carrinho
if (empty($_SESSION['cart'])) {
    header('Location: carrinho.php');
    exit;
}

// Calcula o total do carrinho
$total_price = 0;
$produtosCarrinho = [];
foreach ($_SESSION['cart'] as $id_produto => $item) {
    $stmt = $conexao->prepare("SELECT * FROM produtos WHERE id = ?");
    $stmt->execute([$id_produto]);
    $produto = $stmt->fetch();
    
    if ($produto) {
        $produto['quantidade'] = $item['quantidade'];
        $produto['observacao'] = $item['observacao'] ?? '';
        $produto['total'] = $produto['preco'] * $item['quantidade'];
        $produtosCarrinho[] = $produto;
        $total_price += $produto['total'];
    }
}

// Processa o formulário se enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $endereco = $_POST['endereco'] ?? '';
    $forma_pagamento = $_POST['forma_pagamento'] ?? '';
    $tipo_entrega = $_POST['tipo_entrega'] ?? 'retirada';
    
    // Valida os dados
    if ($tipo_entrega === 'entrega' && empty($endereco)) {
        die('Endereço é obrigatório para entrega');
    }
    
    try {
        $conexao->beginTransaction();
        
        // 1. Insere o pedido no banco
        $stmt = $conexao->prepare("INSERT INTO pedidos (id_usuario, endereco, tipo_entrega, forma_pagamento, total) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['usuario']['id'] ?? null,
            $tipo_entrega === 'entrega' ? $endereco : 'Retirada no local',
            $tipo_entrega,
            $forma_pagamento,
            $total_price
        ]);
        $id_pedido = $conexao->lastInsertId();
        
        // 2. Processa o pagamento conforme o método
        if ($forma_pagamento === 'cartao') {
            // Validação do cartão (simulada)
            $numero_cartao = str_replace(' ', '', $_POST['numero_cartao']);
            if (!preg_match('/^\d{16}$/', $numero_cartao)) {
                throw new Exception("Número de cartão inválido");
            }
            
            // Simulação: 80% de chance de aprovação
            if (rand(1, 100) <= 80) {
                $status_pagamento = 'aprovado';
            } else {
                throw new Exception("Pagamento não autorizado pelo emissor");
            }
            
            // Salva a transação
            $stmt = $conexao->prepare("INSERT INTO transacoes (id_pedido, metodo, valor, status, detalhes) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $id_pedido,
                'cartao',
                $total_price,
                $status_pagamento,
                json_encode(['ultimos_digitos' => substr($numero_cartao, -4)])
            ]);
        } 
        elseif ($forma_pagamento === 'pix') {
            // Gera código PIX fictício
            $codigo_pix = 'PIX-' . time() . '-' . $id_pedido;
            
            $stmt = $conexao->prepare("INSERT INTO transacoes (id_pedido, metodo, valor, status, codigo_transacao, detalhes) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $id_pedido,
                'pix',
                $total_price,
                'pendente',
                $codigo_pix,
                json_encode(['expiracao' => date('Y-m-d H:i:s', strtotime('+30 minutes'))])
            ]);
        }
        elseif ($forma_pagamento === 'dinheiro') {
            $stmt = $conexao->prepare("INSERT INTO transacoes (id_pedido, metodo, valor, status, detalhes) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $id_pedido,
                'dinheiro',
                $total_price,
                'pendente',
                json_encode(['troco_para' => $_POST['troco_para'] ?? null])
            ]);
        }
        
        // 3. Insere os itens do pedido
        foreach ($_SESSION['cart'] as $id_produto => $item) {
            $stmt = $conexao->prepare("INSERT INTO pedido_itens (id_pedido, id_produto, quantidade, preco_unitario, observacao) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $id_pedido,
                $id_produto,
                $item['quantidade'],
                $produto['preco'],
                $item['observacao'] ?? null
            ]);
        }
        
        $conexao->commit();
        
        // Limpa o carrinho
        $_SESSION['cart'] = [];
        
        // Redireciona para página de sucesso
        header('Location: pedido_sucesso.php?id=' . $id_pedido);
        exit;
        
    } catch (Exception $e) {
        $conexao->rollBack();
        die("Erro ao finalizar pedido: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar Pedido - Império das Bebidas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* (Manter os estilos do exemplo anterior) */
    </style>
</head>
<body>
    <!-- Cabeçalho -->
    
    <main class="container">
        <a href="carrinho.php" class="back-button">
            <i class="fas fa-arrow-left"></i> Voltar ao Carrinho
        </a>
        
        <h1>Finalizar Pedido</h1>
        
        <form method="POST" class="checkout-form">
            <div class="address-info">
                <h2>Opções de Entrega</h2>
                
                <div class="delivery-option">
                    <input type="radio" id="retirada" name="tipo_entrega" value="retirada" checked>
                    <label for="retirada">Retirada no Local</label>
                </div>
                
                <div class="delivery-option">
                    <input type="radio" id="entrega" name="tipo_entrega" value="entrega">
                    <label for="entrega">Entrega</label>
                </div>
                
                <div id="endereco-field" style="display: none;">
                    <label for="endereco">Endereço Completo</label>
                    <input type="text" name="endereco" id="endereco" placeholder="Rua, Número, Bairro, Cidade">
                </div>
                
                <h2>Forma de Pagamento</h2>
                <select name="forma_pagamento" id="forma_pagamento" required>
                    <option value="">Selecione...</option>
                    <option value="cartao">Cartão de Crédito/Débito</option>
                    <option value="pix">PIX</option>
                    <option value="dinheiro">Dinheiro</option>
                </select>
                
                <!-- Campos do Cartão (aparecem apenas quando selecionado) -->
                <div id="cartao-fields" style="display: none; margin-top: 15px;">
                    <label for="numero_cartao">Número do Cartão</label>
                    <input type="text" name="numero_cartao" id="numero_cartao" placeholder="1234 5678 9012 3456">
                    
                    <label for="validade_cartao">Validade (MM/AA)</label>
                    <input type="text" name="validade_cartao" id="validade_cartao" placeholder="MM/AA">
                    
                    <label for="cvv_cartao">CVV</label>
                    <input type="text" name="cvv_cartao" id="cvv_cartao" placeholder="123">
                </div>
                
                <!-- Campo para troco (aparece apenas em dinheiro) -->
                <div id="troco-field" style="display: none; margin-top: 15px;">
                    <label for="troco_para">Precisa de troco para quanto?</label>
                    <input type="text" name="troco_para" id="troco_para" placeholder="Ex: 50.00">
                </div>
            </div>
            
            <div class="order-summary">
                <h2>Resumo do Pedido</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Quantidade</th>
                            <th>Preço</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtosCarrinho as $produto): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($produto['nome']) ?>
                                    <?php if (!empty($produto['observacao'])): ?>
                                        <div class="observacao">Obs: <?= htmlspecialchars($produto['observacao']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td><?= $produto['quantidade'] ?></td>
                                <td>R$ <?= number_format($produto['total'], 2, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div class="total-price">
                    <strong>Total: R$ <?= number_format($total_price, 2, ',', '.') ?></strong>
                </div>
                
                <button type="submit" class="button">Confirmar Pedido</button>
            </div>
        </form>
    </main>
    
    <!-- Rodapé -->
    
    <script>
        // Mostra/oculta campo de endereço conforme seleção
        document.querySelectorAll('input[name="tipo_entrega"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.getElementById('endereco-field').style.display = 
                    this.value === 'entrega' ? 'block' : 'none';
            });
        });
        
        // Mostra campos específicos conforme forma de pagamento
        document.getElementById('forma_pagamento').addEventListener('change', function() {
            document.getElementById('cartao-fields').style.display = 
                this.value === 'cartao' ? 'block' : 'none';
            
            document.getElementById('troco-field').style.display = 
                this.value === 'dinheiro' ? 'block' : 'none';
        });
        
        // Formata número do cartão (adiciona espaços a cada 4 dígitos)
        document.getElementById('numero_cartao').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '');
            if (value.length > 0) {
                value = value.match(/.{1,4}/g).join(' ');
            }
            e.target.value = value;
        });
        
        // Formata validade (MM/AA)
        document.getElementById('validade_cartao').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 3) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });
    </script>
</body>
</html>