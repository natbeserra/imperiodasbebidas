<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Termos e Condições | Império das Bebidas</title>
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

        /* Terms Page Styles */
        .terms-page {
            padding: 60px 0;
            flex: 1;
        }

        .terms-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .terms-header h1 {
            font-size: 2.5rem;
            color: var(--dark);
            margin-bottom: 15px;
        }

        .terms-header h1 span {
            color: var(--primary);
        }

        .terms-header p {
            font-size: 1.1rem;
            color: var(--dark);
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.9;
        }

        .terms-content {
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .terms-content h2 {
            font-size: 1.5rem;
            color: var(--primary);
            margin: 30px 0 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .terms-content h2:first-child {
            margin-top: 0;
        }

        .terms-content h2::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background-color: var(--primary);
        }

        .terms-content p {
            color: var(--dark);
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .terms-content a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .terms-content a:hover {
            text-decoration: underline;
        }

        .terms-footer {
            text-align: center;
            margin-top: 20px;
        }

        .terms-footer p {
            font-size: 1.1rem;
            color: var(--dark);
        }

        .terms-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .terms-footer a:hover {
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

            .terms-header h1 {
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
            .terms-header h1 {
                font-size: 1.8rem;
            }

            .terms-header p {
                font-size: 1rem;
            }

            .terms-content {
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

                    </a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Conteúdo Principal -->
    <div class="terms-page">
        <div class="container">
            <!-- Cabeçalho da seção -->
            <div class="terms-header">
                <h1>Termos e <span>Condições</span></h1>
                <p>Leia atentamente nossos Termos e Condições antes de utilizar nossos serviços. Ao acessar nosso site, você concorda com estes termos.</p>
            </div>

            <!-- Conteúdo dos Termos -->
            <div class="terms-content">
                <h2>1. Aceitação dos Termos</h2>
                <p>Ao acessar e utilizar o site Império das Bebidas, você concorda em cumprir e estar vinculado aos Termos e Condições aqui descritos. Se você não concorda com qualquer parte dos termos, por favor, não utilize nossos serviços.</p>

                <h2>2. Modificações nos Termos</h2>
                <p>Podemos revisar ou modificar os Termos e Condições a qualquer momento, sem aviso prévio. Recomendamos que você revise esta página periodicamente para se manter atualizado sobre as alterações. As modificações entram em vigor assim que publicadas neste site.</p>

                <h2>3. Serviços</h2>
                <p>O Império das Bebidas oferece bebidas e outros produtos gastronômicos para compra via nosso site. Ao fazer um pedido, você concorda em pagar pelos produtos selecionados e pelas taxas associadas ao pedido.</p>

                <h2>4. Responsabilidade do Usuário</h2>
                <p>Você concorda em fornecer informações verdadeiras, precisas e completas ao fazer seu pedido ou ao entrar em contato conosco. É sua responsabilidade garantir que as informações fornecidas, como endereço de entrega e pagamento, estejam corretas.</p>

                <h2>5. Pagamento</h2>
                <p>Os pagamentos podem ser feitos via cartão de crédito, débito ou outros meios de pagamento disponíveis no site. Você concorda em pagar todos os valores devidos pelo pedido realizado, incluindo impostos e taxas adicionais.</p>

                <h2>6. Política de Entrega</h2>
                <p>As entregas são realizadas de acordo com as informações fornecidas no momento da compra. Não nos responsabilizamos por entregas feitas a endereços incorretos ou incompletos.</p>

                <h2>7. Direitos de Propriedade Intelectual</h2>
                <p>Todos os conteúdos presentes no site Império das Bebidas, incluindo, mas não se limitando a textos, imagens, logotipos e design, são propriedade exclusiva do Império das Bebidas ou de seus licenciantes e estão protegidos por leis de propriedade intelectual.</p>

                <h2>8. Limitação de Responsabilidade</h2>
                <p>Embora nos esforcemos para fornecer um serviço de qualidade, não garantimos que o site estará livre de erros ou ininterrupto. O Império das Bebidas não se responsabiliza por danos diretos ou indiretos decorrentes do uso ou incapacidade de uso do site.</p>

                <h2>9. Privacidade</h2>
                <p>O uso das informações pessoais fornecidas no site está sujeito à nossa Política de Privacidade, que pode ser consultada <a href="politica-privacidade.php">aqui</a>.</p>

                <h2>10. Rescisão</h2>
                <p>O Império das Bebidas reserva-se o direito de rescindir ou suspender o seu acesso ao site em caso de violação de qualquer uma das condições descritas neste documento, sem aviso prévio.</p>

                <h2>11. Legislação Aplicável</h2>
                <p>Estes Termos e Condições são regidos pelas leis do Brasil. Qualquer disputa relacionada aos serviços oferecidos será resolvida nos tribunais competentes da cidade onde o Império das Bebidas está registrado.</p>

                <h2>12. Contato</h2>
                <p>Se você tiver dúvidas sobre os Termos e Condições ou sobre qualquer outro assunto relacionado ao nosso site, entre em contato conosco através da página <a href="contato.php">Contato</a>.</p>
            </div>

            <!-- Rodapé da página -->
            <div class="terms-footer">
                <p>Precisa de mais informações? <a href="contato.php">Entre em contato</a> conosco!</p>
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