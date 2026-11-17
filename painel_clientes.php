<?php
// Inicia a sessão para ler quem está logado
session_start();

// BLOQUEIO DE SEGURANÇA: Se não existir a sessão do cliente, expulsa para o login
if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit;
}

// Pega o nome guardado na sessão
$nome_cliente = $_SESSION['cliente_nome'];
$id_cliente = $_SESSION['cliente_id'];
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Minha Conta - TRIFLORA</title>
    <!-- Puxa as fontes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@500;700&display=swap"
        rel="stylesheet">

    <style>
        /* Reset básico */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Lato', sans-serif;
            background-color: #faf6f0;
            /* Fundo creme igual ao da loja */
            color: #333;
            min-height: 100vh;
        }

        /* Navbar Superior */
        .top-nav {
            background-color: #ffffff;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .top-nav .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d4a22;
            letter-spacing: 2px;
            text-decoration: none;
        }

        .user-info {
            font-size: 0.9rem;
            color: #666;
        }

        /* Container Centralizado */
        .painel-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 0 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            /* Centraliza tudo */
        }

        /* Cabeçalho */
        .header-painel {
            text-align: center;
            margin-bottom: 40px;
        }

        .header-painel h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: #2d4a22;
            margin-bottom: 10px;
        }

        .header-painel p {
            color: #666;
            font-size: 1.05rem;
        }

        /* Área de Cards */
        .cards-wrapper {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Card Principal (Dados) */
        .card-principal {
            background: #ffffff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            border-left: 5px solid #f08a9e;
            /* Detalhe rosa */
        }

        .card-principal h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: #2d4a22;
            margin-bottom: 15px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .card-principal p {
            color: #666;
            margin-bottom: 15px;
        }

        .dados-lista {
            list-style: none;
        }

        .dados-lista li {
            padding: 10px 0;
            border-bottom: 1px dashed #eee;
            font-size: 1rem;
            color: #444;
        }

        .dados-lista li:last-child {
            border-bottom: none;
        }

        .dados-lista strong {
            color: #2d4a22;
            display: inline-block;
            width: 150px;
        }

        /* Grid para os Cards Menores */
        .cards-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            width: 100%;
        }

        .card-menor {
            background: #ffffff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            text-align: center;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .card-menor h3 {
            font-family: 'Playfair Display', serif;
            color: #2d4a22;
            margin-bottom: 10px;
            font-size: 1.2rem;
        }

        .card-menor p {
            color: #777;
            font-size: 0.9rem;
        }

        .destaque-desconto {
            font-size: 1.5rem;
            font-weight: 700;
            color: #f29c38;
            /* Laranja */
            margin-top: 10px;
            display: block;
        }

        /* Botões Finais */
        .acoes-finais {
            margin-top: 40px;
            display: flex;
            gap: 15px;
            justify-content: center;
            width: 100%;
        }

        .btn {
            padding: 12px 25px;
            border-radius: 6px;
            font-weight: 700;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-outline {
            border: 1px solid #2d4a22;
            color: #2d4a22;
            background: transparent;
        }

        .btn-outline:hover {
            background: #2d4a22;
            color: #fff;
        }

        .btn-sair {
            background-color: #f29c38;
            /* Laranja da logo */
            color: #fff;
            border: 1px solid #f29c38;
        }

        .btn-sair:hover {
            background-color: #d8822b;
            border-color: #d8822b;
        }

        /* Responsividade para celular */
        @media (max-width: 600px) {
            .cards-grid {
                grid-template-columns: 1fr;
            }

            .header-painel h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="top-nav">
        <a href="index.php" class="logo">TRIFLORA</a>
        <span class="user-info">Olá, <strong><?php echo $nome_cliente; ?></strong></span>
    </nav>

    <!-- Conteúdo -->
    <div class="painel-container">

        <header class="header-painel">
            <h1>Bem-vindo(a), <?php echo $nome_cliente; ?>!</h1>
            <p>Que bom ter você por aqui. Acompanhe sua conta abaixo.</p>
        </header>

        <div class="cards-wrapper">

            <!-- Card Principal -->
            <div class="card-principal">
                <h2>Minha Conta</h2>
                <p>Aqui você pode acompanhar seus pedidos, atualizar seus dados e ver suas flores favoritas.</p>
                <ul class="dados-lista">
                    <li><strong>ID do Cliente:</strong> #<?php echo $id_cliente; ?></li>
                    <li><strong>Status:</strong> Ativo</li>
                    <li><strong>E-mail:</strong> (Oculto por segurança)</li>
                </ul>
            </div>

            <!-- NOVO: Meu Carrinho -->
            <div class="card-principal" style="margin-top: 20px;">
                <h2>Meu Carrinho</h2>
                <div id="lista-carrinho">
                    <!-- O JavaScript vai preencher aqui -->
                    <p style="color: #777;">Seu carrinho está vazio.</p>
                </div>
                <div id="total-carrinho"
                    style="margin-top: 15px; font-weight: bold; font-size: 1.2rem; color: #2d4a22; display: none;">
                    Total: R$ <span id="valor-total">0.00</span>
                </div>

                <form action="php/finalizar_pedido.php" method="POST" id="form-finalizar"
                    style="display: none; margin-top: 20px;">
                    <input type="hidden" name="carrinho_dados" id="input-carrinho">
                    <input type="hidden" name="valor_total" id="input-total">
                    <button type="submit" class="btn btn-sair" style="width: 100%;">Finalizar Pedido</button>
                </form>
            </div>

            <!-- Grid de Cards Menores -->
            <div class="cards-grid">

                <div class="card-menor">
                    <h3>Desconto Especial</h3>
                    <p>Você ganhou um mimo!</p>
                    <span class="destaque-desconto">10% OFF</span>
                    <p>na sua primeira compra</p>
                </div>

                <div class="card-menor">
                    <h3>Próximos Passos</h3>
                    <p>Em breve, esta área terá o histórico completo de compras e o rastreio das suas entregas.</p>
                </div>

            </div>
        </div>

        <!-- Botões -->
        <div class="acoes-finais">
            <a href="index.php" class="btn btn-outline">Voltar para a Loja</a>
            <a href="login.php" class="btn btn-sair">Sair da Conta</a>
        </div>

    </div>

</body>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        let carrinho = JSON.parse(localStorage.getItem('carrinhoTriflora')) || [];
        let lista = document.getElementById('lista-carrinho');
        let totalDiv = document.getElementById('total-carrinho');
        let formFinalizar = document.getElementById('form-finalizar');
        let total = 0;

        if (carrinho.length > 0) {
            lista.innerHTML = ''; // Limpa o "vazio"

            carrinho.forEach(item => {
                let subtotal = item.preco * item.quantidade;
                total += subtotal;
                lista.innerHTML += `
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #eee; padding: 10px 0;">
                    <span>${item.quantidade}x ${item.nome}</span>
                    <strong>R$ ${subtotal.toFixed(2).replace('.', ',')}</strong>
                </div>
            `;
            });

            // Mostra o total e o botão
            totalDiv.style.display = 'block';
            formFinalizar.style.display = 'block';
            document.getElementById('valor-total').innerText = total.toFixed(2).replace('.', ',');

            // Preenche os inputs escondidos com os dados do carrinho
            document.getElementById('input-carrinho').value = JSON.stringify(carrinho);
            document.getElementById('input-total').value = total;
        }
    });
</script>

</html>