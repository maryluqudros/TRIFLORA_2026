<?php
// Inicia a sessão
session_start();

// BLOQUEIO DE SEGURANÇA
if (!isset($_SESSION['funcionario_id'])) {
    header("Location: login.php");
    exit;
}

// Pega os dados da sessão
$nome_funcionario = $_SESSION['funcionario_nome'];
$cargo_funcionario = $_SESSION['funcionario_cargo'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel do Funcionário - TRIFLORA</title>
    <!-- Fontes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@500;700&display=swap" rel="stylesheet">
    
    <style>
        /* --- RESET E ESTILOS GERAIS --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Lato', sans-serif;
            background-color: #faf6f0; /* Fundo creme */
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* --- NAVBAR SUPERIOR --- */
        .top-nav {
            background-color: #ffffff;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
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

        /* --- CONTAINER PRINCIPAL CENTRALIZADO --- */
        .painel-container {
            max-width: 850px;
            margin: 50px auto;
            padding: 0 20px;
            display: flex;
            flex-direction: column;
            align-items: center; /* Centraliza o conteúdo */
            flex: 1; /* Empurra o footer para baixo se precisar */
        }

        /* --- CABEÇALHO --- */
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

        .cargo-tag {
            display: inline-block;
            background-color: #f08a9e; /* Rosa */
            color: #ffffff;
            padding: 6px 18px;
            border-radius: 20px;
            font-size: 0.8rem;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .header-painel p {
            color: #666;
            font-size: 1.05rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* --- GRID DE CARDS --- */
        .grid-func {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            width: 100%;
            margin-bottom: 40px;
        }

        /* --- CARD INDIVIDUAL --- */
        .card-acao {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid rgba(0,0,0,0.05);
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-decoration: none;
            color: #333;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card-acao:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(45, 74, 34, 0.1);
            border-color: #e0d8cc;
        }

        .card-acao h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            color: #2d4a22;
            margin-bottom: 10px;
        }

        .card-acao p {
            color: #777;
            font-size: 0.95rem;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .card-acao .btn-link {
            color: #f29c38; /* Laranja */
            font-weight: 700;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }

        /* Card Especial para Gerente */
        .card-gerente {
            border: 2px solid #f29c38;
            background: #fffaf5;
        }

        /* --- ÁREA DE BOTÕES FINAIS --- */
        .acoes-finais {
            margin-top: auto;
            display: flex;
            gap: 15px;
            justify-content: center;
            width: 100%;
            padding-top: 20px;
            border-top: 1px solid rgba(0,0,0,0.05);
        }

        .btn {
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: 700;
            text-decoration: none;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            text-align: center;
            cursor: pointer;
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
            background-color: #e74c3c; /* Vermelho suave */
            color: #fff;
            border: 1px solid #e74c3c;
        }

        .btn-sair:hover {
            background-color: #c0392b;
            border-color: #c0392b;
        }

        /* Responsividade */
        @media (max-width: 600px) {
            .header-painel h1 {
                font-size: 2rem;
            }
            .acoes-finais {
                flex-direction: column;
            }
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar Superior -->
    <nav class="top-nav">
        <a href="index.php" class="logo">TRIFLORA</a>
        <span class="user-info">Sessão iniciada como <strong><?php echo $nome_funcionario; ?></strong></span>
    </nav>

    <!-- Conteúdo Principal -->
    <div class="painel-container">
        
        <!-- Cabeçalho -->
        <header class="header-painel">
            <span class="cargo-tag"><?php echo $cargo_funcionario; ?></span>
            <h1>Olá, <?php echo $nome_funcionario; ?>!</h1>
            <p>Este é o seu painel de controle da Triflora. Use os atalhos abaixo para gerenciar a loja.</p>
        </header>

        <!-- Cards de Ação -->
        <div class="grid-func">
            
            <a href="#" class="card-acao">
                <div>
                    <h3>Gerenciar Estoque</h3>
                    <p>Adicionar, editar ou remover produtos do catálogo.</p>
                </div>
                <span class="btn-link">Acessar (Em breve)</span>
            </a>

            <a href="#" class="card-acao">
                <div>
                    <h3>Pedidos</h3>
                    <p>Visualizar e atualizar o status das entregas e vendas.</p>
                </div>
                <span class="btn-link">Acessar (Em breve)</span>
            </a>

            <!-- Condicional para Gerente -->
            <?php if ($cargo_funcionario == 'gerente'): ?>
            <a href="#" class="card-acao card-gerente">
                <div>
                    <h3>Equipe</h3>
                    <p>Gerenciar funcionários e permissões de acesso.</p>
                </div>
                <span class="btn-link">Acessar (Em breve)</span>
            </a>
            <?php endif; ?>

        </div>

        <!-- Botões Finais -->
        <div class="acoes-finais">
            <a href="index.php" class="btn btn-outline">Voltar para a Loja</a>
            <a href="login.php" class="btn btn-sair">Encerrar Sessão</a>
        </div>

    </div>

</body>
</html>