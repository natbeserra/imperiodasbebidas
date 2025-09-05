<?php
require_once 'conexao.php';
require_once 'auth.php';
requireClient();

// Inicia a sessão se não estiver iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica se o carrinho está vazio
if (empty($_SESSION['cart'])) {
    header('Location: carrinho.php');
    exit;
}

// Função para calcular o total do carrinho
function calcularTotalCarrinho() {
    global $conexao;
    $total = 0;
    
    if (!empty($_SESSION['cart'])) {
        $stmt = $conexao->prepare("SELECT preco FROM produtos WHERE id = :id");
        
        foreach ($_SESSION['cart'] as $id_produto => $item) {
            $stmt->execute([':id' => $id_produto]);
            $produto = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($produto) {
                $total += $produto['preco'] * $item['quantidade'];
            }
        }
    }
    
    return $total;
}

// Processa o formulário de finalização
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validações básicas
    $errors = [];
    
    // Valida tipo de entrega
    $tipo_entrega = $_POST['tipo_entrega'] ?? '';
    if (!in_array($tipo_entrega, ['retirada', 'consumir no local', 'entrega'])) {
        $errors[] = 'Selecione um tipo de entrega válido';
    }
    
    // Valida endereço se for entrega
    $endereco = '';
    if ($tipo_entrega == 'entrega') {
        $endereco = trim($_POST['endereco'] ?? '');
        if (empty($endereco)) {
            $errors[] = 'O endereço é obrigatório para entrega';
        } elseif (strlen($endereco) < 10) {
            $errors[] = 'Endereço muito curto';
        }
    }
    
    // Valida forma de pagamento
    $forma_pagamento = $_POST['forma_pagamento'] ?? '';
    if (!in_array($forma_pagamento, ['dinheiro', 'cartao', 'pix'])) {
        $errors[] = 'Selecione uma forma de pagamento válida';
    }
    
    // Se não houver erros, processa o pedido
    if (empty($errors)) {
        try {
            // Inicia transação
            $conexao->beginTransaction();
            
            // Insere o pedido
            $stmt = $conexao->prepare("
                INSERT INTO pedidos (
                    id_usuario,
                    data_pedido, 
                    status, 
                    tipo_entrega, 
                    endereco_entrega, 
                    forma_pagamento, 
                    observacao, 
                    total
                ) VALUES (
                    :id_usuario,
                    NOW(), 
                    'pendente', 
                    :tipo_entrega, 
                    :endereco, 
                    :forma_pagamento, 
                    :observacao, 
                    :total
                )
            ");
            
            $observacao = trim($_POST['observacao'] ?? '');
            $total = calcularTotalCarrinho();
            
            $stmt->execute([
                ':id_usuario' => $_SESSION['user_id'],
                ':tipo_entrega' => $tipo_entrega,
                ':endereco' => $endereco,
                ':forma_pagamento' => $forma_pagamento,
                ':observacao' => $observacao,
                ':total' => $total
            ]);
            
            $pedido_id = $conexao->lastInsertId();
            
            // Insere os itens do pedido
            $stmt = $conexao->prepare("
                INSERT INTO pedido_itens (
                    pedido_id, 
                    produto_id, 
                    quantidade, 
                    preco_unitario, 
                    observacao
                ) VALUES (
                    :pedido_id, 
                    :produto_id, 
                    :quantidade, 
                    :preco_unitario, 
                    :observacao
                )
            ");
            
            foreach ($_SESSION['cart'] as $produto_id => $item) {
                // Busca preço do produto no banco para evitar inconsistências
                $stmt_produto = $conexao->prepare("SELECT preco FROM produtos WHERE id = :id");
                $stmt_produto->execute([':id' => $produto_id]);
                $produto = $stmt_produto->fetch(PDO::FETCH_ASSOC);
                
                $stmt->execute([
                    ':pedido_id' => $pedido_id,
                    ':produto_id' => $produto_id,
                    ':quantidade' => $item['quantidade'],
                    ':preco_unitario' => $produto['preco'],
                    ':observacao' => $item['observacao'] ?? ''
                ]);
            }
            
            // Commit da transação
            $conexao->commit();
            
            // Limpa o carrinho
            unset($_SESSION['cart']);
            
            // Redireciona para página de confirmação
            header('Location: pedido_sucesso.php?id=' . $pedido_id);
            exit;
            
        } catch (PDOException $e) {
            $conexao->rollBack();
            $errors[] = 'Erro ao processar o pedido: ' . $e->getMessage();
            
// Commit da transação
$conexao->commit();

// Enviar notificação WhatsApp do novo pedido
require_once 'whatsapp_notificacoes.php';
$whatsappNotificacoes = new WhatsAppNotificacoes($conexao);
$whatsappNotificacoes->enviarNotificacaoNovoPedido($pedido_id);

// Limpa o carrinho
unset($_SESSION['cart']);

// ... resto do código ...
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar Compra - Império das Bebidas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --dark: #000814;
            --primary: #FFC300;
            --light: #FFF8E0;
            --secondary: #FF8E00;
            --gray: #7D7D7D;
            --success: #6BCB77;
            --danger: #f44336;
            --info: #2196F3;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            flex: 1;
        }

        /* Header */
        header {
            background-color: var(--dark);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }

        .logo a {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
        }

        .logo span {
            color: var(--light);
        }

        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin-left: 25px;
        }

        nav ul li a {
            text-decoration: none;
            color: var(--light);
            font-weight: 500;
            transition: color 0.3s;
        }

        nav ul li a:hover {
            color: var(--primary);
        }

        .button {
            background-color: var(--primary);
            color: var(--dark);
            padding: 12px 25px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .button:hover {
            background-color: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Checkout Styles */
        h1 {
            color: var(--dark);
            margin-bottom: 30px;
            font-size: 2rem;
            text-align: center;
        }

        .checkout-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }

        .checkout-form {
            flex: 1;
            min-width: 300px;
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .order-summary {
            flex: 1;
            min-width: 300px;
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }

        .form-group.required label::after {
            content: ' *';
            color: var(--danger);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--gray);
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 195, 0, 0.3);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .delivery-options {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        .delivery-option {
            flex: 1;
            min-width: 150px;
        }

        .delivery-option input {
            display: none;
        }

        .delivery-option label {
            display: block;
            padding: 15px;
            background-color: #f5f5f5;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .delivery-option input:checked + label {
            background-color: rgba(255, 195, 0, 0.2);
            border-color: var(--primary);
            color: var(--dark);
            font-weight: 500;
        }

        .delivery-option label:hover {
            background-color: rgba(255, 195, 0, 0.1);
        }

        .delivery-option i {
            font-size: 1.5rem;
            margin-bottom: 10px;
            display: block;
            color: var(--primary);
        }

        .payment-options {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .payment-option {
            flex: 1;
            min-width: 100px;
        }

        .payment-option input {
            display: none;
        }

        .payment-option label {
            display: block;
            padding: 15px;
            background-color: #f5f5f5;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .payment-option input:checked + label {
            background-color: rgba(255, 195, 0, 0.2);
            border-color: var(--primary);
            color: var(--dark);
            font-weight: 500;
        }

        .payment-option label:hover {
            background-color: rgba(255, 195, 0, 0.1);
        }

        .payment-option i {
            font-size: 1.5rem;
            margin-bottom: 10px;
            display: block;
        }

        .payment-option.cash i { color: var(--success); }
        .payment-option.card i { color: var(--info); }
        .payment-option.pix i { color: var(--primary); }

        .address-field {
            display: none;
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .order-items {
            margin-bottom: 25px;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .order-item-name {
            flex: 2;
        }

        .order-item-quantity {
            flex: 1;
            text-align: center;
        }

        .order-item-price {
            flex: 1;
            text-align: right;
        }

        .order-total {
            font-size: 1.3rem;
            font-weight: 700;
            text-align: right;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid var(--primary);
        }

        .order-total span {
            color: var(--primary);
        }

        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            background-color: rgba(244, 67, 54, 0.1);
            color: var(--danger);
            border-left: 4px solid var(--danger);
        }

        .submit-btn {
            background-color: var(--success);
            color: white;
            width: 100%;
            justify-content: center;
            font-size: 1.1rem;
            padding: 15px;
        }

        .submit-btn:hover {
            background-color: #4CAF50;
        }

        /* Footer */
        footer {
            background-color: var(--dark);
            color: white;
            padding: 30px 0;
            text-align: center;
            margin-top: 50px;
        }

        .footer-container {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .footer-logo {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .footer-logo span {
            color: var(--primary);
        }

        .copyrights {
            opacity: 0.8;
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                text-align: center;
            }

            nav ul {
                margin-top: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }

            nav ul li {
                margin: 5px 10px;
            }

            .delivery-option, .payment-option {
                min-width: 120px;
            }
        }

        @media (max-width: 480px) {
            .checkout-form, .order-summary {
                padding: 20px;
            }

            .button {
                padding: 10px 20px;
                font-size: 0.9rem;
            }

            h1 {
                font-size: 1.5rem;
            }

            .delivery-option, .payment-option {
                min-width: 100%;
            }
        }
    </style>
</head>

<body>
    <!-- Cabeçalho -->
    <header>
        <div class="header-container container">
            <div class="logo">
                <a href="index.php">Império <span>Das</span> Bebidas</a>
            </div>
            <nav>
                <ul class="leftside">
                    <li><a href="index.php"><i class="fas fa-home"></i> Início</a></li>
                    <li><a href="carrinho.php"><i class="fas fa-shopping-cart"></i> Carrinho</a></li>
                    <li><a href="contato.php"><i class="fas fa-envelope"></i> Contato</a></li>
                </ul>
                <div class="rightside">
                        <i class="fas fa-shopping-cart"></i> Carrinho
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Conteúdo Principal -->
    <div class="container">
        <h1><i class="fas fa-credit-card"></i> Finalizar Compra</h1>
        
        <?php if (!empty($errors)): ?>
            <div class="alert">
                <strong>Erros encontrados:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <div class="checkout-container">
            <form method="post" action="finalizar.php" class="checkout-form">
                <div class="form-group">
                    <h3><i class="fas fa-truck"></i> Tipo de Entrega</h3>
                    <div class="delivery-options">
                        <div class="delivery-option">
                            <input type="radio" id="retirada" name="tipo_entrega" value="retirada" required>
                            <label for="retirada">
                                <i class="fas fa-store"></i>
                                Retirada no Local
                            </label>
                        </div>
                        <div class="delivery-option">
                            <input type="radio" id="comer_no_local" name="tipo_entrega" value="comer_no_local">
                            <label for="comer_no_local">
                                <i class="fas fa-utensils"></i>
consumir no Local                            </label>
                        </div>
                        <div class="delivery-option">
                            <input type="radio" id="entrega" name="tipo_entrega" value="entrega">
                            <label for="entrega">
                                <i class="fas fa-motorcycle"></i>
                                Entrega
                            </label>
                        </div>
                    </div>
                    
                    <div id="addressField" class="address-field form-group required">
                        <label for="endereco">Endereço de Entrega</label>
                        <input type="text" id="endereco" name="endereco" class="form-control" 
                               placeholder="Rua, Número, Bairro, Complemento...">
                    </div>
                </div>
                
                <div class="form-group">
                    <h3><i class="fas fa-money-bill-wave"></i> Forma de Pagamento</h3>
                    <div class="payment-options">
                        <div class="payment-option cash">
                            <input type="radio" id="dinheiro" name="forma_pagamento" value="dinheiro" required>
                            <label for="dinheiro">
                                <i class="fas fa-money-bill-alt"></i>
                                Dinheiro
                            </label>
                        </div>
                        <div class="payment-option card">
                            <input type="radio" id="cartao" name="forma_pagamento" value="cartao">
                            <label for="cartao">
                                <i class="fas fa-credit-card"></i>
                                Cartão
                            </label>
                        </div>
                        <div class="payment-option pix">
                            <input type="radio" id="pix" name="forma_pagamento" value="pix">
                            <label for="pix">
                                <i class="fas fa-qrcode"></i>
                                PIX
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="observacao"><i class="fas fa-sticky-note"></i> Observações do Pedido</label>
                    <textarea id="observacao" name="observacao" class="form-control" 
                              placeholder="Alguma observação importante sobre seu pedido..."></textarea>
                </div>
                
                <button type="submit" class="button submit-btn">
                    <i class="fas fa-check-circle"></i> Confirmar Pedido
                </button>
            </form>
            
            <div class="order-summary">
                <h3><i class="fas fa-receipt"></i> Resumo do Pedido</h3>
                
                <div class="order-items">
                    <?php 
                    $total_carrinho = 0;
                    foreach ($_SESSION['cart'] as $id_produto => $item): 
                        // Busca informações do produto
                        $stmt = $conexao->prepare("SELECT nome, preco FROM produtos WHERE id = :id");
                        $stmt->execute([':id' => $id_produto]);
                        $produto = $stmt->fetch(PDO::FETCH_ASSOC);
                        
                        if ($produto):
                            $total_item = $produto['preco'] * $item['quantidade'];
                            $total_carrinho += $total_item;
                    ?>
                        <div class="order-item">
                            <div class="order-item-name">
                                <?php echo htmlspecialchars($produto['nome']); ?>
                                <?php if (!empty($item['observacao'])): ?>
                                    <small>(<?php echo htmlspecialchars($item['observacao']); ?>)</small>
                                <?php endif; ?>
                            </div>
                            <div class="order-item-quantity"><?php echo $item['quantidade']; ?>x</div>
                            <div class="order-item-price">R$ <?php echo number_format($total_item, 2, ',', '.'); ?></div>
                        </div>
                    <?php endif; endforeach; ?>
                </div>
                
                <div class="order-total">
                    Total: <span>R$ <?php echo number_format($total_carrinho, 2, ',', '.'); ?></span>
                </div>
                
                <div style="margin-top: 30px;">
                    <h4><i class="fas fa-info-circle"></i> Informações Importantes</h4>
                    <ul style="margin-top: 10px; padding-left: 20px; font-size: 0.9rem;">
                        <li>Pedidos são preparados por ordem de chegada</li>
                        <li>Tempo médio de preparo: 30-40 minutos</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Rodapé -->
    <footer>
        <div class="footer-container container">
            <div class="footer-logo">Império <span>das</span> Bebidas</div>
            <div class="copyrights">© <?php echo date('Y'); ?> - Todos os direitos reservados</div>
        </div>
    </footer>
    
    <script>
        // Mostra/oculta campo de endereço conforme seleção
        const deliveryOptions = document.querySelectorAll('input[name="tipo_entrega"]');
        const addressField = document.getElementById('addressField');
        
        deliveryOptions.forEach(option => {
            option.addEventListener('change', function() {
                if (this.value === 'entrega') {
                    addressField.style.display = 'block';
                } else {
                    addressField.style.display = 'none';
                }
            });
        });
        
        // Verifica se algum botão de entrega já está selecionado ao carregar
        document.addEventListener('DOMContentLoaded', function() {
            const selectedOption = document.querySelector('input[name="tipo_entrega"]:checked');
            if (selectedOption && selectedOption.value === 'entrega') {
                addressField.style.display = 'block';
            }
        });
    </script>
</body>
</html>