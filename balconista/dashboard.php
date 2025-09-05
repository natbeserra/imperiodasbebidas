<?php
require_once '../auth.php';
requireStaff();

// Buscar pedidos pendentes e em preparação
global $conexao;
$query = "SELECT p.*, u.nome as cliente_nome 
          FROM pedidos p 
          JOIN usuarios u ON p.id_usuario = u.id 
          WHERE p.status IN ('pendente', 'preparando', 'caminho') 
          ORDER BY p.data_pedido ASC";
$stmt = $conexao->prepare($query);
$stmt->execute();
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Buscar produtos para ativação/desativação
$query_produtos = "SELECT * FROM produtos ORDER BY nome";
$stmt_produtos = $conexao->prepare($query_produtos);
$stmt_produtos->execute();
$produtos = $stmt_produtos->fetchAll(PDO::FETCH_ASSOC);

// --- Novas consultas para o PDV ---

// CORREÇÃO: Removido 'WHERE ativo = 1' porque a coluna não existe na tabela 'categorias'.
$query_categorias = "SELECT * FROM categorias ORDER BY nome";
$stmt_categorias = $conexao->prepare($query_categorias);
$stmt_categorias->execute();
$categorias_pdv = $stmt_categorias->fetchAll(PDO::FETCH_ASSOC);

// Buscar produtos ativos para o PDV
$query_produtos_pdv = "SELECT * FROM produtos WHERE ativo = 1 ORDER BY nome";
$stmt_produtos_pdv = $conexao->prepare($query_produtos_pdv);
$stmt_produtos_pdv->execute();
$produtos_pdv = $stmt_produtos_pdv->fetchAll(PDO::FETCH_ASSOC);

// --- Processar registro de venda do financeiro ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar_venda'])) {
    $valor_total = floatval(str_replace(['R$', '.', ','], ['', '', '.'], $_POST['valor_total']));
    $valor_recebido = floatval(str_replace(['R$', '.', ','], ['', '', '.'], $_POST['valor_recebido']));
    $forma_pagamento = $_POST['forma_pagamento'];
    $observacoes = $_POST['observacoes'] ?? '';
    
    if ($valor_recebido < $valor_total) {
        $mensagem = "Erro: O valor recebido é menor que o total da venda.";
        $tipo_mensagem = "erro";
    } else {
        $troco = $valor_recebido - $valor_total;
        
        try {
            global $conexao;
            
            // Registrar a venda no financeiro
            $query = "INSERT INTO financeiro (tipo, valor, forma_pagamento, troco, observacoes, usuario_id) 
                     VALUES ('entrada', ?, ?, ?, ?, ?)";
            $stmt = $conexao->prepare($query);
            $stmt->execute([$valor_total, $forma_pagamento, $troco, $observacoes, $_SESSION['user_id']]);
            
            $mensagem = "Venda registrada com sucesso! Troco: R$ " . number_format($troco, 2, ',', '.');
            $tipo_mensagem = "sucesso";
            
        } catch (PDOException $e) {
            $mensagem = "Erro ao registrar venda: " . $e->getMessage();
            $tipo_mensagem = "erro";
        }
    }
}

// Buscar histórico de vendas do dia
try {
    global $conexao;
    $query = "SELECT f.*, u.nome as usuario 
              FROM financeiro f 
              JOIN usuarios u ON f.usuario_id = u.id 
              WHERE DATE(f.data_registro) = CURDATE() AND f.tipo = 'entrada'
              ORDER BY f.data_registro DESC";
    $stmt = $conexao->prepare($query);
    $stmt->execute();
    $vendas_hoje = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calcular totais
    $total_hoje = 0;
    $total_dinheiro = 0;
    $total_cartao = 0;
    $total_pix = 0;
    
    foreach ($vendas_hoje as $venda) {
        $total_hoje += $venda['valor'];
        
        switch ($venda['forma_pagamento']) {
            case 'dinheiro':
                $total_dinheiro += $venda['valor'];
                break;
            case 'cartao':
                $total_cartao += $venda['valor'];
                break;
            case 'pix':
                $total_pix += $venda['valor'];
                break;
        }
    }
    
} catch (PDOException $e) {
    $vendas_hoje = [];
    $mensagem = "Erro ao carregar vendas: " . $e->getMessage();
    $tipo_mensagem = "erro";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Balconista</title>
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
            background-color: #f5f5f5;
            color: var(--dark);
            line-height: 1.6;
        }

        .container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            background-color: var(--dark);
            color: white;
            padding: 15px 0;
            margin-bottom: 20px;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .logo a {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .card-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
        }

        .pedidos-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 20px;
        }

        .pedido-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .pedido-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .pedido-id {
            font-weight: 700;
            color: var(--dark);
        }

        .pedido-status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-pendente { background-color: #FFF3CD; color: #856404; }
        .status-preparando { background-color: #D1ECF1; color: #0C5460; }
        .status-caminho { background-color: #c8e6c9; color: #2e7d32; }
        .status-entregue { background-color: #D4EDDA; color: #155724; }
        .status-cancelado { background-color: #F8D7DA; color: #721C24; }

        .pedido-info {
            margin-bottom: 15px;
        }

        .pedido-cliente {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .pedido-items {
            margin-bottom: 15px;
        }

        .pedido-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            padding: 5px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .pedido-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary { background-color: var(--primary); color: var(--dark); }
        .btn-success { background-color: var(--success); color: white; }
        .btn-info { background-color: var(--info); color: white; }
        .btn-danger { background-color: var(--danger); color: white; }

        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .produtos-container {
            margin-top: 30px;
        }

        .produto-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: var(--success);
        }

        input:checked + .slider:before {
            transform: translateX(26px);
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: white;
            margin: 10% auto;
            padding: 20px;
            border-radius: 10px;
            width: 80%;
            max-width: 500px;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: black;
        }
        
        /* Novos estilos para o PDV */
        .pdv-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .pdv-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }
        
        .categorias-pdv {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .categoria-btn {
            padding: 8px 15px;
            background: #f0f0f0;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .categoria-btn.active {
            background: var(--primary);
            color: var(--dark);
        }
        
        .produtos-pdv {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 10px;
            max-height: 300px;
            overflow-y: auto;
        }
        
        .produto-pdv {
            background: white;
            border: 1px solid #eee;
            border-radius: 5px;
            padding: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .produto-pdv:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .produto-pdv img {
            max-width: 50px;
            max-height: 50px;
            margin-bottom: 5px;
        }
        
        .carrinho-pdv {
            background: #f9f9f9;
            border-radius: 5px;
            padding: 15px;
        }
        
        .itens-carrinho {
            max-height: 200px;
            overflow-y: auto;
            margin-bottom: 15px;
        }
        
        .item-carrinho {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .total-pdv {
            font-weight: bold;
            font-size: 1.2em;
            margin: 10px 0;
        }
        
        .acoes-pdv {
            display: flex;
            gap: 10px;
        }
        
        .btn-pdv {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
        }
        
        .btn-pdv-primary {
            background: var(--primary);
            color: var(--dark);
        }
        
        .btn-pdv-success {
            background: var(--success);
            color: white;
        }
        
        .btn-pdv-danger {
            background: var(--danger);
            color: white;
        }
        
        /* Modal para finalizar venda */
        .modal-pdv {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content-pdv {
            background-color: white;
            margin: 10% auto;
            padding: 20px;
            border-radius: 10px;
            width: 80%;
            max-width: 500px;
        }
        
        /* Abas de navegação */
        .abas {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
        }
        
        .aba {
            padding: 10px 20px;
            cursor: pointer;
            background: #f5f5f5;
            border-radius: 5px 5px 0 0;
            margin-right: 5px;
        }
        
        .aba.ativa {
            background: var(--primary);
            color: var(--dark);
            font-weight: bold;
        }
        
        .conteudo-aba {
            display: none;
        }
        
        .conteudo-aba.ativa {
            display: block;
        }
        
        /* Estilos para o financeiro */
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .mensagem {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .mensagem.sucesso {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .mensagem.erro {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .financeiro-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 20px;
        }

        @media (max-width: 768px) {
            .financeiro-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <a href="dashboard.php">Painel Balconista</a>
            </div>
            <div class="user-info">
                <span>Olá, <?php echo $_SESSION['user_name']; ?></span>
                <button class="btn btn-primary" onclick="abrirModalSenha()">Alterar Senha</button>
                <a href="../logout.php" class="btn btn-danger">Sair</a>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="dashboard-header">
            <h1>Dashboard - Balconista</h1>
            <span><?php echo date('d/m/Y H:i:s'); ?></span>
        </div>
        
        <!-- Abas de navegação -->
        <div class="abas">
            <div class="aba ativa" onclick="mostrarAba('dashboard')">Dashboard</div>
            <div class="aba" onclick="mostrarAba('financeiro')">Financeiro</div>
        </div>

        <!-- Conteúdo da aba Dashboard -->
        <div id="dashboard" class="conteudo-aba ativa">
            <div class="dashboard-cards">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Pedidos Pendentes</div>
                        <i class="fas fa-clock" style="color: var(--primary);"></i>
                    </div>
                    <div class="card-value">
                        <?php 
                        $stmt = $conexao->prepare("SELECT COUNT(*) as total FROM pedidos WHERE status = 'pendente'");
                        $stmt->execute();
                        $result = $stmt->fetch(PDO::FETCH_ASSOC);
                        echo $result['total'];
                        ?>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Em Preparação</div>
                        <i class="fas fa-utensils" style="color: var(--info);"></i>
                    </div>
                    <div class="card-value">
                        <?php 
                        $stmt = $conexao->prepare("SELECT COUNT(*) as total FROM pedidos WHERE status = 'preparando'");
                        $stmt->execute();
                        $result = $stmt->fetch(PDO::FETCH_ASSOC);
                        echo $result['total'];
                        ?>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Para Entrega</div>
                        <i class="fas fa-motorcycle" style="color: var(--success);"></i>
                    </div>
                    <div class="card-value">
                        <?php 
                        $stmt = $conexao->prepare("SELECT COUNT(*) as total FROM pedidos WHERE status = 'caminho'");
                        $stmt->execute();
                        $result = $stmt->fetch(PDO::FETCH_ASSOC);
                        echo $result['total'];
                        ?>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Total Hoje</div>
                        <i class="fas fa-shopping-bag" style="color: var(--secondary);"></i>
                    </div>
                    <div class="card-value">
                        <?php 
                        $stmt = $conexao->prepare("SELECT COUNT(*) as total FROM pedidos WHERE DATE(data_pedido) = CURDATE()");
                        $stmt->execute();
                        $result = $stmt->fetch(PDO::FETCH_ASSOC);
                        echo $result['total'];
                        ?>
                    </div>
                </div>
            </div>

            <h2>Ponto de Venda</h2>
            <div class="pdv-container">
                <div class="pdv-grid">
                    <div>
                        <h3>Produtos</h3>
                        <div class="categorias-pdv">
                            <button class="categoria-btn active" data-categoria="todos">Todos</button>
                            <?php foreach ($categorias_pdv as $categoria): ?>
                                <button class="categoria-btn" data-categoria="<?php echo $categoria['id']; ?>">
                                    <?php echo htmlspecialchars($categoria['nome']); ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="produtos-pdv">
                            <?php foreach ($produtos_pdv as $produto): ?>
                                <div class="produto-pdv" data-id="<?php echo $produto['id']; ?>" 
                                    data-nome="<?php echo htmlspecialchars($produto['nome']); ?>" 
                                    data-preco="<?php echo $produto['preco']; ?>"
                                    data-categoria="<?php echo $produto['id_categoria']; ?>">
                                    <?php if (!empty($produto['foto'])): ?>
                                        <img src="../<?php echo $produto['foto']; ?>" alt="<?php echo htmlspecialchars($produto['nome']); ?>">
                                    <?php else: ?>
                                        <i class="fas fa-image" style="font-size: 24px;"></i>
                                    <?php endif; ?>
                                    <div><?php echo htmlspecialchars($produto['nome']); ?></div>
                                    <div>R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="carrinho-pdv">
                        <h3>Carrinho</h3>
                        <div class="itens-carrinho" id="itensCarrinho">
                            </div>
                        
                        <div class="total-pdv" id="totalCarrinho">
                            Total: R$ 0,00
                        </div>
                        
                        <div class="acoes-pdv">
                            <button class="btn-pdv btn-pdv-danger" id="btnLimparCarrinho">Limpar</button>
                            <button class="btn-pdv btn-pdv-success" id="btnFinalizarVenda">Finalizar Venda</button>
                        </div>
                    </div>
                </div>
            </div>

            <h2>Pedidos em Andamento</h2>
            <div class="pedidos-container">
                <?php foreach ($pedidos as $pedido): ?>
                    <div class="pedido-card">
                        <div class="pedido-header">
                            <div class="pedido-id">Pedido #<?php echo $pedido['id']; ?></div>
                            <div class="pedido-status status-<?php echo strtolower($pedido['status']); ?>">
                                <?php 
                                $statusText = [
                                    'pendente' => 'Pendente',
                                    'preparando' => 'Preparando',
                                    'caminho' => 'A Caminho',
                                    'entregue' => 'Entregue',
                                    'cancelado' => 'Cancelado'
                                ];
                                echo $statusText[strtolower($pedido['status'])] ?? $pedido['status']; 
                                ?>
                            </div>
                        </div>
                        <div class="pedido-info">
                            <div class="pedido-cliente">Cliente: <?php echo htmlspecialchars($pedido['cliente_nome']); ?></div>
                            <div>Data: <?php echo date('d/m/Y H:i', strtotime($pedido['data_pedido'])); ?></div>
                            <div>Total: R$ <?php echo number_format($pedido['total'], 2, ',', '.'); ?></div>
                            <div>Tipo: 
                                <?php 
                                $tipoEntrega = [
                                    'retirada' => 'Retirada',
                                    'comer_no_local' => 'Consumir no Local',
                                    'entrega' => 'Entrega'
                                ];
                                echo $tipoEntrega[$pedido['tipo_entrega']] ?? $pedido['tipo_entrega']; 
                                ?>
                            </div>
                            <?php if (!empty($pedido['endereco_entrega'])): ?>
                                <div>Endereço: <?php echo htmlspecialchars($pedido['endereco_entrega']); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="pedido-items">
                            <strong>Itens:</strong>
                            <?php 
                            $stmt_itens = $conexao->prepare("
                                SELECT pi.*, p.nome 
                                FROM pedido_itens pi 
                                JOIN produtos p ON pi.produto_id = p.id 
                                WHERE pi.pedido_id = :pedido_id
                            ");
                            $stmt_itens->bindParam(':pedido_id', $pedido['id']);
                            $stmt_itens->execute();
                            $itens = $stmt_itens->fetchAll(PDO::FETCH_ASSOC);
                            
                            foreach ($itens as $item): 
                            ?>
                                <div class="pedido-item">
                                    <span><?php echo $item['quantidade']; ?>x <?php echo htmlspecialchars($item['nome']); ?></span>
                                    <span>R$ <?php echo number_format($item['preco_unitario'] * $item['quantidade'], 2, ',', '.'); ?></span>
                                </div>
                                <?php if (!empty($item['observacao'])): ?>
                                    <div style="font-size: 0.9em; color: #666; margin-left: 20px;">
                                        Obs: <?php echo htmlspecialchars($item['observacao']); ?>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>

                        <div class="pedido-actions">
                            <?php if ($pedido['status'] == 'pendente'): ?>
                                <button class="btn btn-primary" onclick="atualizarStatus(<?php echo $pedido['id']; ?>, 'preparando')">
                                    <i class="fas fa-utensils"></i> Em Preparação
                                </button>
                                <button class="btn btn-success" 
                                        onclick="atualizarStatus(<?php echo $pedido['id']; ?>, 'finalizado')">
                                    <i class="fas fa-check"></i> Finalizar
                                </button>
                            <?php elseif ($pedido['status'] == 'preparando'): ?>
                                <?php if ($pedido['tipo_entrega'] == 'entrega'): ?>
                                    <button class="btn btn-success" onclick="atualizarStatus(<?php echo $pedido['id']; ?>, 'caminho')">
                                        <i class="fas fa-motorcycle"></i> Saiu para Entrega
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-success" onclick="atualizarStatus(<?php echo $pedido['id']; ?>, 'finalizado')">
                                        <i class="fas fa-check"></i> Finalizar
                                    </button>
                                <?php endif; ?>
                            <?php elseif ($pedido['status'] == 'caminho'): ?>
                                <button class="btn btn-info" onclick="atualizarStatus(<?php echo $pedido['id']; ?>, 'entregue')">
                                    <i class="fas fa-check-circle"></i> Marcar como Entregue
                                </button>
                            <?php endif; ?>
                            
                            <button class="btn btn-danger" onclick="cancelarPedido(<?php echo $pedido['id']; ?>)">
                                <i class="fas fa-times"></i> Cancelar
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="produtos-container">
                <h2>Gerenciar Produtos</h2>
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Ativar/Desativar Produtos</div>
                    </div>
                    <div class="card-content">
                    <?php foreach ($produtos as $produto): ?>
                        <div class="produto-item">
                            <span><?php echo htmlspecialchars($produto['nome']); ?> - R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></span>
                            <label class="switch">
                                <input type="checkbox" id="produto-<?php echo $produto['id']; ?>" 
                                    <?php echo $produto['ativo'] ? 'checked' : ''; ?> 
                                    onchange="toggleProduto(<?php echo $produto['id']; ?>, this.checked)">
                                <span class="slider"></span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Conteúdo da aba Financeiro -->
        <div id="financeiro" class="conteudo-aba">
            <h2>Controle Financeiro</h2>
            
            <?php if (!empty($mensagem)): ?>
                <div class="mensagem <?php echo $tipo_mensagem; ?>">
                    <?php echo $mensagem; ?>
                </div>
            <?php endif; ?>

            <div class="dashboard-cards">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Vendas Hoje</div>
                        <i class="fas fa-shopping-bag" style="color: var(--secondary);"></i>
                    </div>
                    <div class="card-value">
                        R$ <?php echo number_format($total_hoje, 2, ',', '.'); ?>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Em Dinheiro</div>
                        <i class="fas fa-money-bill-wave" style="color: var(--success);"></i>
                    </div>
                    <div class="card-value">
                        R$ <?php echo number_format($total_dinheiro, 2, ',', '.'); ?>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Cartão</div>
                        <i class="fas fa-credit-card" style="color: var(--info);"></i>
                    </div>
                    <div class="card-value">
                        R$ <?php echo number_format($total_cartao, 2, ',', '.'); ?>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-title">PIX</div>
                        <i class="fas fa-qrcode" style="color: var(--primary);"></i>
                    </div>
                    <div class="card-value">
                        R$ <?php echo number_format($total_pix, 2, ',', '.'); ?>
                    </div>
                </div>
            </div>

            <div class="financeiro-grid">
                <div>
                    <div class="card">
                        <div class="card-header">
                            <h2>Registrar Venda</h2>
                        </div>
                        <div class="card-content">
                            <form method="POST" action="">
                                <div class="form-group">
                                    <label for="valor_total">Valor Total (R$)</label>
                                    <input type="text" id="valor_total" name="valor_total" required 
                                           placeholder="0,00" onkeyup="formatarMoeda(this)">
                                </div>

                                <div class="form-group">
                                    <label for="forma_pagamento">Forma de Pagamento</label>
                                    <select id="forma_pagamento" name="forma_pagamento" required>
                                        <option value="dinheiro">Dinheiro</option>
                                        <option value="cartao">Cartão</option>
                                        <option value="pix">PIX</option>
                                    </select>
                                </div>

                                <div class="form-group" id="grupo_valor_recebido">
                                    <label for="valor_recebido">Valor Recebido (R$)</label>
                                    <input type="text" id="valor_recebido" name="valor_recebido" 
                                           placeholder="0,00" onkeyup="formatarMoeda(this)">
                                </div>

                                <div class="form-group">
                                    <label for="observacoes">Observações (Opcional)</label>
                                    <textarea id="observacoes" name="observacoes" rows="3"></textarea>
                                </div>

                                <button type="submit" name="registrar_venda" class="btn btn-success btn-block">
                                    <i class="fas fa-cash-register"></i> Registrar Venda
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="card">
                        <div class="card-header">
                            <h2>Vendas de Hoje - <?php echo date('d/m/Y'); ?></h2>
                        </div>
                        <div class="card-content">
                            <?php if (!empty($vendas_hoje)): ?>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Hora</th>
                                            <th>Valor</th>
                                            <th>Pagamento</th>
                                            <th>Troco</th>
                                            <th>Balconista</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($vendas_hoje as $venda): ?>
                                            <tr>
                                                <td><?php echo date('H:i', strtotime($venda['data_registro'])); ?></td>
                                                <td>R$ <?php echo number_format($venda['valor'], 2, ',', '.'); ?></td>
                                                <td>
                                                    <?php 
                                                    switch ($venda['forma_pagamento']) {
                                                        case 'dinheiro': echo 'Dinheiro'; break;
                                                        case 'cartao': echo 'Cartão'; break;
                                                        case 'pix': echo 'PIX'; break;
                                                        default: echo $venda['forma_pagamento'];
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php if ($venda['forma_pagamento'] === 'dinheiro' && $venda['troco'] > 0): ?>
                                                        R$ <?php echo number_format($venda['troco'], 2, ',', '.'); ?>
                                                    <?php else: ?>
                                                        -
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($venda['usuario']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <p>Nenhuma venda registrada hoje.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="cancelModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h3>Cancelar Pedido</h3>
            <p>Informe o motivo do cancelamento:</p>
            <textarea id="motivoCancelamento" rows="4" style="width: 100%; margin: 10px 0; padding: 10px;"></textarea>
            <button class="btn btn-danger" onclick="confirmarCancelamento()">Confirmar Cancelamento</button>
        </div>
    </div>
    
    <div id="modalFinalizarVenda" class="modal-pdv modal">
        <div class="modal-content-pdv modal-content">
            <span class="close">&times;</span>
            <h3>Finalizar Venda</h3>
            <form id="formFinalizarVenda">
                <div>
                    <label for="tipoVenda">Tipo de Venda:</label>
                    <select id="tipoVenda" name="tipoVenda" required>
                        <option value="balcao">Balcão</option>
                        <option value="mesa">Mesa</option>
                        <option value="viagem">Viagem</option>
                    </select>
                </div>
                <div id="campoMesa" style="display: none;">
                    <label for="numeroMesa">Número da Mesa:</label>
                    <input type="number" id="numeroMesa" name="numeroMesa" min="1">
                </div>
                <div>
                    <label for="formaPagamento">Forma de Pagamento:</label>
                    <select id="formaPagamento" name="formaPagamento" required>
                        <option value="dinheiro">Dinheiro</option>
                        <option value="cartao">Cartão</option>
                        <option value="pix">PIX</option>
                    </select>
                </div>
                <div id="campoTroco" style="display: none;">
                    <label for="valorRecebidoPdv">Valor Recebido:</label>
                    <input type="number" id="valorRecebidoPdv" name="valorRecebido" step="0.01" min="0">
                </div>
                <button type="submit" class="btn-pdv btn-pdv-success">Confirmar Venda</button>
            </form>
        </div>
    </div>

    <div id="modalSenha" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h3>Alterar Senha</h3>
            <form id="formSenha">
                <div>
                    <label for="senha_atual">Senha Atual:</label>
                    <input type="password" id="senha_atual" name="senha_atual" required>
                </div>
                <div>
                    <label for="nova_senha">Nova Senha:</label>
                    <input type="password" id="nova_senha" name="nova_senha" required>
                </div>
                <div>
                    <label for="confirmar_senha">Confirmar Nova Senha:</label>
                    <input type="password" id="confirmar_senha" name="confirmar_senha" required>
                </div>
                <button type="submit" class="btn btn-success">Alterar Senha</button>
            </form>
        </div>
    </div>

    <script>
        let pedidoParaCancelar = null;
        let carrinho = [];

        function atualizarStatus(pedidoId, novoStatus) {
            fetch('../atualizar_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `pedido_id=${pedidoId}&novo_status=${novoStatus}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Status atualizado com sucesso!');
                    location.reload();
                } else {
                    alert('Erro ao atualizar status: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Erro ao atualizar status');
            });
        }

        function toggleProduto(produtoId, ativo) {
            fetch('../toggle_produto.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `produto_id=${produtoId}&ativo=${ativo ? 1 : 0}`
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    alert('Erro ao atualizar produto: ' + data.message);
                    // Revert the switch
                    document.getElementById('produto-' + produtoId).checked = !ativo;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Erro ao atualizar produto');
                // Revert the switch
                document.getElementById('produto-' + produtoId).checked = !ativo;
            });
        }

        function cancelarPedido(pedidoId) {
            pedidoParaCancelar = pedidoId;
            document.getElementById('cancelModal').style.display = 'block';
        }

        function confirmarCancelamento() {
            const motivo = document.getElementById('motivoCancelamento').value;
            if (!motivo) {
                alert('Por favor, informe o motivo do cancelamento.');
                return;
            }

            fetch('../atualizar_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `pedido_id=${pedidoParaCancelar}&novo_status=cancelado&motivo=${encodeURIComponent(motivo)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Pedido cancelado com sucesso!');
                    document.getElementById('cancelModal').style.display = 'none';
                    location.reload();
                } else {
                    alert('Erro ao cancelar pedido: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Erro ao cancelar pedido');
            });
        }
        
        // --- Novo script para o PDV ---
        
        // Filtrar produtos por categoria
        document.querySelectorAll('.categoria-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.categoria-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                const categoriaId = this.getAttribute('data-categoria');
                
                document.querySelectorAll('.produto-pdv').forEach(produto => {
                    if (categoriaId === 'todos' || produto.getAttribute('data-categoria') === categoriaId) {
                        produto.style.display = 'block';
                    } else {
                        produto.style.display = 'none';
                    }
                });
            });
        });
        
        // Adicionar produto ao carrinho
        document.querySelectorAll('.produto-pdv').forEach(produto => {
            produto.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const nome = this.getAttribute('data-nome');
                const preco = parseFloat(this.getAttribute('data-preco'));
                
                const itemExistente = carrinho.find(item => item.id === id);
                
                if (itemExistente) {
                    itemExistente.quantidade++;
                } else {
                    carrinho.push({
                        id: id,
                        nome: nome,
                        preco: preco,
                        quantidade: 1
                    });
                }
                
                atualizarCarrinho();
            });
        });
        
        // Atualizar exibição do carrinho
        function atualizarCarrinho() {
            const itensCarrinho = document.getElementById('itensCarrinho');
            const totalCarrinho = document.getElementById('totalCarrinho');
            
            itensCarrinho.innerHTML = '';
            let total = 0;
            
            carrinho.forEach((item, index) => {
                const subtotal = item.preco * item.quantidade;
                total += subtotal;
                
                const divItem = document.createElement('div');
                divItem.className = 'item-carrinho';
                divItem.innerHTML = `
                    <div>
                        ${item.nome} 
                        <button onclick="alterarQuantidade(${index}, -1)">-</button>
                        ${item.quantidade}
                        <button onclick="alterarQuantidade(${index}, 1)">+</button>
                    </div>
                    <div>R$ ${subtotal.toFixed(2).replace('.', ',')}</div>
                `;
                
                itensCarrinho.appendChild(divItem);
            });
            
            totalCarrinho.textContent = `Total: R$ ${total.toFixed(2).replace('.', ',')}`;
        }
        
        // Alterar quantidade de um item no carrinho
        function alterarQuantidade(index, alteracao) {
            carrinho[index].quantidade += alteracao;
            
            if (carrinho[index].quantidade <= 0) {
                carrinho.splice(index, 1);
            }
            
            atualizarCarrinho();
        }
        
        // Limpar carrinho
        document.getElementById('btnLimparCarrinho').addEventListener('click', function() {
            carrinho = [];
            atualizarCarrinho();
        });
        
        // Finalizar venda
        document.getElementById('btnFinalizarVenda').addEventListener('click', function() {
            if (carrinho.length === 0) {
                alert('Adicione produtos ao carrinho antes de finalizar a venda.');
                return;
            }
            
            document.getElementById('modalFinalizarVenda').style.display = 'block';
        });
        
        // Mostrar/ocultar campos conforme seleção
        document.getElementById('tipoVenda').addEventListener('change', function() {
            document.getElementById('campoMesa').style.display = 
                this.value === 'mesa' ? 'block' : 'none';
        });
        
        document.getElementById('formaPagamento').addEventListener('change', function() {
            document.getElementById('campoTroco').style.display = 
                this.value === 'dinheiro' ? 'block' : 'none';
        });
        
        // Enviar venda
        document.getElementById('formFinalizarVenda').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formaPagamento = document.getElementById('formaPagamento').value;
            const tipoVenda = document.getElementById('tipoVenda').value;
            const numeroMesa = (tipoVenda === 'mesa') ? document.getElementById('numeroMesa').value : null;
            const valorRecebido = (formaPagamento === 'dinheiro') ? document.getElementById('valorRecebidoPdv').value : null;
            
            // Calcular total
            const total = carrinho.reduce((acc, item) => acc + (item.preco * item.quantidade), 0);
            
            // Preparar dados para enviar
            const dadosVenda = {
                itens: carrinho,
                total: total,
                forma_pagamento: formaPagamento,
                tipo_venda: tipoVenda,
                numero_mesa: numeroMesa,
                valor_recebido: valorRecebido
            };
            
            // Enviar para o servidor
            fetch('../registrar_venda_pdv.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(dadosVenda)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Venda registrada com sucesso!');
                    document.getElementById('modalFinalizarVenda').style.display = 'none';
                    carrinho = [];
                    atualizarCarrinho();
                } else {
                    alert('Erro ao registrar venda: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Erro ao registrar venda');
            });
        });
        
        // Fechar modais
        document.querySelectorAll('.close').forEach(closeBtn => {
            closeBtn.addEventListener('click', function() {
                this.closest('.modal').style.display = 'none';
            });
        });

        // Fechar modais quando clicar fora
        window.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        });

        // --- Script para Alterar Senha ---

        // Abrir modal de senha
        function abrirModalSenha() {
            document.getElementById('modalSenha').style.display = 'block';
        }

        // Alterar senha
        document.getElementById('formSenha').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('../alterar_senha.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    document.getElementById('modalSenha').style.display = 'none';
                    document.getElementById('formSenha').reset();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Erro ao alterar senha');
            });
        });
        
        // Função para mostrar/ocultar abas
        function mostrarAba(abaId) {
            // Esconder todos os conteúdos de aba
            document.querySelectorAll('.conteudo-aba').forEach(aba => {
                aba.classList.remove('ativa');
            });
            
            // Mostrar a aba selecionada
            document.getElementById(abaId).classList.add('ativa');
            
            // Atualizar a navegação de abas
            document.querySelectorAll('.aba').forEach(aba => {
                aba.classList.remove('ativa');
            });
            
            // Ativar a aba clicada
            event.target.classList.add('ativa');
        }
        
        // Formatador de moeda para o financeiro
        function formatarMoeda(campo) {
            let valor = campo.value.replace(/\D/g, '');
            valor = (valor / 100).toFixed(2) + '';
            valor = valor.replace(".", ",");
            valor = valor.replace(/(\d)(\d{3})(\d{3}),/g, "$1.$2.$3,");
            valor = valor.replace(/(\d)(\d{3}),/g, "$1.$2,");
            campo.value = valor ? 'R$ ' + valor : '';
        }

        // Mostrar/ocultar campo de valor recebido conforme forma de pagamento
        document.getElementById('forma_pagamento').addEventListener('change', function() {
            const grupoValorRecebido = document.getElementById('grupo_valor_recebido');
            const inputValorRecebido = document.getElementById('valor_recebido');
            
            if (this.value === 'dinheiro') {
                grupoValorRecebido.style.display = 'block';
                inputValorRecebido.setAttribute('required', 'required');
            } else {
                grupoValorRecebido.style.display = 'none';
                inputValorRecebido.removeAttribute('required');
                inputValorRecebido.value = '';
            }
        });

        // Inicializar estado do campo valor recebido
        document.addEventListener('DOMContentLoaded', function() {
            const formaPagamento = document.getElementById('forma_pagamento');
            if (formaPagamento && formaPagamento.value !== 'dinheiro') {
                document.getElementById('grupo_valor_recebido').style.display = 'none';
            }
        });
    </script>
</body>
</html>