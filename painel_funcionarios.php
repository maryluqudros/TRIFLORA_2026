<?php
// Inicia a sessão
session_start();

// BLOQUEIO DE SEGURANÇA
if (!isset($_SESSION['funcionario_id'])) {
    header("Location: login.php");
    exit;
}

// 1. Puxa a conexão com o banco (está dentro da pasta php)
require_once 'php/conexao.php';

// 2. Pega os dados da sessão
$nome_funcionario = $_SESSION['funcionario_nome'];
$cargo_funcionario = $_SESSION['funcionario_cargo'];

// 3. BUSCA OS PEDIDOS NO BANCO DE DADOS
$sql_pedidos = "SELECT p.id, p.valor_total, p.status, p.data_pedido, c.nome as cliente_nome 
                FROM pedidos p 
                JOIN clientes c ON p.cliente_id = c.id 
                ORDER BY p.id DESC";

$resultado_pedidos = mysqli_query($conexao, $sql_pedidos);
?> 

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Funcionário - TRIFLORA</title>
    <!-- Fontes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@500;700&display=swap" rel="stylesheet">
    
    <style>
        /* --- RESET --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Lato', sans-serif;
            background-color: #f4f6f8; /* Fundo cinza bem claro, típico de dashboards */
            color: #333;
            display: flex;
            min-height: 100vh;
        }

        /* --- SIDEBAR (BARRA LATERAL) --- */
        .sidebar {
            width: 250px;
            background-color: #2d4a22; /* Verde Escuro TRIFLORA */
            color: #fff;
            display: flex;
            flex-direction: column;
            padding: 30px 0;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
        }

        .sidebar-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            text-align: center;
            letter-spacing: 2px;
            margin-bottom: 40px;
            color: #fff;
            text-decoration: none;
        }

        .sidebar-menu {
            list-style: none;
            flex: 1;
        }

        .sidebar-menu li a {
            display: block;
            padding: 15px 30px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-weight: 400;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .sidebar-menu li a:hover, 
        .sidebar-menu li a.active {
            background-color: rgba(255,255,255,0.1);
            color: #fff;
            border-left-color: #f29c38; /* Detalhe Laranja */
        }

        .sidebar-footer {
            padding: 0 30px;
        }

        .btn-logout-side {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #e74c3c;
            color: #fff;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 700;
            transition: background 0.3s;
        }

        .btn-logout-side:hover {
            background-color: #c0392b;
        }

        /* --- CONTEÚDO PRINCIPAL --- */
        .main-content {
            margin-left: 250px; /* Deixa espaço para a sidebar */
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
        }

        /* Topo do Conteúdo */
        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .top-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: #2d4a22;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #fff;
            padding: 10px 20px;
            border-radius: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .user-profile span {
            font-weight: 700;
            color: #2d4a22;
        }

        .cargo-badge {
            background-color: #f08a9e; /* Rosa */
            color: #fff;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* --- ÁREA CENTRAL (CARDS) --- */
        .dashboard-wrapper {
            background-color: #fff;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            width: 100%;
            max-width: 1000px;
            margin: 0 auto; /* Centraliza o bloco branco na tela */
        }

        .welcome-text {
            text-align: center;
            margin-bottom: 40px;
            color: #666;
        }

        /* Grid de Resumo (Topo) */
        .resumo-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .resumo-card {
            background: #faf6f0;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            border-bottom: 3px solid #ccc;
        }

        .resumo-card.laranja { border-bottom-color: #f29c38; }
        .resumo-card.rosa { border-bottom-color: #f08a9e; }
        .resumo-card.verde { border-bottom-color: #6b8c5e; }

        .resumo-card .numero {
            font-size: 2rem;
            font-weight: 700;
            color: #2d4a22;
            display: block;
            font-family: 'Playfair Display', serif;
        }

        .resumo-card .label {
            font-size: 0.85rem;
            color: #777;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 5px;
            display: block;
        }

        /* Mural de Avisos */
        .mural-avisos {
            background-color: #fffaf5;
            border: 1px solid #fce4d4;
            border-left: 5px solid #f29c38;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 40px;
        }

        .mural-avisos h3 {
            font-size: 1.1rem;
            color: #2d4a22;
            margin-bottom: 5px;
        }

        .mural-avisos p {
            color: #666;
            font-size: 0.95rem;
            font-style: italic;
        }

        /* Grid de Ações (Cards Menores) */
        .acoes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .card-acao {
            background: #ffffff;
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card-acao:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(45, 74, 34, 0.08);
            border-color: #d1d9d0;
        }

        .card-acao h3 {
            font-family: 'Playfair Display', serif;
            color: #2d4a22;
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        .card-acao p {
            color: #777;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .btn-acao {
            display: inline-block;
            padding: 10px 20px;
            background-color: #f4f6f8;
            color: #2d4a22;
            border-radius: 5px;
            font-weight: 700;
            font-size: 0.85rem;
            transition: background 0.3s;
        }

        .card-acao:hover .btn-acao {
            background-color: #2d4a22;
            color: #fff;
        }

        .card-gerente {
            border: 2px solid #f29c38;
        }

        /* Link para voltar à loja */
        .back-to-store {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .back-to-store a {
            color: #f29c38;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
        }

        .back-to-store a:hover {
            text-decoration: underline;
        }

        /* --- RESPONSIVIDADE (CELULAR) --- */
        @media (max-width: 900px) {
            body {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 15px;
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }
            .sidebar-logo {
                margin-bottom: 0;
                font-size: 1.3rem;
            }
            .sidebar-menu, .sidebar-footer {
                display: none; /* Esconde o menu lateral no celular */
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            .top-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            .resumo-grid {
                grid-template-columns: 1fr;
            }
            .dashboard-wrapper {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <a href="index.php" class="sidebar-logo">TRIFLORA</a>
        
        <ul class="sidebar-menu">
            <li><a href="#" class="active">Visão Geral</a></li>
            <li><a href="#">Gerenciar Estoque</a></li>
            <li><a href="#">Pedidos</a></li>
            <?php if ($cargo_funcionario == 'gerente'): ?>
            <li><a href="#">Equipe</a></li>
            <?php endif; ?>
        </ul>

        <div class="sidebar-footer">
            <a href="php/logout.php" class="btn-logout-side">Sair do Sistema</a>
        </div>
    </aside>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">
        
        <!-- Topo -->
        <header class="top-header">
            <h1>Painel de Controle</h1>
            <div class="user-profile">
                <span><?php echo $nome_funcionario; ?></span>
                <span class="cargo-badge"><?php echo $cargo_funcionario; ?></span>
            </div>
        </header>

        <!-- Bloco Centralizado -->
        <div class="dashboard-wrapper">
            
            <p class="welcome-text">Bem-vindo(a) de volta! Aqui está o resumo da loja hoje.</p>

            <!-- Resumo -->
            <div class="resumo-grid">
                <div class="resumo-card laranja">
                    <span class="numero">12</span>
                    <span class="label">Pedidos Hoje</span>
                </div>
                <div class="resumo-card rosa">
                    <span class="numero">45</span>
                    <span class="label">Produtos no Estoque</span>
                </div>
                <div class="resumo-card verde">
                    <span class="numero" style="font-size: 1.5rem; line-height: 2.5rem;">Aberta</span>
                    <span class="label">Status da Loja</span>
                </div>
            </div>

            <!-- Avisos -->
            <div class="mural-avisos">
                <h3>📢 Mural de Avisos</h3>
                <p>"Pessoal, não esqueçam de conferir a temperatura da câmara fria antes de irem embora. As rosas importadas chegaram!"</p>
            </div>

                        <!-- NOVO: Lista de Pedidos Recebidos -->
            <div style="background: #fff; border: 1px solid #eee; border-radius: 10px; padding: 25px; margin-bottom: 30px; width: 100%;">
                <h3 style="font-family: 'Playfair Display', serif; color: #2d4a22; margin-bottom: 15px;">🛒 Últimos Pedidos Recebidos</h3>
                
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background: #faf6f0; border-bottom: 2px solid #eee;">
                            <th style="padding: 10px; color: #2d4a22;">Pedido</th>
                            <th style="padding: 10px; color: #2d4a22;">Cliente</th>
                            <th style="padding: 10px; color: #2d4a22;">Total</th>
                            <th style="padding: 10px; color: #2d4a22;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if (mysqli_num_rows($resultado_pedidos) > 0) {
                            while($pedido = mysqli_fetch_assoc($resultado_pedidos)) { 
                        ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 10px;">#<?php echo $pedido['id']; ?></td>
                            <td style="padding: 10px;"><?php echo $pedido['cliente_nome']; ?></td>
                            <td style="padding: 10px;">R$ <?php echo number_format($pedido['valor_total'], 2, ',', '.'); ?></td>
                            <td style="padding: 10px;">
                                <span style="background: #fce4d4; color: #d8822b; padding: 3px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: bold;">
                                    <?php echo $pedido['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php 
                            } 
                        } else {
                            echo "<tr><td colspan='4' style='padding: 10px; text-align: center; color: #777;'>Nenhum pedido recebido ainda.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Ações -->
            <div class="acoes-grid">
                <a href="#" class="card-acao">
                    <div>
                        <h3>Gerenciar Estoque</h3>
                        <p>Adicionar, editar ou remover produtos.</p>
                    </div>
                    <span class="btn-acao">Acessar</span>
                </a>

                <a href="#" class="card-acao">
                    <div>
                        <h3>Pedidos</h3>
                        <p>Visualizar e atualizar entregas.</p>
                    </div>
                    <span class="btn-acao">Acessar</span>
                </a>

                <?php if ($cargo_funcionario == 'gerente'): ?>
                <a href="#" class="card-acao card-gerente">
                    <div>
                        <h3>Equipe</h3>
                        <p>Gerenciar funcionários.</p>
                    </div>
                    <span class="btn-acao">Acessar</span>
                </a>
                <?php endif; ?>
            </div>

            <!-- Voltar para a loja -->
            <div class="back-to-store">
                <a href="index.php">← Voltar para a Loja (Ver o site)</a>
            </div>

        </div>
    </main>

</body>
</html>