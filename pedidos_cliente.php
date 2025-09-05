<?php
require_once 'conexao.php';
require_once 'auth.php';
requireClient();

<?php
// ... código existente ...

// Adicionar esta função antes do HTML para buscar o status atualizado
function getStatusText($status) {
    $statusText = [
        'pendente' => 'Pendente',
        'preparando' => 'Preparando',
        'caminho' => 'A Caminho',
        'entregue' => 'Entregue',
        'cancelado' => 'Cancelado'
    ];
    return $statusText[strtolower($status)] ?? $status;
}

// Adicionar esta função para buscar o tempo estimado
function getTempoEstimado($status) {
    $tempos = [
        'pendente' => 'Aguardando confirmação',
        'preparando' => '20-30 minutos',
        'caminho' => '10-15 minutos',
        'entregue' => 'Entregue',
        'cancelado' => 'Pedido cancelado'
    ];
    return $tempos[strtolower($status)] ?? '';
}
?>
// Inicia a sessão se não estiver iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Obtém o ID do usuário logado
$user_id = $_SESSION['user_id'];

// Busca todos os pedidos do cliente
$query = "SELECT p.*, 
                 (SELECT COUNT(*) FROM pedido_itens pi WHERE pi.id_pedido = p.id) as total_itens
          FROM pedidos p 
          WHERE p.id_usuario = :user_id 
          ORDER BY p.data_pedido DESC";
$stmt = $conexao->prepare($query);
$stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Se um pedido específico foi solicitado, busca seus detalhes
$pedido_detalhado = null;
$itens_pedido = [];

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $pedido_id = (int)$_GET['id'];
    
    // Verifica se o pedido pertence ao usuário
    $query = "SELECT * FROM pedidos WHERE id = :pedido_id AND id_usuario = :user_id";
    $stmt = $conexao->prepare($query);
    $stmt->bindParam(':pedido_id', $pedido_id, PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $pedido_detalhado = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($pedido_detalhado) {
        // Busca os itens do pedido
        $query = "SELECT pi.*, p.nome as produto_nome, p.foto as produto_foto 
                  FROM pedido_itens pi 
                  JOIN produtos p ON pi.id_produto = p.id 
                  WHERE pi.id_pedido = :pedido_id";
        $stmt = $conexao->prepare($query);
        $stmt->bindParam(':pedido_id', $pedido_id, PDO::PARAM_INT);
        $stmt->execute();
        $itens_pedido = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Pedidos - Império das Bebidas</title>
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

        /* Orders Styles */
        h1 {
            color: var(--dark);
            margin-bottom: 30px;
            font-size: 2rem;
            text-align: center;
        }

        .orders-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }

        .orders-list {
            flex: 1;
            min-width: 300px;
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .order-details {
            flex: 2;
            min-width: 300px;
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .no-orders {
            text-align: center;
            padding: 50px 0;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
        }

        .no-orders p {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--dark);
        }

        .order-item {
            padding: 15px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }

        .order-item:hover {
            background-color: rgba(255, 195, 0, 0.05);
        }

        .order-item.active {
            background-color: rgba(255, 195, 0, 0.1);
            border-left: 4px solid var(--primary);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .order-id {
            font-weight: 700;
            color: var(--dark);
        }

        .order-date {
            font-size: 0.9rem;
            color: var(--gray);
        }

        .order-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .order-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-pendente {
            background-color: #FFF3CD;
            color: #856404;
        }

        .status-preparando {
            background-color: #D1ECF1;
            color: #0C5460;
        }

        .status-caminho {
            background-color: #D1ECF1;
            color: #0C5460;
        }

        .status-entregue {
            background-color: #D4EDDA;
            color: #155724;
        }

        .status-cancelado {
            background-color: #F8D7DA;
            color: #721C24;
        }

        .order-total {
            font-weight: 700;
            color: var(--primary);
        }

        .order-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
        }

        .order-link:hover {
            text-decoration: underline;
        }

        .detail-header {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(0, 0, 0, 0.05);
        }

        .detail-header h2 {
            color: var(--dark);
            margin-bottom: 10px;
        }

        .detail-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .info-item {
            margin-bottom: 15px;
        }

        .info-label {
            font-weight: 600;
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .info-value {
            color: var(--dark);
            font-weight: 500;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .items-table th, .items-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .items-table th {
            background-color: var(--primary);
            color: var(--dark);
            font-weight: 600;
        }

        .item-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }

        .item-name {
            font-weight: 600;
        }

        .item-obs {
            font-size: 0.9rem;
            color: var(--gray);
            font-style: italic;
        }

        .detail-total {
            text-align: right;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--dark);
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid var(--primary);
        }

        .detail-total span {
            color: var(--primary);
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            margin-bottom: 20px;
            color: var(--dark);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .back-button:hover {
            color: var(--primary);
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

            .orders-container {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 15px;
            }

            h1 {
                font-size: 1.5rem;
            }

            .orders-list, .order-details {
                padding: 20px;
            }

            .detail-info {
                grid-template-columns: 1fr;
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
                    <a href="logout.php" class="button">
                        <i class="fas fa-sign-out-alt"></i> Sair
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Conteúdo Principal -->
    <div class="container">
        <h1><i class="fas fa-clipboard-list"></i> Meus Pedidos</h1>
        
        <?php if (empty($pedidos)): ?>
            <div class="no-orders">
                <p><i class="fas fa-clipboard-list fa-2x" style="color: var(--primary); margin-bottom: 15px;"></i></p>
                <p>Você ainda não fez nenhum pedido.</p>
                <a href="index.php" class="button">
                    <i class="fas fa-utensils"></i> Fazer um Pedido
                </a>
            </div>
        <?php else: ?>
            <div class="orders-container">
                <div class="orders-list">
                    <h2>Histórico de Pedidos</h2>
                    
                    <?php foreach ($pedidos as $pedido): ?>
                        <div class="order-item <?php echo ($pedido_detalhado && $pedido_detalhado['id'] == $pedido['id']) ? 'active' : ''; ?>">
                            <div class="order-header">
                                <span class="order-id">Pedido #<?php echo $pedido['id']; ?></span>
                                <span class="order-date"><?php echo date('d/m/Y', strtotime($pedido['data_pedido'])); ?></span>
                            </div>
                            
                            <div class="order-info">
                                <span class="order-status status-<?php echo strtolower($pedido['status']); ?>">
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
                                </span>
                                <span class="order-total">R$ <?php echo number_format($pedido['total'], 2, ',', '.'); ?></span>
                            </div>
                            
                            <div class="order-info">
                                <span><?php echo $pedido['total_itens']; ?> ite<?php echo $pedido['total_itens'] > 1 ? 'ns' : 'm'; ?></span>
                                <a href="pedidos_cliente.php?id=<?php echo $pedido['id']; ?>" class="order-link">
                                    Ver detalhes <i class="fas fa-chevron-right"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="order-details">
                    <?php if ($pedido_detalhado): ?>
                        <a href="pedidos_cliente.php" class="back-button">
                            <i class="fas fa-arrow-left"></i> Voltar para a lista
                        </a>
                        
                        <div class="detail-header">
                            <h2>Detalhes do Pedido #<?php echo $pedido_detalhado['id']; ?></h2>
                            <span class="order-status status-<?php echo strtolower($pedido_detalhado['status']); ?>">
                                <?php echo $statusText[strtolower($pedido_detalhado['status'])] ?? $pedido_detalhado['status']; ?>
                            </span>
                        </div>
                        
                        <div class="detail-info">
                            <div class="info-item">
                                <div class="info-label">Data do Pedido</div>
                                <div class="info-value"><?php echo date('d/m/Y H:i', strtotime($pedido_detalhado['data_pedido'])); ?></div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">Tipo de Entrega</div>
                                <div class="info-value">
                                    <?php 
                                    $tipoEntrega = [
                                        'retirada' => 'Retirada no Local',
                                        'comer_aqui' => 'Comer Aqui',
                                        'entrega' => 'Entrega'
                                    ];
                                    echo $tipoEntrega[$pedido_detalhado['tipo_entrega']] ?? $pedido_detalhado['tipo_entrega']; 
                                    ?>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">Forma de Pagamento</div>
                                <div class="info-value">
                                    <?php 
                                    $formaPagamento = [
                                        'dinheiro' => 'Dinheiro',
                                        'cartao' => 'Cartão',
                                        'pix' => 'PIX'
                                    ];
                                    echo $formaPagamento[$pedido_detalhado['forma_pagamento']] ?? $pedido_detalhado['forma_pagamento']; 
                                    ?>
                                </div>
                            </div>
                            
                            <?php if (!empty($pedido_detalhado['endereco_entrega'])): ?>
                                <div class="info-item">
                                    <div class="info-label">Endereço de Entrega</div>
                                    <div class="info-value"><?php echo htmlspecialchars($pedido_detalhado['endereco_entrega']); ?></div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($pedido_detalhado['observacao'])): ?>
                                <div class="info-item">
                                    <div class="info-label">Observações</div>
                                    <div class="info-value"><?php echo htmlspecialchars($pedido_detalhado['observacao']); ?></div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <h3>Itens do Pedido</h3>
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>Quantidade</th>
                                    <th>Preço Unitário</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($itens_pedido as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="item-name"><?php echo htmlspecialchars($item['produto_nome']); ?></div>
                                            <?php if (!empty($item['observacao'])): ?>
                                                <div class="item-obs">Obs: <?php echo htmlspecialchars($item['observacao']); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $item['quantidade']; ?></td>
                                        <td>R$ <?php echo number_format($item['preco_unitario'], 2, ',', '.'); ?></td>
                                        <td>R$ <?php echo number_format($item['preco_unitario'] * $item['quantidade'], 2, ',', '.'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        
                        <div class="detail-total">
                            Total: <span>R$ <?php echo number_format($pedido_detalhado['total'], 2, ',', '.'); ?></span>
                        </div>
                    <?php else: ?>
                        <div style="text-align: center; padding: 40px 0;">
                            <i class="fas fa-clipboard-list fa-3x" style="color: var(--primary); margin-bottom: 15px;"></i>
                            <p>Selecione um pedido para visualizar os detalhes</p>
                        </div>
                    <?php endif; ?>
                </div>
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
</html> <?php if ($pedido_detalhado && $pedido_detalhado['status'] != 'entregue' && $pedido_detalhado['status'] != 'cancelado'): ?>
<div class="order-timeline">
    <h3>Andamento do Pedido</h3>
    <div class="timeline">
        <div class="timeline-step <?php echo $pedido_detalhado['status'] == 'pendente' ? 'active' : ($pedido_detalhado['status'] != 'pendente' ? 'completed' : ''); ?>">
            <div class="timeline-icon">
                <i class="fas fa-receipt"></i>
            </div>
            <div class="timeline-content">
                <h4>Pedido Recebido</h4>
                <p>Seu pedido foi recebido e está sendo processado</p>
            </div>
        </div>
        <div class="timeline-step <?php echo $pedido_detalhado['status'] == 'preparando' ? 'active' : ($pedido_detalhado['status'] == 'caminho' || $pedido_detalhado['status'] == 'entregue' ? 'completed' : ''); ?>">
            <div class="timeline-icon">
                <i class="fas fa-utensils"></i>
            </div>
            <div class="timeline-content">
                <h4>Preparando</h4>
                <p>Seu pedido está sendo preparado</p>
                <?php if ($pedido_detalhado['status'] == 'preparando'): ?>
                <p class="time-estimate">Tempo estimado: <?php echo getTempoEstimado('preparando'); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php if ($pedido_detalhado['tipo_entrega'] == 'entrega'): ?>
        <div class="timeline-step <?php echo $pedido_detalhado['status'] == 'caminho' ? 'active' : ($pedido_detalhado['status'] == 'entregue' ? 'completed' : ''); ?>">
            <div class="timeline-icon">
                <i class="fas fa-motorcycle"></i>
            </div>
            <div class="timeline-content">
                <h4>Saiu para Entrega</h4>
                <p>Seu pedido está a caminho</p>
                <?php if ($pedido_detalhado['status'] == 'caminho'): ?>
                <p class="time-estimate">Tempo estimado: <?php echo getTempoEstimado('caminho'); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php else: ?>
        <div class="timeline-step <?php echo $pedido_detalhado['status'] == 'caminho' ? 'active' : ($pedido_detalhado['status'] == 'entregue' ? 'completed' : ''); ?>">
            <div class="timeline-icon">
                <i class="fas fa-store"></i>
            </div>
            <div class="timeline-content">
                <h4>Pronto para Retirada</h4>
                <p>Seu pedido está pronto</p>
            </div>
        </div>
        <?php endif; ?>
        <div class="timeline-step <?php echo $pedido_detalhado['status'] == 'entregue' ? 'completed' : ''; ?>">
            <div class="timeline-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="timeline-content">
                <h4>Concluído</h4>
                <p>Pedido finalizado</p>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>