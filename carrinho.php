<?php
require_once 'conexao.php';
require_once 'auth.php';
requireClient();

// Inicia a sessão se não estiver iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica se a sessão do carrinho existe, senão cria
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Adicionando um item ao carrinho
if (isset($_GET['add'])) {
    $id_produto = (int)$_GET['add'];
    $quantidade = isset($_GET['quantidade']) ? (int)$_GET['quantidade'] : 1;
    $observacao = isset($_GET['observacao']) ? trim($_GET['observacao']) : '';
    
    try {
        // Verifica se o produto existe no banco de dados
        $stmt = $conexao->prepare("SELECT id FROM produtos WHERE id = :id");
        $stmt->bindParam(':id', $id_produto, PDO::PARAM_INT);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            // Se o produto já existe no carrinho, incrementa a quantidade
            if (isset($_SESSION['cart'][$id_produto])) {
                $_SESSION['cart'][$id_produto]['quantidade'] += $quantidade;
                // Atualiza a observação se foi fornecida
                if (!empty($observacao)) {
                    $_SESSION['cart'][$id_produto]['observacao'] = $observacao;
                    
                    // Salva a observação no banco de dados
                    salvarObservacao($id_produto, $observacao, $conexao);
                }
            } else {
                // Adiciona o produto ao carrinho
                $_SESSION['cart'][$id_produto] = array(
                    'quantidade' => $quantidade,
                    'observacao' => $observacao
                );
                
                // Salva a observação no banco de dados se não estiver vazia
                if (!empty($observacao)) {
                    salvarObservacao($id_produto, $observacao, $conexao);
                }
            }
        }
    } catch(PDOException $e) {
        // Log do erro
        error_log("Erro ao adicionar produto ao carrinho: " . $e->getMessage());
    }
}

// Processa remoção de itens
if (isset($_GET['remover'])) {
    $id_produto = (int)$_GET['remover'];
    if (isset($_SESSION['cart'][$id_produto])) {
        unset($_SESSION['cart'][$id_produto]);
    }
}

// Atualiza quantidades e observações se enviado via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['quantidade'])) {
    foreach ($_POST['quantidade'] as $id_produto => $quantidade) {
        $id_produto = (int)$id_produto;
        $quantidade = (int)$quantidade;
        
        if ($quantidade > 0 && isset($_SESSION['cart'][$id_produto])) {
            $_SESSION['cart'][$id_produto]['quantidade'] = $quantidade;
            
            // Atualiza observação se existir no POST
            if (isset($_POST['observacao'][$id_produto])) {
                $nova_observacao = trim($_POST['observacao'][$id_produto]);
                $_SESSION['cart'][$id_produto]['observacao'] = $nova_observacao;
                
                // Salva a observação no banco de dados
                salvarObservacao($id_produto, $nova_observacao, $conexao);
            }
        } elseif ($quantidade <= 0 && isset($_SESSION['cart'][$id_produto])) {
            unset($_SESSION['cart'][$id_produto]);
        }
    }
    
    // Redireciona para evitar reenvio do formulário
    header('Location: carrinho.php');
    exit;
}

// Função para salvar observação no banco de dados
function salvarObservacao($id_produto, $observacao, $conexao) {
    try {
        // Verifica se já existe uma observação para este produto
        $stmt = $conexao->prepare("SELECT id FROM observacoes_pedido WHERE id_produto = :id_produto AND id_pedido IS NULL");
        $stmt->bindParam(':id_produto', $id_produto, PDO::PARAM_INT);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            // Atualiza a observação existente
            $stmt = $conexao->prepare("UPDATE observacoes_pedido SET observacao = :observacao WHERE id_produto = :id_produto AND id_pedido IS NULL");
        } else {
            // Insere uma nova observação
            $stmt = $conexao->prepare("INSERT INTO observacoes_pedido (id_produto, observacao) VALUES (:id_produto, :observacao)");
        }
        
        $stmt->bindParam(':id_produto', $id_produto, PDO::PARAM_INT);
        $stmt->bindParam(':observacao', $observacao, PDO::PARAM_STR);
        $stmt->execute();
        
    } catch(PDOException $e) {
        error_log("Erro ao salvar observação: " . $e->getMessage());
    }
}

// Busca informações dos produtos no carrinho
$cart_items = array();
$total_price = 0;

if (!empty($_SESSION['cart'])) {
    try {
        // Prepara a consulta uma única vez para melhor performance
        $stmt = $conexao->prepare("SELECT * FROM produtos WHERE id = :id");
        
        foreach ($_SESSION['cart'] as $id_produto => $item) {
            $stmt->bindParam(':id', $id_produto, PDO::PARAM_INT);
            $stmt->execute();
            $produto = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($produto) {
                $produto['quantidade'] = $item['quantidade'];
                $produto['observacao'] = isset($item['observacao']) ? $item['observacao'] : '';
                $produto['total'] = $produto['preco'] * $item['quantidade'];
                $cart_items[] = $produto;
                $total_price += $produto['total'];
            }
        }
    } catch(PDOException $e) {
        error_log("Erro ao buscar produtos do carrinho: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho de Compras - Império das Bebidas</title>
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
            padding: 10px 20px;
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

        /* Cart Styles */
        h1 {
            color: var(--dark);
            margin-bottom: 30px;
            font-size: 2rem;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        th {
            background-color: var(--primary);
            color: var(--dark);
            font-weight: 600;
        }

        tr:hover {
            background-color: rgba(255, 195, 0, 0.05);
        }

        .total-price {
            text-align: right;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark);
            margin: 30px 0;
            padding: 15px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .total-price span {
            color: var(--primary);
        }

        .remove-btn {
            color: var(--danger);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }

        .remove-btn:hover {
            color: #d32f2f;
            text-decoration: underline;
        }

        .observacao textarea {
            width: 100%;
            min-height: 80px;
            padding: 10px;
            border: 1px solid var(--gray);
            border-radius: 10px;
            resize: vertical;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
        }

        .observacao textarea:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 195, 0, 0.3);
        }

        input[type="number"] {
            width: 70px;
            padding: 10px;
            border: 1px solid var(--gray);
            border-radius: 10px;
            text-align: center;
            font-weight: 600;
        }

        input[type="number"]:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 195, 0, 0.3);
        }

        .empty-cart {
            text-align: center;
            padding: 50px 0;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .empty-cart p {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--dark);
        }

        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .continue-shopping {
            background-color: var(--light);
            color: var(--dark);
            border: 2px solid var(--primary);
        }

        .continue-shopping:hover {
            background-color: var(--primary);
        }

        .checkout-btn {
            background-color: var(--success);
            color: white;
        }

        .checkout-btn:hover {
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

            table {
                display: block;
                overflow-x: auto;
            }

            .actions {
                flex-direction: column;
                align-items: stretch;
            }

            .button {
                width: 100%;
                justify-content: center;
                margin-bottom: 10px;
            }
        }

        @media (max-width: 480px) {
            th, td {
                padding: 10px 5px;
                font-size: 0.9rem;
            }

            .button {
                padding: 8px 15px;
                font-size: 0.9rem;
            }

            h1 {
                font-size: 1.5rem;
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
        <h1><i class="fas fa-shopping-cart"></i> Carrinho de Compras</h1>
        
        <?php if (!empty($cart_items)): ?>
            <form method="post" action="carrinho.php">
                <table>
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Quantidade</th>
                            <th>Preço Unitário</th>
                            <th>Total</th>
                            <th class="observacao">Observação</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['nome']); ?></td>
                                <td>
                                    <input type="number" name="quantidade[<?php echo $item['id']; ?>]" 
                                           value="<?php echo $item['quantidade']; ?>" min="1">
                                </td>
                                <td>R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></td>
                                <td>R$ <?php echo number_format($item['total'], 2, ',', '.'); ?></td>
                                <td class="observacao">
                                    <textarea name="observacao[<?php echo $item['id']; ?>]" 
                                              placeholder="Alguma observação?"><?php echo htmlspecialchars($item['observacao']); ?></textarea>
                                </td>
                                <td>
                                    <a href="carrinho.php?remover=<?php echo $item['id']; ?>" class="remove-btn">
                                        <i class="fas fa-trash-alt"></i> Remover
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div class="total-price">
                    Total: <span>R$ <?php echo number_format($total_price, 2, ',', '.'); ?></span>
                </div>
                
                <div class="actions">
                    <a href="index.php" class="button continue-shopping">
                        <i class="fas fa-arrow-left"></i> Continuar Comprando
                    </a>
                    <button type="submit" class="button">
                        <i class="fas fa-sync-alt"></i> Atualizar Carrinho
                    </button>
                    <a href="finalizar.php" class="button checkout-btn">
                        <i class="fas fa-check"></i> Finalizar Compra
                    </a>
                </div>
            </form>
        <?php else: ?>
            <div class="empty-cart">
                <p><i class="fas fa-shopping-cart fa-2x" style="color: var(--primary); margin-bottom: 15px;"></i></p>
                <p>Seu carrinho está vazio.</p>
                <a href="index.php" class="button continue-shopping">
                    <i class="fas fa-arrow-left"></i> Continuar Comprando
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Rodapé -->
    <footer>
        <div class="footer-container container">
            <div class="footer-logo">Império <span>das</span> Bebidas</div>
            <div class="copyrights">© <?php echo date('Y'); ?> - Todos os direitos reservados</div>
        </div>
    </footer>
</body>
</html>