<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redireciona usuários admin e balconista para seus dashboards
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    if (isset($_SESSION['user_type'])) {
        if ($_SESSION['user_type'] === 'administrador') {
            header('Location: admin/dashboard.php');
            exit;
        } elseif ($_SESSION['user_type'] === 'balconista') {
            header('Location: balconista/dashboard.php');
            exit;
        }
    }
}

require 'conexao.php';
// ... resto do código

// Função para buscar produtos com base na busca ou categoria (usada via AJAX)
function buscarProdutos($conexao, $busca = '', $categoria = '') {
    $query = "SELECT p.*, c.nome AS categoria_nome 
              FROM produtos p 
              LEFT JOIN categorias c ON p.id_categoria = c.id
              WHERE p.ativo = 1";
    $where = [];
    $params = [];

    if ($busca !== '') {
        $where[] = "p.nome LIKE :busca";
        $params[':busca'] = '%' . $busca . '%';
    }
    if ($categoria !== '') {
        $where[] = "p.id_categoria = :categoria";
        $params[':categoria'] = $categoria;
    }

    if (count($where) > 0) {
        $query .= " AND " . implode(" AND ", $where);
    }

    $query .= " ORDER BY p.nome";

    $stmt = $conexao->prepare($query);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
    $busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
    $categoria = isset($_GET['categoria']) ? trim($_GET['categoria']) : '';
    $produtos = buscarProdutos($conexao, $busca, $categoria);

    if ($produtos) {
        foreach ($produtos as $produto) {
            // Verifica se a foto existe, senão usa uma imagem padrão
            $foto = !empty($produto['foto']) ? $produto['foto'] : 'assets/images/produto-padrao.jpg';
            
            echo '<a href="detalhamento.php?id=' . $produto['id'] . '" class="product-item">';
            echo '<div class="product-photo"><img src="' . $foto . '" alt="' . htmlspecialchars($produto['nome']) . '" onerror="this.src=\'assets/images/produto-padrao.jpg\'" /></div>';
            echo '<div class="product-info">';
            echo '<div class="product-category">' . htmlspecialchars($produto['categoria_nome']) . '</div>';
            echo '<div class="product-name">' . htmlspecialchars($produto['nome']) . '</div>';
            echo '<div class="product-price">R$ ' . number_format($produto['preco'], 2, ',', '.') . '</div>';
            echo '</div>';
            echo '</a>';
        }
    } else {
        echo '<div class="no-results">';
        echo '<img src="assets/images/sem-resultados.png" alt="Nenhum produto encontrado">';
        echo '<p>Nenhum produto encontrado com esses critérios.</p>';
        echo '</div>';
    }
    exit;
}

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Império das Bebidas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --dark:rgb(36, 36, 35);
            --primary: #FFC300;
            --light: #FFF8E0;
            --secondary:rgb(243, 250, 243);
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
            align-items: center;
        }

        nav ul li {
            margin-left: 25px;
        }

        nav ul li a {
            text-decoration: none;
            color: var(--light);
            font-weight: 500;
            transition: color 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        nav ul li a:hover {
            color: var(--primary);
        }

        .user-info {
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 8px;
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
        }

        .button:hover {
            background-color: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--dark) 0%,rgb(36, 36, 35));
            color: var(--primary);
            padding: 80px 0;
        }

        .hero-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .hero-left {
            flex: 1;
            min-width: 300px;
            padding-right: 30px;
        }

        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            line-height: 1.2;
            color: var(--primary);
        }

        .hero p {
            font-size: 1.1rem;
            margin-bottom: 30px;
            color: var(--light);
            opacity: 0.9;
            max-width: 500px;
        }

        .hero-right {
            flex: 1;
            min-width: 300px;
            text-align: center;
        }

        .hero-right img {
            max-width: 100%;
            height: auto;
            max-height: 400px;
            object-fit: contain;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        /* Search Section */
        .search {
            padding: 30px 0;
            background-color: var(--light);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 80px;
            z-index: 90;
        }

        .search-container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .search-left, .search-right {
            flex: 1;
            min-width: 250px;
            position: relative;
        }

        #inputBusca {
            width: 100%;
            padding: 12px 20px 12px 45px;
            border: 2px solid var(--gray);
            border-radius: 30px;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s;
        }

        #inputBusca:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 195, 0, 0.3);
        }

        .search-left::before {
            content: '\f002';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        #inputBusca:focus + .search-left::before {
            color: var(--primary);
        }

        #selectCategoria {
            width: 100%;
            padding: 12px 20px;
            border: 2px solid var(--gray);
            border-radius: 30px;
            font-size: 1rem;
            outline: none;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 15px;
            transition: all 0.3s;
        }

        #selectCategoria:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 195, 0, 0.3);
        }

        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
            padding: 40px 0;
        }

        .product-item {
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            text-decoration: none;
            color: var(--dark);
            display: flex;
            flex-direction: column;
        }

        .product-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .product-photo {
            height: 200px;
            overflow: hidden;
            position: relative;
            background-color: #f5f5f5;
        }

        .product-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .product-item:hover .product-photo img {
            transform: scale(1.05);
        }

        .product-info {
            padding: 15px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .product-category {
            font-size: 0.8rem;
            color: var(--primary);
            font-weight: 500;
            margin-bottom: 5px;
        }

        .product-name {
            font-weight: 600;
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex: 1;
        }

        .product-price {
            font-weight: 700;
            color: var(--primary);
            font-size: 1.2rem;
            margin-top: auto;
        }

        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px 0;
        }

        .no-results img {
            max-width: 200px;
            margin-bottom: 20px;
            opacity: 0.7;
        }

        .no-results p {
            font-size: 1.1rem;
            color: var(--dark);
            opacity: 0.7;
        }

        /* Footer */
        footer {
            background-color: var(--dark);
            color: white;
            padding: 60px 0 20px;
        }

        .footer-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
        }

        .footer-logo a {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            margin-bottom: 15px;
            display: block;
        }

        .footer-logo span {
            color: var(--primary);
        }

        .footer-logo p {
            opacity: 0.7;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .footer-info h4, .footer-links h4, .footer-social h4 {
            font-size: 1.2rem;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-info h4::after, .footer-links h4::after, .footer-social h4::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 2px;
            background-color: var(--primary);
        }

        .footer-info ul, .footer-links ul, .footer-social ul {
            list-style: none;
        }

        .footer-info li {
            margin-bottom: 12px;
            font-size: 0.9rem;
            opacity: 0.8;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .footer-info li i {
            margin-top: 3px;
        }

        .footer-links li, .footer-social li {
            margin-bottom: 12px;
        }

        .footer-links a, .footer-social a {
            color: white;
            text-decoration: none;
            font-size: 0.9rem;
            opacity: 0.8;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-links a:hover, .footer-social a:hover {
            opacity: 1;
            color: var(--primary);
            transform: translateX(5px);
        }

        .footer-social a i {
            font-size: 1.1rem;
            width: 20px;
        }

        .footer-copyright {
            text-align: center;
            margin-top: 60px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 195, 0, 0.3);
            font-size: 0.8rem;
            opacity: 0.6;
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 50px;
            height: 50px;
            border: 3px solid rgba(255, 195, 0, 0.3);
            border-radius: 50%;
            border-top-color: var(--primary);
            animation: spin 1s ease-in-out infinite;
            margin: 30px auto;
            display: none;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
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

            .hero {
                padding: 60px 0;
            }

            .hero-container {
                flex-direction: column-reverse;
                text-align: center;
            }

            .hero-left {
                padding-right: 0;
                margin-top: 30px;
            }

            .hero p {
                max-width: 100%;
            }

            .search {
                top: 70px;
            }

            .search-container {
                flex-direction: column;
            }

            .footer-container {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .footer-info h4::after, .footer-links h4::after, .footer-social h4::after {
                left: 50%;
                transform: translateX(-50%);
            }

            .footer-info li, .footer-links a, .footer-social a {
                justify-content: center;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            }
        }

        @media (max-width: 480px) {
            .products-grid {
                grid-template-columns: 1fr 1fr;
                gap: 15px;
            }

            .product-photo {
                height: 150px;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1rem;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="header-container container">
            <div class="logo">
                <a href="index.php">
                    <span class="logo-text">Império <span>Das</span> Bebidas</span>
                </a>
            </div>
            <nav>
                <ul class="leftside">
                    <li><a href="index.php"><i class="fas fa-home"></i> Início</a></li>
                    <li><a href="carrinho.php"><i class="fas fa-shopping-cart"></i> Carrinho</a></li>
                    <li><a href="contato.php"><i class="fas fa-envelope"></i> Contato</a></li>
                </ul>
                <ul class="rightside">
                    <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
    <li><span class="user-info">
        <i class="fas fa-user"></i> 
        <?php echo htmlspecialchars($_SESSION['user_name']); ?>
        <small>(<?php echo htmlspecialchars($_SESSION['user_type']); ?>)</small>
    </span></li>
    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Sair</a></li>
<?php else: ?>
    <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
<?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="hero-container container">
            <div class="hero-left">
                <h1>Landri Sales Tem Mais Sabor Aqui!</h1>
                <p>O seu ponto de parada ideal para saborear os melhores lanches rápidos, se refrescar com bebidas geladas e curtir momentos especiais com nossos drinks exclusivos.</p>
                <a href="#products" class="button">
                    <i class="fas fa-search"></i> Ver Produtos
                </a>
            </div>
            <div class="hero-right">
                <img src="assets/images/logo1.png" alt="Hambúrguer delicioso">
            </div>
        </div>
    </section>

    <section class="search" id="products">
        <div class="search-container container">
            <div class="search-left">
                <input type="search" id="inputBusca" placeholder="Digite o nome do Produto">
            </div>
            <div class="search-right">
                <select id="selectCategoria">
                    <option value="">Todas as Categorias</option>
                    <?php
                    $stmtCat = $conexao->prepare("SELECT id, nome FROM categorias ORDER BY nome");
                    $stmtCat->execute();
                    while ($categoria = $stmtCat->fetch(PDO::FETCH_ASSOC)) {
                        echo '<option value="' . $categoria['id'] . '">' . htmlspecialchars($categoria['nome']) . '</option>';
                    }
                    ?>
                </select>
            </div>
        </div>
    </section>

    <main>
        <div class="container">
            <div id="loading" class="loading"></div>
            <div id="results" class="products-grid">
                <!-- Produtos carregados dinamicamente aqui -->
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="footer-container">
                <!-- Logo da loja -->
                <div class="footer-logo">
                    <a href="">Império <span>Das</span> Bebidas</a>
                    <p>Sabor e qualidade em cada produto. Venha conhecer nossos diferenciais!</p>
                </div>

                <!-- Seção de Informações de Contato -->
                <div class="footer-info">
                    <h4>Informações</h4>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> Rua Getúlio Vargas, 535, Landri Sales</li>
                        <li><i class="fas fa-compass"></i> Centro</li>
                        <li><i class="fas fa-envelope"></i> Daiane.araujo3@gmail.com</li>
                        <li><i class="fas fa-clock"></i> Quarta a Domingo, 19:00 às 00:00</li>
                    </ul>
                </div>

                <!-- Seção de Links Úteis -->
                <div class="footer-links">
                    <h4>Links Úteis</h4>
                    <ul>
                        <li><a href="sobre.php"><i class="fas fa-info-circle"></i> Sobre Nós</a></li>
                        <li><a href="politica-privacidade.php"><i class="fas fa-shield-alt"></i> Privacidade</a></li>
                        <li><a href="termos.php"><i class="fas fa-file-contract"></i> Termos</a></li>
                        <li><a href="contato.php"><i class="fas fa-headset"></i> Fale Conosco</a></li>
                    </ul>
                </div>

                <!-- Seção de Redes Sociais -->
                <div class="footer-social">
                    <h4>Redes Sociais</h4>
                    <ul>
                        <li>
                            <a href="https://www.instagram.com/imperiodasbebidas.ls/" target="_blank">
                                <i class="fab fa-instagram"></i> Instagram
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/55894650291" target="_blank">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                        </li>
                        <li>
                            <a href="tel:+5511999999999">
                                <i class="fas fa-phone"></i> (89)9465-0291
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Copyright -->
            <div class="footer-copyright">
                <p>&copy; <?php echo date('Y'); ?> Império das Bebidas. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const inputBusca = document.getElementById('inputBusca');
            const selectCategoria = document.getElementById('selectCategoria');
            const resultados = document.getElementById('results');
            const loading = document.getElementById('loading');

            // Debounce function para evitar muitas requisições
            function debounce(func, timeout = 500){
                let timer;
                return (...args) => {
                    clearTimeout(timer);
                    timer = setTimeout(() => { func.apply(this, args); }, timeout);
                };
            }

            function buscarProdutos() {
                loading.style.display = 'block';
                resultados.innerHTML = '';
                
                const busca = inputBusca.value;
                const categoria = selectCategoria.value;

                const url = `?ajax=1&busca=${encodeURIComponent(busca)}&categoria=${encodeURIComponent(categoria)}`;
                fetch(url)
                    .then(response => response.text())
                    .then(data => {
                        resultados.innerHTML = data;
                        loading.style.display = 'none';
                    })
                    .catch(error => {
                        resultados.innerHTML = '<div class="no-results"><p>Ocorreu um erro ao carregar os produtos.</p></div>';
                        loading.style.display = 'none';
                        console.error('Error:', error);
                    });
            }

            inputBusca.addEventListener('input', debounce(() => {
                buscarProdutos();
            }));

            selectCategoria.addEventListener('change', () => {
                buscarProdutos();
            });

            // Executa a busca inicial
            buscarProdutos();
            
            // Verifica se há hash na URL (para âncoras)
            if (window.location.hash) {
                setTimeout(() => {
                    const element = document.querySelector(window.location.hash);
                    if (element) {
                        element.scrollIntoView({ behavior: 'smooth' });
                    }
                }, 300);
            }
        });
    </script>
</body>

</html><?php if (isset($_SESSION['logged_in'])): ?>
    <!-- Botão normal para usuários logados -->
<?php else: ?>
    <!-- Botão que redireciona para login -->
    <button class="add-to-cart" onclick="alert('Você precisa estar logado para adicionar itens ao carrinho.'); window.location.href='login.php?acao=pedido';">Adicionar ao Carrinho</button>
<?php endif; ?>