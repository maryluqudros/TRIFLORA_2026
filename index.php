<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TRIFLORA - Floricultura</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Fonte do Google para um visual elegante -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body>

    <!-- NAVBAR -->
    <header>
        <nav class="navbar">
            <div class="nav-logo">
                <a href="index.html">
                    <img src="fotos/logo.png" alt="Logo Triflora">
                    <span>TRIFLORA</span>
                </a>
            </div>
            <ul class="nav-links">
                <li><a href="login.php">Cadastre-se</a></li>
                <li><a href="login.php">Login</a></li>
                <li>
                    <a href="#" class="cart-btn">
                        🛒 Carrinho <span class="cart-count">0</span>
                    </a>
                </li>
            </ul>
        </nav>
    </header>

    <!-- BANNER -->
    <section class="banner">
        <img src="fotos/banner.png" alt="Banner Triflora - Flores frescas para todos os momentos">
    </section>

    <!-- PRODUTOS -->
    <section class="products-section">
        <h2 class="section-title">Nossos Produtos</h2>
        <div class="product-grid">
            
            <!-- Card 1 -->
            <div class="product-card">
                <div class="product-image" style="background-color: #fce4e4;">
                    <!-- Substitua pelo caminho da sua imagem de produto -->
                    <img src="https://via.placeholder.com/300x200?text=Buque+de+Rosas" alt="Buquê de Rosas">
                </div>
                <div class="product-info">
                    <h3>Buquê de Rosas</h3>
                    <p>Rosas frescas selecionadas.</p>
                    <span class="price">R$ 89,90</span>
                    <button class="btn-add">Adicionar ao Carrinho</button>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="product-card">
                <div class="product-image" style="background-color: #fff3e0;">
                    <img src="https://via.placeholder.com/300x200?text=Arranjo+de+Girassois" alt="Arranjo de Girassóis">
                </div>
                <div class="product-info">
                    <h3>Arranjo de Girassóis</h3>
                    <p>Energia e alegria para seu dia.</p>
                    <span class="price">R$ 120,00</span>
                    <button class="btn-add">Adicionar ao Carrinho</button>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="product-card">
                <div class="product-image" style="background-color: #f3e5f5;">
                    <img src="https://via.placeholder.com/300x200?text=Lirios+Roxos" alt="Lírios Roxos">
                </div>
                <div class="product-info">
                    <h3>Lírios Roxos</h3>
                    <p>Elegância e delicadeza em um só lugar.</p>
                    <span class="price">R$ 75,00</span>
                    <button class="btn-add">Adicionar ao Carrinho</button>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="product-card">
                <div class="product-image" style="background-color: #e8f5e9;">
                    <img src="https://via.placeholder.com/300x200?text=Orquidea+Phalaenopsis" alt="Orquídea">
                </div>
                <div class="product-info">
                    <h3>Orquídea Phalaenopsis</h3>
                    <p>Perfeita para presentear.</p>
                    <span class="price">R$ 150,00</span>
                    <button class="btn-add">Adicionar ao Carrinho</button>
                </div>
            </div>

            <!-- Card 5 -->
            <div class="product-card">
                <div class="product-image" style="background-color: #fff8e1;">
                    <img src="https://via.placeholder.com/300x200?text=Buque+de+Margaridas" alt="Margaridas">
                </div>
                <div class="product-info">
                    <h3>Buquê de Margaridas</h3>
                    <p>Simplicidade e charme.</p>
                    <span class="price">R$ 65,00</span>
                    <button class="btn-add">Adicionar ao Carrinho</button>
                </div>
            </div>

            <!-- Card 6 -->
            <div class="product-card">
                <div class="product-image" style="background-color: #fce4ec;">
                    <img src="https://via.placeholder.com/300x200?text=Arranjo+de+Peonias" alt="Peônias">
                </div>
                <div class="product-info">
                    <h3>Arranjo de Peônias</h3>
                    <p>Flores exuberantes e românticas.</p>
                    <span class="price">R$ 180,00</span>
                    <button class="btn-add">Adicionar ao Carrinho</button>
                </div>
            </div>

        </div>
    </section>

   <!-- INFORMAÇÕES GERAIS DA LOJA -->
    <section class="about-section">
        <div class="about-container">
            
            <div class="about-text">
                <h2>Sobre a Triflora</h2>
                <p>Na Triflora, acreditamos que cada flor conta uma história. Fundada com amor pela natureza, nossa missão é levar cor, perfume e emoção para o seu dia a dia. Trabalhamos com flores frescas, cultivadas com cuidado e selecionadas diariamente para garantir a mais alta qualidade em nossos buquês e arranjos.</p>
                <p>Seja para comemorar uma data especial, presentear alguém querido ou simplesmente decorar seu ambiente, a Triflora tem o arranjo perfeito para você.</p>
            </div>

            <div class="about-divider"></div>

            <div class="about-info">
                <div class="info-item">
                    <h3>Endereço</h3>
                    <p>São José dos Pinhais<br>PR</p>
                </div>
                <div class="info-item">
                    <h3>Horário de Funcionamento</h3>
                    <p>Segunda a Sexta: 8h às 18h<br>Sábado: 8h às 13h</p>
                </div>
                <div class="info-item">
                    <h3>Contato</h3>
                    <p>(11) 99999-9999<br>contato@triflora.com</p>
                </div>
            </div>

        </div>
    </section>
    <!-- FOOTER -->
    <footer>
        <div class="footer-content">
            <p>&copy; 2026 TRIFLORA Floricultura. Todos os direitos reservados.</p>
            <p>Projeto Integrador - Criado por Letícia Chemin, Maria Luiza Quadros e Yasmin Bordignon</p>
        </div>
    </footer>

</body>
</html>