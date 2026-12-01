<?php
// 1. CONEXÃO E SESSÃO
session_start();
require_once 'php/conexao.php'; // Puxa a conexão com o banco

// BLOQUEIO DE SEGURANÇA: Se não estiver logado, vai pro login
if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit;
}

$nome_cliente = $_SESSION['cliente_nome'];
$id_cliente = $_SESSION['cliente_id'];

// 2. LÓGICA PARA MOSTRAR O CARRINHO (Ainda na sessão, antes de finalizar)
// Se o cliente adicionou algo no index.php, vai estar no $_SESSION['carrinho']
$carrinho = isset($_SESSION['carrinho']) ? $_SESSION['carrinho'] : [];
$total_carrinho = 0;

// 3. LÓGICA PARA BUSCAR OS PEDIDOS JÁ FINALIZADOS NO BANCO
$sql_pedidos = "SELECT * FROM pedidos WHERE cliente_id = ? ORDER BY data_pedido DESC";
$stmt = $conn->prepare($sql_pedidos);
$stmt->bind_param("i", $id_cliente);
$stmt->execute();
$resultado_pedidos = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Minha Conta - TRIFLORA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@500;700&display=swap"
        rel="stylesheet">

    <style>
        /* --- SEU CSS ORIGINAL MANTIDO --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Lato', sans-serif;
            background-color: #faf6f0;
            color: #333;
            min-height: 100vh;
        }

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

        .painel-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 0 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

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

        .cards-wrapper {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .card-principal {
            background: #ffffff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            border-left: 5px solid #f08a9e;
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
            margin-top: 10px;
            display: block;
        }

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
            color: #fff;
            border: 1px solid #f29c38;
        }

        .btn-sair:hover {
            background-color: #d8822b;
            border-color: #d8822b;
        }

        @media (max-width: 600px) {
            .cards-grid {
                grid-template-columns: 1fr;
            }

            .header-painel h1 {
                font-size: 2rem;
            }
        }

        /* --- ESTILOS NOVOS PARA OS PEDIDOS --- */
        .pedido-item {
            border: 1px solid #eee;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            background: #fafafa;
        }

        .pedido-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-weight: bold;
            color: #2d4a22;
        }

        .status-badge {
            background: #f08a9e;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
        }

        .btn-remover {
            background: #ff4d4d;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.8rem;
        }

        .btn-remover:hover {
            background: #cc0000;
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

            <!-- Card Principal (Dados) -->
            <div class="card-principal">
                <h2>Minha Conta</h2>
                <p>Aqui você pode acompanhar seus pedidos, atualizar seus dados e ver suas flores favoritas.</p>
                <ul class="dados-lista">
                    <li><strong>ID do Cliente:</strong> #<?php echo $id_cliente; ?></li>
                    <li><strong>Status:</strong> Ativo</li>
                    <li><strong>E-mail:</strong> (Oculto por segurança)</li>
                </ul>
            </div>

            <!-- NOVO: MEUS PEDIDOS (Buscados do Banco) -->
            <div class="card-principal">
                <h2>Meus Pedidos</h2>
                <?php if ($resultado_pedidos->num_rows > 0): ?>
                    <?php while ($pedido = $resultado_pedidos->fetch_assoc()): ?>
                        <div class="pedido-item">
                            <div class="pedido-header">
                                <span>Pedido #<?php echo $pedido['id']; ?></span>
                                <span class="status-badge"><?php echo $pedido['status']; ?></span>
                            </div>
                            <p><strong>Data:</strong> <?php echo date('d/m/Y H:i', strtotime($pedido['data_pedido'])); ?></p>
                            <p><strong>Total:</strong> R$ <?php echo number_format($pedido['valor_total'], 2, ',', '.'); ?></p>
                            <?php if (!empty($pedido['forma_pagamento'])): ?>
                                <p><strong>Pagamento:</strong> <?php echo htmlspecialchars($pedido['forma_pagamento']); ?></p>
                            <?php endif; ?>
                            <!-- Aqui você pode puxar os itens se quiser, mas vamos deixar simples por enquanto -->
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color: #777;">Você ainda não fez nenhum pedido.</p>
                <?php endif; ?>
            </div>

            <!-- MEU CARRINHO (Ainda usando PHP Sessão) -->
            <div class="card-principal">
                <h2>Meu Carrinho</h2>
                <?php if (count($carrinho) > 0): ?>
                    <?php foreach ($carrinho as $id_prod => $item):
                        $subtotal = $item['preco'] * $item['quantidade'];
                        $total_carrinho += $subtotal;
                        ?>
                        <div
                            style="display: flex; justify-content: space-between; border-bottom: 1px solid #eee; padding: 10px 0; align-items: center;">
                            <span><?php echo $item['quantidade']; ?>x <?php echo $item['nome']; ?></span>
                            <div style="display: flex; gap: 10px; align-items: center;">
                                <strong>R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></strong>
                                <!-- Botão para remover item (opcional, mas bom ter) -->
                                <a href="php/remover_carrinho.php?id=<?php echo $id_prod; ?>" class="btn-remover">X</a>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div style="margin-top: 15px; font-weight: bold; font-size: 1.2rem; color: #2d4a22;">
                        Total: R$ <?php echo number_format($total_carrinho, 2, ',', '.'); ?>
                    </div>

                    <a href="pagamento.php" class="btn btn-sair" style="width: 100%; display: block; text-align: center; margin-top: 20px;">Finalizar Pedido</a>
                <?php else: ?>
                    <p style="color: #777;">Seu carrinho está vazio.</p>
                <?php endif; ?>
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
            <a href="php/logout.php" class="btn btn-sair">Sair da Conta</a>
        </div>

    </div>

</body>

</html>