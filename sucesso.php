<?php
session_start();

// Verifica se o cliente está logado. Se não, volta pro login.
if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit;
}

$nome_cliente = explode(' ', $_SESSION['cliente_nome'])[0]; // Pega só o primeiro nome
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido Realizado - TRIFLORA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Lato', sans-serif;
            background-color: #faf6f0;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .sucesso-container {
            background: #ffffff;
            padding: 50px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            text-align: center;
            max-width: 500px;
            width: 100%;
            border-top: 6px solid #2d4a22; /* Verde Triflora */
        }
        .icone-sucesso {
            font-size: 4.5rem;
            color: #2d4a22;
            margin-bottom: 20px;
            animation: pop 0.6s ease-out;
        }
        @keyframes pop {
            0% { transform: scale(0); }
            80% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        h1 {
            font-family: 'Playfair Display', serif;
            color: #2d4a22;
            font-size: 2.2rem;
            margin-bottom: 15px;
        }
        p {
            color: #666;
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        .btn-voltar {
            background-color: #f08a9e;
            color: #fff;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1.1rem;
            display: inline-block;
            transition: background 0.3s, transform 0.2s;
            width: 100%;
            margin-bottom: 10px;
        }
        .btn-voltar:hover {
            background-color: #e07589;
            transform: translateY(-2px);
        }
        .btn-loja {
            color: #2d4a22;
            text-decoration: none;
            font-weight: bold;
            font-size: 0.95rem;
            display: block;
            margin-top: 10px;
        }
        .btn-loja:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="sucesso-container">
        <i class="fa-solid fa-circle-check icone-sucesso"></i>
        <h1>Pedido Confirmado!</h1>
        <p>Obrigado pela compra, <strong><?php echo $nome_cliente; ?></strong>! <br><br> Suas flores já estão sendo preparadas com muito carinho pela nossa equipe.</p>
        
        <a href="painel_clientes.php" class="btn-voltar">
            <i class="fa-solid fa-list-check"></i> Ver Meus Pedidos
        </a>
        
        <a href="index.php" class="btn-loja">
            <i class="fa-solid fa-arrow-left"></i> Voltar para a Loja
        </a>
    </div>

</body>
</html>