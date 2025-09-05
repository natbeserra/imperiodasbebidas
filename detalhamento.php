<?php
require_once 'conexao.php';

// Verifica se o ID do produto foi passado
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Produto inválido.');
}

$idProduto = (int)$_GET['id'];

// Busca as informações do produto
$query = "SELECT p.*, c.nome AS categoria_nome FROM produtos p LEFT JOIN categorias c ON p.id_categoria = c.id WHERE p.id = :id";
$stmt = $conexao->prepare($query);
$stmt->bindParam(':id', $idProduto, PDO::PARAM_INT);
$stmt->execute();
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    die('Produto não encontrado.');
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($produto['nome']); ?> - Império Das Bebidas</title>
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

        main {
            flex: 1;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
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
        }

        .button:hover {
            background-color: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Product Details */
        .back-button {
            display: inline-flex;
            align-items: center;
            margin: 20px 0;
            color: var(--dark);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .back-button:hover {
            color: var(--primary);
        }

        .back-button svg {
            margin-right: 8px;
            fill: currentColor;
        }

        .product-details {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            margin: 30px 0;
        }

        .product-details .image {
            flex: 1;
            min-width: 300px;
            max-width: 400px;
            background: linear-gradient(135deg, var(--light) 0%, #f5f5f5 100%);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            margin: 0 auto;
        }

        .product-details .image img {
            max-width: 100%;
            max-height: 300px;
            object-fit: contain;
            display: block;
            filter: drop-shadow(0 5px 15px rgba(0, 0, 0, 0.1));
        }

        .product-details .info {
            flex: 1;
            min-width: 300px;
        }

        .product-details h1 {
            font-size: 2rem;
            margin-bottom: 15px;
            color: var(--dark);
        }

        .product-details .category {
            display: inline-block;
            background-color: var(--primary);
            color: var(--dark);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .product-details .price {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 25px;
        }

        .product-details .description {
            font-size: 1.1rem;
            line-height: 1.7;
            margin-bottom: 30px;
            color: var(--dark);
            opacity: 0.9;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            margin: 25px 0;
        }

        .quantity-btn {
            background: var(--primary);
            color: var(--dark);
            border: none;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border-radius: 50%;
            font-size: 1.2rem;
            font-weight: bold;
            transition: all 0.3s;
        }

        .quantity-btn:hover {
            background: var(--secondary);
            transform: scale(1.05);
        }

        #quantidade {
            width: 70px;
            text-align: center;
            margin: 0 15px;
            padding: 10px;
            border: 2px solid var(--gray);
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
        }

        #quantidade:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 195, 0, 0.3);
        }

        /* Footer */
        footer {
            background-color: var(--dark);
            color: white;
            padding: 30px 0;
            text-align: center;
        }

        .footer-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .copyrights {
            color: var(--light);
            opacity: 0.7;
            font-size: 0.9rem;
        }

        .copyrights a {
            color: var(--primary);
            margin: 0 5px;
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

            .product-details {
                flex-direction: column;
                gap: 30px;
            }

            .product-details .image,
            .product-details .info {
                min-width: 100%;
            }
        }

        @media (max-width: 480px) {
            .product-details h1 {
                font-size: 1.7rem;
            }

            .product-details .price {
                font-size: 1.7rem;
            }

            .quantity-selector {
                margin: 20px 0;
            }

            .quantity-btn {
                width: 35px;
                height: 35px;
                font-size: 1rem;
            }

            #quantidade {
                width: 60px;
                margin: 0 10px;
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
                    <li class="contato"><a href="contato.php"><i class="fas fa-envelope"></i> Contato</a></li>
                </ul>
                <div class="rightside">
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Detalhes do Produto -->
    <main>
        <div class="container">
            <a href="javascript:history.back()" class="back-button">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M16 7H3.83L9.42 1.41L8 0L0 8L8 16L9.41 14.59L3.83 9H16V7Z" fill="currentColor"/>
                </svg>
                Voltar
            </a>
            
            <div class="product-details">
                <div class="image">
                    <img src="<?php echo !empty($produto['foto']) ? htmlspecialchars($produto['foto']) : 'assets/images/produto-padrao.jpg'; ?>" 
                         alt="<?php echo htmlspecialchars($produto['nome']); ?>"
                         onerror="this.src='assets/images/produto-padrao.jpg'">
                </div>
                <div class="info">
                    <h1><?php echo htmlspecialchars($produto['nome']); ?></h1>
                    <p class="category"><?php echo htmlspecialchars($produto['categoria_nome']); ?></p>
                    <p class="price">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
                    <p class="description"><?php echo htmlspecialchars($produto['descricao']); ?></p>
                    
                    <form action="carrinho.php" method="get" class="add-to-cart-form">
                        <input type="hidden" name="add" value="<?php echo $produto['id']; ?>">
                        <div class="quantity-selector">
                            <button type="button" class="quantity-btn minus">-</button>
                            <input type="number" name="quantidade" id="quantidade" min="1" value="1">
                            <button type="button" class="quantity-btn plus">+</button>
                        </div>
                        <button type="submit" class="button">
                            <i class="fas fa-cart-plus"></i> Adicionar ao Carrinho
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Rodapé -->
    <footer>
        <div class="container">
            <div class="logo">
                <a href="">Império <span>Das</span> Bebidas</a>
            </div>
            <div class="copyrights">@<?php echo date('Y'); ?> <a href="">•</a> Todos os direitos reservados</div>
        </div>
    </footer>
    
    <script>
        // Controle dos botões de quantidade
        document.querySelector('.minus').addEventListener('click', function() {
            const input = document.querySelector('#quantidade');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
        });
        
        document.querySelector('.plus').addEventListener('click', function() {
            const input = document.querySelector('#quantidade');
            input.value = parseInt(input.value) + 1;
        });
    </script>
</body>
</html>