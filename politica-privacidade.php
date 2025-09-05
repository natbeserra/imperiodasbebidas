<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Política de Privacidade | Império das Bebidas</title>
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

        /* Privacy Page Styles */
        .privacy-page {
            padding: 60px 0;
            flex: 1;
        }

        .privacy-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .privacy-header h1 {
            font-size: 2.5rem;
            color: var(--dark);
            margin-bottom: 15px;
        }

        .privacy-header h1 span {
            color: var(--primary);
        }

        .privacy-header p {
            font-size: 1.1rem;
            color: var(--dark);
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.9;
        }

        .privacy-content {
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .privacy-content h2 {
            font-size: 1.5rem;
            color: var(--primary);
            margin: 30px 0 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .privacy-content h2:first-child {
            margin-top: 0;
        }

        .privacy-content h2::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background-color: var(--primary);
        }

        .privacy-content p {
            color: var(--dark);
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .privacy-content a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .privacy-content a:hover {
            text-decoration: underline;
        }

        .privacy-footer {
            text-align: center;
            margin-top: 20px;
        }

        .privacy-footer p {
            font-size: 1.1rem;
            color: var(--dark);
        }

        .privacy-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .privacy-footer a:hover {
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

            .privacy-header h1 {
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
            .privacy-header h1 {
                font-size: 1.8rem;
            }

            .privacy-header p {
                font-size: 1rem;
            }

            .privacy-content {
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
    <div class="privacy-page">
        <div class="container">
            <!-- Cabeçalho da seção -->
            <div class="privacy-header">
                <h1>Política de <span>Privacidade</span></h1>
                <p>Saiba como tratamos seus dados pessoais para garantir sua privacidade e segurança em nossa plataforma.</p>
            </div>

            <!-- Conteúdo da Política de Privacidade -->
            <div class="privacy-content">
                <h2>1. Introdução</h2>
                <p>Bem-vindo à Política de Privacidade do Império das Bebidas. Esta página descreve como coletamos, usamos, armazenamos e protegemos suas informações pessoais quando você utiliza nossos serviços.</p>

                <h2>2. Coleta de Informações</h2>
                <p>Coletamos informações pessoais quando você faz um pedido, cria uma conta, entra em contato conosco ou navega em nosso site. As informações podem incluir nome, endereço, e-mail, telefone, dados de pagamento e preferências de consumo.</p>

                <h2>3. Uso das Informações</h2>
                <p>Utilizamos suas informações para:</p>
                <ul style="list-style-type: none; padding-left: 20px;">
                    <li style="margin-bottom: 10px; position: relative; padding-left: 25px;">
                        <span style="position: absolute; left: 0; color: var(--primary);">•</span> Processar e entregar seus pedidos
                    </li>
                    <li style="margin-bottom: 10px; position: relative; padding-left: 25px;">
                        <span style="position: absolute; left: 0; color: var(--primary);">•</span> Melhorar nossos produtos e serviços
                    </li>
                    <li style="margin-bottom: 10px; position: relative; padding-left: 25px;">
                        <span style="position: absolute; left: 0; color: var(--primary);">•</span> Enviar comunicações sobre promoções (quando autorizado)
                    </li>
                    <li style="margin-bottom: 10px; position: relative; padding-left: 25px;">
                        <span style="position: absolute; left: 0; color: var(--primary);">•</span> Garantir a segurança das transações
                    </li>
                </ul>

                <h2>4. Compartilhamento de Dados</h2>
                <p>Não vendemos ou alugamos seus dados pessoais. Compartilhamos informações apenas quando necessário para:</p>
                <ul style="list-style-type: none; padding-left: 20px;">
                    <li style="margin-bottom: 10px; position: relative; padding-left: 25px;">
                        <span style="position: absolute; left: 0; color: var(--primary);">•</span> Processamento de pagamentos (operadoras de cartão)
                    </li>
                    <li style="margin-bottom: 10px; position: relative; padding-left: 25px;">
                        <span style="position: absolute; left: 0; color: var(--primary);">•</span> Entrega de produtos (entregadores)
                    </li>
                    <li style="margin-bottom: 10px; position: relative; padding-left: 25px;">
                        <span style="position: absolute; left: 0; color: var(--primary);">•</span> Cumprimento de obrigações legais
                    </li>
                </ul>

                <h2>5. Segurança dos Dados</h2>
                <p>Implementamos medidas técnicas e organizacionais para proteger suas informações, incluindo:</p>
                <ul style="list-style-type: none; padding-left: 20px;">
                    <li style="margin-bottom: 10px; position: relative; padding-left: 25px;">
                        <span style="position: absolute; left: 0; color: var(--primary);">•</span> Criptografia SSL para transmissão segura
                    </li>
                    <li style="margin-bottom: 10px; position: relative; padding-left: 25px;">
                        <span style="position: absolute; left: 0; color: var(--primary);">•</span> Armazenamento em servidores protegidos
                    </li>
                    <li style="margin-bottom: 10px; position: relative; padding-left: 25px;">
                        <span style="position: absolute; left: 0; color: var(--primary);">•</span> Acesso restrito a pessoal autorizado
                    </li>
                </ul>

                <h2>6. Cookies e Tecnologias Similares</h2>
                <p>Utilizamos cookies para melhorar sua experiência no site, lembrando preferências e analisando tráfego. Você pode gerenciar as configurações de cookies no seu navegador, mas algumas funcionalidades podem ficar limitadas.</p>

                <h2>7. Seus Direitos</h2>
                <p>Você tem direito a:</p>
                <ul style="list-style-type: none; padding-left: 20px;">
                    <li style="margin-bottom: 10px; position: relative; padding-left: 25px;">
                        <span style="position: absolute; left: 0; color: var(--primary);">•</span> Acessar e solicitar cópia dos seus dados
                    </li>
                    <li style="margin-bottom: 10px; position: relative; padding-left: 25px;">
                        <span style="position: absolute; left: 0; color: var(--primary);">•</span> Corrigir informações incorretas
                    </li>
                    <li style="margin-bottom: 10px; position: relative; padding-left: 25px;">
                        <span style="position: absolute; left: 0; color: var(--primary);">•</span> Solicitar a exclusão dos seus dados
                    </li>
                    <li style="margin-bottom: 10px; position: relative; padding-left: 25px;">
                        <span style="position: absolute; left: 0; color: var(--primary);">•</span> Revogar consentimentos dados
                    </li>
                </ul>

                <h2>8. Alterações na Política</h2>
                <p>Esta política pode ser atualizada periodicamente. A versão mais recente estará sempre disponível em nosso site, com a data da última atualização no final do documento.</p>

                <h2>9. Contato</h2>
                <p>Para exercer seus direitos ou esclarecer dúvidas sobre privacidade, entre em contato através da nossa página de <a href="contato.php">Contato</a> ou pelo e-mail Daiane.araujo3@gmail.com</p>

                <p style="margin-top: 30px; font-style: italic;">Última atualização: <?php echo date('d/m/Y'); ?></p>
            </div>

            <!-- Rodapé da página -->
            <div class="privacy-footer">
                <p>Precisa de ajuda ou tem dúvidas sobre privacidade? <a href="contato.php">Fale conosco</a>!</p>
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