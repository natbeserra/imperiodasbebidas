<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Nós | Império das Bebidas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --dark: #000814;
            --primary: #FFC300;
            --light: #FFF8E0;
            --secondary: #FF8E00;
            --gray: #7D7D7D;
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
            display: flex;
            flex-direction: column;
            min-height: 100vh;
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

        /* About Page Styles */
        .about-page {
            padding: 60px 0;
            flex: 1;
        }

        .about-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .about-header h1 {
            font-size: 2.5rem;
            color: var(--dark);
            margin-bottom: 15px;
        }

        .about-header h1 span {
            color: var(--primary);
        }

        .about-header p {
            font-size: 1.1rem;
            color: var(--dark);
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.9;
        }

        .about-section {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin-bottom: 40px;
        }

        .section {
            flex: 1;
            min-width: 300px;
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .section h2 {
            font-size: 1.5rem;
            color: var(--primary);
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .section h2::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background-color: var(--primary);
        }

        .section p {
            color: var(--dark);
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .mission-vision-values ul {
            list-style: none;
        }

        .mission-vision-values li {
            margin-bottom: 15px;
            padding-left: 25px;
            position: relative;
            line-height: 1.6;
        }

        .mission-vision-values li::before {
            content: '•';
            color: var(--primary);
            font-size: 1.5rem;
            position: absolute;
            left: 0;
            top: -5px;
        }

        .mission-vision-values strong {
            color: var(--primary);
        }

        .about-footer {
            text-align: center;
            margin-top: 40px;
        }

        .about-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .about-footer a:hover {
            color: var(--secondary);
            text-decoration: underline;
        }

        /* Footer */
        footer {
            background-color: var(--dark);
            color: white;
            padding: 40px 0 20px;
        }

        .footer-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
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

        .footer-links h4 {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--primary);
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: white;
            text-decoration: none;
            font-size: 0.9rem;
            opacity: 0.8;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-links a:hover {
            opacity: 1;
            color: var(--primary);
        }

        .footer-links a i {
            color: var(--primary);
        }

        .footer-copyright {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 195, 0, 0.2);
            font-size: 0.9rem;
            opacity: 0.7;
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

            .about-header h1 {
                font-size: 2rem;
            }

            .footer-container {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .footer-links a {
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .about-header h1 {
                font-size: 1.8rem;
            }

            .about-header p {
                font-size: 1rem;
            }

            .section {
                padding: 20px;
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
                   
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Conteúdo Principal -->
    <div class="about-page">
        <div class="container">
            <!-- Cabeçalho da seção -->
            <div class="about-header">
                <h1>Sobre o Império <span>Das</span> Bebidas</h1>
                <p>Nossa missão é levar até você as melhores bebidas e lanches com qualidade, sabor e muito amor! Conheça nossa história e o que nos faz únicos.</p>
            </div>

            <!-- Seções sobre missão, visão e valores -->
            <div class="about-section">
                <div class="section">
                    <h2>Missão</h2>
                    <p>Proporcionar aos nossos clientes uma experiência gastronômica única, oferecendo bebidas e lanches de qualidade feitos com os melhores ingredientes, sempre com um atendimento de excelência.</p>
                </div>
                <div class="section">
                    <h2>Visão</h2>
                    <p>Ser referência em qualidade e variedade no mercado de bebidas e lanches rápidos, conquistando cada vez mais o paladar dos nossos clientes e expandindo para novas localidades.</p>
                </div>
            </div>

            <!-- Seções sobre valores e história -->
            <div class="about-section">
                <div class="section mission-vision-values">
                    <h2>Valores</h2>
                    <ul>
                        <li><strong>Qualidade:</strong> Nossos produtos são selecionados com cuidado para garantir sabor e frescor em cada gole e mordida.</li>
                        <li><strong>Atendimento:</strong> Buscamos sempre um atendimento caloroso e eficiente, fazendo com que cada cliente se sinta especial.</li>
                        <li><strong>Variedade:</strong> Oferecemos uma ampla seleção de bebidas e lanches para agradar todos os gostos.</li>
                        <li><strong>Sustentabilidade:</strong> Nos preocupamos com o meio ambiente e buscamos práticas sustentáveis em nosso negócio.</li>
                    </ul>
                </div>
                <div class="section">
                    <h2>Nossa História</h2>
                    <p>O Império das Bebidas começou como um pequeno projeto entre filha e mãe apaixonadas por drinks e gastronomia. A ideia nasceu em 2022, com o sonho de criar um espaço acolhedor que oferecesse bebidas geladas e lanches saborosos. Desde então, trabalhamos para oferecer o melhor em qualidade e sabor, tornando-nos referência em Landri Sales.</p>
                    <p>Hoje, somos conhecidos por nossos drinks exclusivos e pelo atendimento diferenciado, sempre buscando inovar e surpreender nossos clientes.</p>
                </div>
            </div>

            <!-- Rodapé da página -->
            <div class="about-footer">
                <p>Quer saber mais sobre nossa história ou fazer um pedido? <a href="contato.php">Entre em contato</a> conosco!</p>
            </div>
        </div>
    </div>

    <!-- Rodapé -->
    <footer>
        <div class="container">
            <div class="footer-container">
                <!-- Logo da loja -->
                <div class="footer-logo">
                    <a href="">Império <span>das</span> Bebidas</a>
                    <p>Sabor e qualidade em cada produto. Venha conhecer nossos diferenciais!</p>
                </div>

                <!-- Seção de Links Úteis -->
                <div class="footer-links">
                    <h4>Links Úteis</h4>
                    <ul>
                        <li><a href="sobre.php"><i class="fas fa-info-circle"></i> Sobre Nós</a></li>
                        <li><a href="politica-privacidade.php"><i class="fas fa-shield-alt"></i> Política de Privacidade</a></li>
                        <li><a href="termos.php"><i class="fas fa-file-contract"></i> Termos de Uso</a></li>
                        <li><a href="contato.php"><i class="fas fa-headset"></i> Fale Conosco</a></li>
                    </ul>
                </div>

                <!-- Seção de Redes Sociais -->
                <div class="footer-links">
                    <h4>Redes Sociais</h4>
                    <ul>
                        <li>
                            <a href="#"><i class="fab fa-instagram"></i> Instagram</a>
                        </li>
                        <li>
                            <a href="#"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                        </li>
                        <li>
                            <a href="#"><i class="fab fa-facebook-f"></i> Facebook</a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-copyright">
                <p>&copy; <?php echo date('Y'); ?> Império das Bebidas. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>
</body>
</html>