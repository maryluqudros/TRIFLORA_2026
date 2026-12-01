<?php
session_start();
require_once 'php/conexao.php';

// Bloqueio: se não estiver logado, vai para o login
if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit;
}

// Se o carrinho estiver vazio, volta para a loja
if (empty($_SESSION['carrinho'])) {
    header("Location: index.php");
    exit;
}

// Calcula o total do carrinho
$total = 0;
foreach ($_SESSION['carrinho'] as $item) {
    $total += $item['preco'] * $item['quantidade'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Pagamento - TRIFLORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Lato', sans-serif;
            background-color: #faf6f0;
            color: #333;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .pagamento-container {
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            max-width: 500px;
            width: 100%;
            border-top: 6px solid #2d4a22;
        }
        h1 {
            font-family: 'Playfair Display', serif;
            color: #2d4a22;
            font-size: 1.8rem;
            text-align: center;
            margin-bottom: 10px;
        }
        .subtitulo {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
            font-size: 0.95rem;
        }
        .total-box {
            background: #faf6f0;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 25px;
        }
        .total-box span {
            display: block;
            font-size: 0.85rem;
            color: #777;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .total-box strong {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: #2d4a22;
        }
        .opcao-pagamento {
            display: block;
            border: 2px solid #eee;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .opcao-pagamento:hover {
            border-color: #f08a9e;
            background: #fff8f9;
        }
        .opcao-pagamento input[type="radio"] {
            display: none;
        }
        .opcao-pagamento input[type="radio"]:checked + .conteudo-opcao {
            color: #2d4a22;
        }
        .opcao-pagamento:has(input:checked) {
            border-color: #2d4a22;
            background: #f0f7ee;
        }
        .conteudo-opcao {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
        }
        .conteudo-opcao i {
            font-size: 1.5rem;
            color: #2d4a22;
        }
        .conteudo-opcao small {
            display: block;
            font-weight: 400;
            color: #777;
            font-size: 0.8rem;
            margin-top: 3px;
        }
        .btn-confirmar {
            width: 100%;
            padding: 15px;
            background-color: #2d4a22;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 20px;
            transition: background 0.3s;
        }
        .btn-confirmar:hover { background-color: #1e3316; }
        .btn-voltar {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #777;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .btn-voltar:hover { color: #2d4a22; }
    </style>
</head>
<body>

    <div class="pagamento-container">
        <h1>Forma de Pagamento</h1>
        <p class="subtitulo">Escolha como deseja pagar seu pedido</p>
        <?php if (($_GET['erro'] ?? '') === 'pedido'): ?>
            <p class="subtitulo" style="color: #8a2218;">Não foi possível registrar o pedido. Tente novamente.</p>
        <?php endif; ?>

        <div class="total-box">
            <span>Total do Pedido</span>
            <strong>R$ <?php echo number_format($total, 2, ',', '.'); ?></strong>
        </div>

        <form action="finalizar_pedido.php" method="POST">
            
            <label class="opcao-pagamento">
                <input type="radio" name="forma_pagamento" value="Pix" checked>
                <div class="conteudo-opcao">
                    <i class="fa-solid fa-qrcode"></i>
                    <div>
                        Pix
                        <small>Aprovação imediata</small>
                    </div>
                </div>
            </label>

            <label class="opcao-pagamento">
                <input type="radio" name="forma_pagamento" value="Cartão de Crédito">
                <div class="conteudo-opcao">
                    <i class="fa-solid fa-credit-card"></i>
                    <div>
                        Cartão de Crédito
                        <small>Em até 3x sem juros</small>
                    </div>
                </div>
            </label>

            <label class="opcao-pagamento">
                <input type="radio" name="forma_pagamento" value="Cartão de Débito">
                <div class="conteudo-opcao">
                    <i class="fa-solid fa-money-check-dollar"></i>
                    <div>
                        Cartão de Débito
                        <small>Pagamento à vista</small>
                    </div>
                </div>
            </label>

            <label class="opcao-pagamento">
                <input type="radio" name="forma_pagamento" value="Boleto">
                <div class="conteudo-opcao">
                    <i class="fa-solid fa-barcode"></i>
                    <div>
                        Boleto Bancário
                        <small>Vence em 2 dias úteis</small>
                    </div>
                </div>
            </label>

            <button type="submit" class="btn-confirmar">
                <i class="fa-solid fa-check"></i> Confirmar Pedido
            </button>

            <a href="index.php" class="btn-voltar">← Voltar para o carrinho</a>
        </form>
    </div>

</body>
</html>