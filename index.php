<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TRIFLORA - Floricultura</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Fonte do Google para um visual elegante -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&display=swap"
        rel="stylesheet">
    <!-- Ícones do FontAwesome para o ícone de pessoa e lixeira -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <!-- NAVBAR -->
    <header>
        <nav class="navbar">
            <div class="nav-logo">
                <a href="index.php">
                    <img src="fotos/logo.png" alt="Logo Triflora">
                    <span>TRIFLORA</span>
                </a>
            </div>
            <ul class="nav-links">
                <li><a href="login.php"><i class="fa-regular fa-user"></i> Cadastre-se</a></li>
                <li><a href="login.php"><i class="fa-regular fa-user"></i> Login</a></li>
                <li>
                    <a href="#" class="cart-btn">
                        <i class="fa-solid fa-cart-shopping"></i> Carrinho <span class="cart-count">0</span>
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

            <!-- LINHA 1 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="fotos/rosas.png" alt="Buquê de Rosas">
                </div>
                <div class="product-info">
                    <h3>Buquê de Rosas</h3>
                    <p>Rosas frescas selecionadas.</p>
                    <span class="price">R$ 89,90</span>
                    <button class="btn-add" onclick="adicionarAoCarrinho('Buquê de Rosas', 89.90)">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image">
                    <img src="fotos/girassol.png" alt="Arranjo de Girassóis">
                </div>
                <div class="product-info">
                    <h3>Arranjo de Girassóis</h3>
                    <p>Energia e alegria para seu dia.</p>
                    <span class="price">R$ 120,00</span>
                    <button class="btn-add" onclick="adicionarAoCarrinho('Arranjo de Girassóis', 120.00)">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image">
                    <img src="fotos/lirios.png" alt="Lírios Roxos">
                </div>
                <div class="product-info">
                    <h3>Lírios Rosas</h3>
                    <p>Elegância e delicadeza.</p>
                    <span class="price">R$ 75,00</span>
                    <button class="btn-add" onclick="adicionarAoCarrinho('Lírios Rosas', 75.00)">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image">
                    <img src="fotos/lirios.png" alt="Lírios Roxos">
                </div>
                <div class="product-info">
                    <h3>Lírios Rosas</h3>
                    <p>Elegância e delicadeza.</p>
                    <span class="price">R$ 75,00</span>
                    <button class="btn-add" onclick="adicionarAoCarrinho('Lírios Rosas', 75.00)">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image">
                    <img src="fotos/orquideas.png" alt="Orquídeas">
                </div>
                <div class="product-info">
                    <h3>Orquídeas</h3>
                    <p>Perfeita para presentear.</p>
                    <span class="price">R$ 150,00</span>
                    <button class="btn-add" onclick="adicionarAoCarrinho('Orquídeas', 150.00)">Adicionar</button>
                </div>
            </div>

            <!-- LINHA 2 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="fotos/margaridas.png" alt="Buquê de Margaridas">
                </div>
                <div class="product-info">
                    <h3>Buquê de Margaridas</h3>
                    <p>Simplicidade e charme.</p>
                    <span class="price">R$ 65,00</span>
                    <button class="btn-add" onclick="adicionarAoCarrinho('Buquê de Margaridas', 65.00)">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image">
                    <img src="fotos/peonias.png" alt="Arranjo de Peônias">
                </div>
                <div class="product-info">
                    <h3>Arranjo de Peônias</h3>
                    <p>Flores exuberantes e românticas.</p>
                    <span class="price">R$ 180,00</span>
                    <button class="btn-add" onclick="adicionarAoCarrinho('Arranjo de Peônias', 180.00)">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image">
                    <img src="fotos/banner.png" alt="Cesta Primavera">
                </div>
                <div class="product-info">
                    <h3>Cesta Primavera</h3>
                    <p>Uma mistura única de cores.</p>
                    <span class="price">R$ 210,00</span>
                    <button class="btn-add" onclick="adicionarAoCarrinho('Cesta Primavera', 210.00)">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image">
                    <img src="fotos/logo.png" alt="Buquê Premium">
                </div>
                <div class="product-info">
                    <h3>Buquê Premium</h3>
                    <p>Seleção das melhores flores.</p>
                    <span class="price">R$ 250,00</span>
                    <button class="btn-add" onclick="adicionarAoCarrinho('Buquê Premium', 250.00)">Adicionar</button>
                </div>
            </div>

            <!-- LINHA 3 (NOVOS CARDS) -->
            <div class="product-card">
                <div class="product-image">
                    <img src="fotos/rosas.png" alt="Buquê Romântico">
                </div>
                <div class="product-info">
                    <h3>Buquê Romântico</h3>
                    <p>Para declarar o seu amor.</p>
                    <span class="price">R$ 140,00</span>
                    <button class="btn-add" onclick="adicionarAoCarrinho('Buquê Romântico', 140.00)">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image">
                    <img src="fotos/girassol.png" alt="Girassol Solitário">
                </div>
                <div class="product-info">
                    <h3>Girassol Solitário</h3>
                    <p>Um toque de luz e alegria.</p>
                    <span class="price">R$ 45,00</span>
                    <button class="btn-add" onclick="adicionarAoCarrinho('Girassol Solitário', 45.00)">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image">
                    <img src="fotos/lirios.png" alt="Lírios Brancos">
                </div>
                <div class="product-info">
                    <h3>Lírios Brancos</h3>
                    <p>Paz e serenidade.</p>
                    <span class="price">R$ 85,00</span>
                    <button class="btn-add" onclick="adicionarAoCarrinho('Lírios Brancos', 85.00)">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image">
                    <img src="fotos/margaridas.png" alt="Arranjo Campestre">
                </div>
                <div class="product-info">
                    <h3>Arranjo Campestre</h3>
                    <p>Delicadeza para o seu lar.</p>
                    <span class="price">R$ 95,00</span>
                    <button class="btn-add" onclick="adicionarAoCarrinho('Arranjo Campestre', 95.00)">Adicionar</button>
                </div>
            </div>

        </div>
    </section>

    <!-- INFORMAÇÕES GERAIS DA LOJA -->
    <section class="about-section">
        <div class="about-container">

            <div class="about-text">
                <h2>Sobre a Triflora</h2>
                <p>Na Triflora, acreditamos que cada flor conta uma história. Fundada com amor pela natureza, nossa
                    missão é levar cor, perfume e emoção para o seu dia a dia. Trabalhamos com flores frescas,
                    cultivadas com cuidado e selecionadas diariamente para garantir a mais alta qualidade em nossos
                    buquês e arranjos.</p>
                <p>Seja para comemorar uma data especial, presentear alguém querido ou simplesmente decorar seu
                    ambiente, a Triflora tem o arranjo perfeito para você.</p>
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

    <!-- MODAL DO CARRINHO -->
    <div id="cart-modal" class="cart-modal">
        <div class="cart-modal-content">
            <div class="cart-header">
                <h2>Seu Carrinho</h2>
                <span class="close-cart" onclick="toggleCart()">&times;</span>
            </div>
            <div id="cart-items" class="cart-items">
                <!-- Os itens serão inseridos aqui via JavaScript -->
            </div>
            <div class="cart-footer">
                <div class="cart-total">
                    <strong>Total:</strong> <span id="cart-total-price">R$ 0,00</span>
                </div>
                <button class="btn-checkout" onclick="finalizarCompra()">Finalizar Compra</button>
            </div>
        </div>
    </div>

    <!-- Script do Carrinho -->
    <script src="java/js/carrinho.js"></script>
</body>

</html>