<?php
session_start();
require_once 'php/conexao.php';

// ==========================================
// LÓGICA DO CARRINHO (100% PHP / SESSÃO)
// ==========================================
if (isset($_POST['acao'])) {

    // Verifica se a requisição veio do JavaScript (AJAX) ou do formulário normal
    $is_ajax = isset($_POST['ajax']) && $_POST['ajax'] == 'true';

    // --- ADICIONAR ITEM ---
    if ($_POST['acao'] == 'adicionar') {
        $id_produto = $_POST['id_produto'];
        $nome = $_POST['nome'];
        $preco = (float) $_POST['preco'];
        $imagem = $_POST['imagem'];

        if (!isset($_SESSION['carrinho'])) {
            $_SESSION['carrinho'] = array();
        }

        if (isset($_SESSION['carrinho'][$id_produto])) {
            $_SESSION['carrinho'][$id_produto]['quantidade']++;
        } else {
            $_SESSION['carrinho'][$id_produto] = array(
                'nome' => $nome,
                'preco' => $preco,
                'imagem' => $imagem,
                'quantidade' => 1
            );
        }

        if ($is_ajax) {
            echo "sucesso";
            exit;
        }
        header('Location: index.php');
        exit;
    }

    // --- REMOVER ITEM ---
    if ($_POST['acao'] == 'remover') {
        $id_produto = $_POST['id_produto'];
        if (isset($_SESSION['carrinho'][$id_produto])) {
            unset($_SESSION['carrinho'][$id_produto]);
        }

        if ($is_ajax) {
            echo "sucesso";
            exit;
        }
        header('Location: index.php');
        exit;
    }

    // --- ALTERAR QUANTIDADE (+ / -) ---
    if ($_POST['acao'] == 'alterar_qtd') {
        $id_produto = $_POST['id_produto'];
        $delta = (int) $_POST['delta']; // +1 ou -1

        if (isset($_SESSION['carrinho'][$id_produto])) {
            $_SESSION['carrinho'][$id_produto]['quantidade'] += $delta;
            if ($_SESSION['carrinho'][$id_produto]['quantidade'] <= 0) {
                unset($_SESSION['carrinho'][$id_produto]);
            }
        }

        if ($is_ajax) {
            echo "sucesso";
            exit;
        }
        header('Location: index.php');
        exit;
    }
}

// Total de itens (soma das quantidades) para o contador da navbar
$total_itens_carrinho = 0;
if (isset($_SESSION['carrinho'])) {
    foreach ($_SESSION['carrinho'] as $item) {
        $total_itens_carrinho += $item['quantidade'];
    }
}

// Total em R$ para o modal
$total_carrinho = 0;
if (isset($_SESSION['carrinho'])) {
    foreach ($_SESSION['carrinho'] as $item) {
        $total_carrinho += $item['preco'] * $item['quantidade'];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TRIFLORA - Floricultura</title>
    <link rel="stylesheet" href="css/style.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&display=swap"
        rel="stylesheet">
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
                <?php if (isset($_SESSION['cliente_id'])): ?>
                    <li>
                        <a href="painel_clientes.php" style="font-weight: bold;">
                            <i class="fa-regular fa-user"></i> Olá,
                            <?php echo explode(' ', $_SESSION['cliente_nome'])[0]; ?>
                        </a>
                    </li>
                    <li>
                        <a href="php/logout.php" style="color: rgb(12, 56, 14);">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i> Sair
                        </a>
                    </li>
                <?php else: ?>
                    <li><a href="login.php"><i class="fa-regular fa-user"></i> Cadastre-se</a></li>
                    <li><a href="login.php"><i class="fa-regular fa-user"></i> Login</a></li>
                <?php endif; ?>

                <li>
                    <a href="painel_clientes.php" class="btn-meus-pedidos">
                        <i class="fa-solid fa-box-open"></i> Meus Pedidos
                    </a>
                </li>


                <li>
                    <a href="#" class="cart-btn" onclick="toggleCart(); return false;">
                        <i class="fa-solid fa-cart-shopping"></i> Carrinho
                        <span class="cart-count"><?php echo $total_itens_carrinho; ?></span>
                    </a>
                </li>


            </ul>
        </nav>
    </header>

    <!-- BANNER -->
    <section class="banner">
        <img src="fotos/banner.png" alt="Banner Triflora">
    </section>

    <!-- PRODUTOS -->
    <section class="products-section" id="produtos">
        <h2 class="section-title">Nossos Produtos</h2>
        <div class="product-grid">

            <!-- LINHA 1 -->
            <div class="product-card">
                <div class="product-image"><img src="fotos/rosas.png" alt="Buquê de Rosas"></div>
                <div class="product-info">
                    <h3>Buquê de Rosas</h3>
                    <p>Rosas frescas selecionadas.</p>
                    <span class="price">R$ 89,90</span>
                    <button type="button" class="btn-add"
                        onclick="adicionarAoCarrinho(this, 1, 'Buquê de Rosas', 89.90, 'fotos/rosas.png')">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image"><img src="fotos/girassol.png" alt="Arranjo de Girassóis"></div>
                <div class="product-info">
                    <h3>Arranjo de Girassóis</h3>
                    <p>Energia e alegria para seu dia.</p>
                    <span class="price">R$ 120,00</span>
                    <button type="button" class="btn-add"
                        onclick="adicionarAoCarrinho(this, 2, 'Arranjo de Girassóis', 120.00, 'fotos/girassol.png')">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image"><img src="fotos/tulipa.png" alt="Tulipas Rosa"></div>
                <div class="product-info">
                    <h3>Tulipas Rosa</h3>
                    <p>Elegância e delicadeza.</p>
                    <span class="price">R$ 85,00</span>
                    <button type="button" class="btn-add"
                        onclick="adicionarAoCarrinho(this, 3, 'Tulipas Rosa', 85.00, 'fotos/tulipa.png')">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image"><img src="fotos/orquideas.png" alt="Orquídeas"></div>
                <div class="product-info">
                    <h3>Orquídeas</h3>
                    <p>Perfeita para presentear.</p>
                    <span class="price">R$ 150,00</span>
                    <button type="button" class="btn-add"
                        onclick="adicionarAoCarrinho(this, 4, 'Orquídeas', 150.00, 'fotos/orquideas.png')">Adicionar</button>
                </div>
            </div>

            <!-- LINHA 2 -->
            <div class="product-card">
                <div class="product-image"><img src="fotos/margaridas.png" alt="Buquê de Margaridas"></div>
                <div class="product-info">
                    <h3>Buquê de Margaridas</h3>
                    <p>Simplicidade e charme.</p>
                    <span class="price">R$ 65,00</span>
                    <button type="button" class="btn-add"
                        onclick="adicionarAoCarrinho(this, 5, 'Buquê de Margaridas', 65.00, 'fotos/margaridas.png')">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image"><img src="fotos/peonias.png" alt="Arranjo de Peônias"></div>
                <div class="product-info">
                    <h3>Arranjo de Peônias</h3>
                    <p>Flores exuberantes e românticas.</p>
                    <span class="price">R$ 180,00</span>
                    <button type="button" class="btn-add"
                        onclick="adicionarAoCarrinho(this, 6, 'Arranjo de Peônias', 180.00, 'fotos/peonias.png')">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image"><img src="fotos/cesta.png" alt="Cesta Primavera"></div>
                <div class="product-info">
                    <h3>Cesta Primavera</h3>
                    <p>Uma mistura única de cores.</p>
                    <span class="price">R$ 210,00</span>
                    <button type="button" class="btn-add"
                        onclick="adicionarAoCarrinho(this, 7, 'Cesta Primavera', 210.00, 'fotos/cesta.png')">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image"><img src="fotos/premium.png" alt="Buquê Premium"></div>
                <div class="product-info">
                    <h3>Buquê Premium</h3>
                    <p>Seleção das melhores flores.</p>
                    <span class="price">R$ 250,00</span>
                    <button type="button" class="btn-add"
                        onclick="adicionarAoCarrinho(this, 8, 'Buquê Premium', 250.00, 'fotos/premium.png')">Adicionar</button>
                </div>
            </div>

            <!-- LINHA 3 -->
            <div class="product-card">
                <div class="product-image"><img src="fotos/romantico.png" alt="Buquê Romântico"></div>
                <div class="product-info">
                    <h3>Buquê Romântico</h3>
                    <p>Para declarar o seu amor.</p>
                    <span class="price">R$ 140,00</span>
                    <button type="button" class="btn-add"
                        onclick="adicionarAoCarrinho(this, 9, 'Buquê Romântico', 140.00, 'fotos/romantico.png')">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image"><img src="fotos/solitário.png" alt="Girassol Solitário"></div>
                <div class="product-info">
                    <h3>Girassol Solitário</h3>
                    <p>Um toque de luz e alegria.</p>
                    <span class="price">R$ 45,00</span>
                    <button type="button" class="btn-add"
                        onclick="adicionarAoCarrinho(this, 10, 'Girassol Solitário', 45.00, 'fotos/solitário.png')">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image"><img src="fotos/lirios.png" alt="Lírios Brancos"></div>
                <div class="product-info">
                    <h3>Lírios Rosa</h3>
                    <p>Paz e serenidade.</p>
                    <span class="price">R$ 85,00</span>
                    <button type="button" class="btn-add"
                        onclick="adicionarAoCarrinho(this, 11, 'Lírios Rosa', 85.00, 'fotos/lirios.png')">Adicionar</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image"><img src="fotos/campestre.png" alt="Arranjo Campestre"></div>
                <div class="product-info">
                    <h3>Arranjo Campestre</h3>
                    <p>Delicadeza para o seu lar.</p>
                    <span class="price">R$ 95,00</span>
                    <button type="button" class="btn-add"
                        onclick="adicionarAoCarrinho(this, 12, 'Arranjo Campestre', 95.00, 'fotos/campestre.png')">Adicionar</button>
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

            <!-- ITENS DO CARRINHO -->
            <div id="cart-items" class="cart-items">
                <?php if (empty($_SESSION['carrinho'])): ?>
                    <p style="text-align:center; color:#777; padding:20px;">Seu carrinho está vazio.</p>
                <?php else: ?>
                    <?php foreach ($_SESSION['carrinho'] as $id_prod => $item):
                        $subtotal = $item['preco'] * $item['quantidade'];
                        ?>
                        <div class="cart-item"
                            style="display:flex; align-items:center; gap:10px; padding:10px 0; border-bottom:1px solid #eee;">
                            <img src="<?php echo $item['imagem']; ?>" alt="<?php echo $item['nome']; ?>"
                                style="width:50px; height:50px; object-fit:cover; border-radius:6px;">
                            <div style="flex:1;">
                                <strong><?php echo $item['nome']; ?></strong><br>
                                <small>R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?> cada</small>
                            </div>
                            <div style="display:flex; align-items:center; gap:5px;">
                                <!-- Diminuir -->
                                <button type="button" onclick="atualizarQtd(<?php echo $id_prod; ?>, -1)"
                                    style="width:25px; height:25px; border:none; background:#eee; border-radius:4px; cursor:pointer;">−</button>
                                <span><?php echo $item['quantidade']; ?></span>
                                <!-- Aumentar -->
                                <button type="button" onclick="atualizarQtd(<?php echo $id_prod; ?>, 1)"
                                    style="width:25px; height:25px; border:none; background:#eee; border-radius:4px; cursor:pointer;">+</button>
                            </div>
                            <strong style="min-width:70px; text-align:right;">R$
                                <?php echo number_format($subtotal, 2, ',', '.'); ?></strong>
                            <!-- Remover -->
                            <button type="button" onclick="removerItem(<?php echo $id_prod; ?>)"
                                style="border:none; background:none; color:#c00; cursor:pointer; font-size:1.1rem;">&times;</button>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- FOOTER DO CARRINHO -->
            <div class="cart-footer">
                <div class="cart-total">
                    <strong>Total:</strong> <span id="cart-total-price">R$
                        <?php echo number_format($total_carrinho, 2, ',', '.'); ?></span>
                </div>

                <?php if (!empty($_SESSION['carrinho'])): ?>
                    <?php if (isset($_SESSION['cliente_id'])): ?>
                        <!-- Formulário que envia para o arquivo na RAIZ -->
                        <form method="POST" action="pagamento.php" style="width:100%;">
                            <button type="submit" class="btn-checkout" style="width:100%;">Finalizar Compra</button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="btn-checkout"
                            style="width:100%; display:block; text-align:center; text-decoration:none; padding:12px; box-sizing:border-box;">Fazer
                            Login para Finalizar</a>
                    <?php endif; ?>
                <?php else: ?>
                    <button class="btn-checkout" disabled style="opacity:0.5; cursor:not-allowed;">Finalizar Compra</button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT DO CARRINHO (AJAX) -->
    <script>
        // Abre e fecha o modal
        function toggleCart() {
            document.getElementById('cart-modal').classList.toggle('open');
        }

        // --- FUNÇÃO PARA ADICIONAR (Sem recarregar) ---
        function adicionarAoCarrinho(botao, id, nome, preco, imagem) {
            const textoOriginal = botao.innerText;
            botao.innerText = 'Adicionando...';
            botao.disabled = true;

            const formData = new FormData();
            formData.append('ajax', 'true');
            formData.append('acao', 'adicionar');
            formData.append('id_produto', id);
            formData.append('nome', nome);
            formData.append('preco', preco);
            formData.append('imagem', imagem);

            fetch('index.php', { method: 'POST', body: formData })
                .then(() => {
                    atualizarInterfaceCarrinho();
                    botao.innerText = 'Adicionado!';
                    setTimeout(() => {
                        botao.innerText = textoOriginal;
                        botao.disabled = false;
                    }, 800);
                });
        }

        // --- FUNÇÃO PARA MUDAR A QUANTIDADE (+/-) ---
        function atualizarQtd(id, delta) {
            const formData = new FormData();
            formData.append('ajax', 'true');
            formData.append('acao', 'alterar_qtd');
            formData.append('id_produto', id);
            formData.append('delta', delta);

            fetch('index.php', { method: 'POST', body: formData })
                .then(() => atualizarInterfaceCarrinho());
        }

        // --- FUNÇÃO PARA REMOVER ITEM ---
        function removerItem(id) {
            const formData = new FormData();
            formData.append('ajax', 'true');
            formData.append('acao', 'remover');
            formData.append('id_produto', id);

            fetch('index.php', { method: 'POST', body: formData })
                .then(() => atualizarInterfaceCarrinho());
        }

        // --- ATUALIZA O HTML DO MODAL E O CONTADOR SEM PISCAR A TELA ---
        function atualizarInterfaceCarrinho() {
            fetch('index.php')
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    const novoContador = doc.querySelector('.cart-count').innerText;
                    const novoHtmlCarrinho = doc.querySelector('#cart-items').innerHTML;
                    const novoTotal = doc.querySelector('#cart-total-price').innerText;

                    document.querySelector('.cart-count').innerText = novoContador;
                    document.querySelector('#cart-items').innerHTML = novoHtmlCarrinho;
                    document.querySelector('#cart-total-price').innerText = novoTotal;

                    // Atualiza o rodapé também, para o botão de finalizar aparecer/desaparecer corretamente
                    document.querySelector('.cart-footer').innerHTML = doc.querySelector('.cart-footer').innerHTML;
                });
        }
    </script>
</body>

</html>