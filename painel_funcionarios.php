<?php
// Inicia a sessão
session_start();

// BLOQUEIO DE SEGURANÇA: Só entra se for funcionário
if (!isset($_SESSION['funcionario_id'])) {
    header("Location: login.php");
    exit;
}

// 1. Puxa a conexão com o banco
require_once 'php/conexao.php';

// 2. Confere o acesso no banco (a sessão sozinha não decide a hierarquia)
$funcionario_id = (int) $_SESSION['funcionario_id'];
$stmt_me = $conexao->prepare("SELECT nome, cargo, nivel FROM funcionarios WHERE id = ?");
$stmt_me->bind_param("i", $funcionario_id);
$stmt_me->execute();
$me = $stmt_me->get_result()->fetch_assoc();

if (!$me) {
    $_SESSION = array();
    session_destroy();
    header("Location: login.php");
    exit;
}

$_SESSION['funcionario_nome'] = $me['nome'];
$_SESSION['funcionario_cargo'] = $me['cargo'];
$_SESSION['funcionario_nivel'] = $me['nivel'];

$nome_funcionario = $me['nome'];
$cargo_funcionario = $me['cargo'];
$eh_admin = $me['nivel'] === 'admin';

$mensagens = [
    'cadastrado' => 'Funcionário cadastrado com sucesso.',
    'excluido' => 'Funcionário excluído.',
    'sem_permissao' => 'Somente o administrador pode cadastrar ou excluir funcionários.',
    'nao_excluir_voce' => 'Você não pode excluir o próprio acesso.',
    'ultimo_admin' => 'Não é possível excluir o único administrador da loja.',
    'email_duplicado' => 'Já existe um funcionário com esse e-mail.',
    'dados_invalidos' => 'Confira os dados e tente novamente.',
];
$msg_codigo = $_GET['msg'] ?? '';
$msg_texto = $mensagens[$msg_codigo] ?? '';

// 3. LÓGICA PARA O FUNCIONÁRIO ATUALIZAR O STATUS DO PEDIDO
if (isset($_POST['atualizar_status'])) {
    $pedido_id = (int) $_POST['pedido_id'];
    $novo_status = $_POST['novo_status'] ?? '';
    $status_permitidos = [
        'Aguardando pagamento',
        'Aguardando confirmação',
        'Confirmado',
        'Em preparação',
        'Saiu para entrega',
        'Entregue',
        'Cancelado',
    ];

    if ($pedido_id > 0 && in_array($novo_status, $status_permitidos, true)) {
        $sql_update = "UPDATE pedidos SET status = ? WHERE id = ?";
        $stmt = $conexao->prepare($sql_update);
        $stmt->bind_param("si", $novo_status, $pedido_id);
        $stmt->execute();
    }
}

// ==========================================
// BUSCANDO OS NÚMEROS REAIS DO BANCO
// ==========================================

// 4. Contar Pedidos de Hoje
$hoje = date('Y-m-d');
$sql_count_pedidos = "SELECT COUNT(id) as total_pedidos FROM pedidos WHERE data_pedido LIKE '$hoje%'";
$res_pedidos = mysqli_query($conexao, $sql_count_pedidos);
$dados_pedidos = mysqli_fetch_assoc($res_pedidos);
$pedidos_hoje = $dados_pedidos['total_pedidos'] ?? 0;

// 5. Contar produtos. A vitrine está no index.php; a tabela produtos é opcional.
$produtos_estoque = 12;
$check_produtos = mysqli_query($conexao, "SHOW TABLES LIKE 'produtos'");
if ($check_produtos && mysqli_num_rows($check_produtos) > 0) {
    $res_produtos = mysqli_query($conexao, "SELECT COUNT(id) as total_produtos FROM produtos");
    if ($res_produtos) {
        $dados_produtos = mysqli_fetch_assoc($res_produtos);
        $produtos_estoque = (int) ($dados_produtos['total_produtos'] ?? 0);
    }
}

// 6. BUSCA OS PEDIDOS PARA A TABELA (USANDO JOIN)
$sql_pedidos = "SELECT p.id, p.valor_total, p.status, p.forma_pagamento, p.data_pedido, c.nome as nome_cliente 
                FROM pedidos p 
                JOIN clientes c ON p.cliente_id = c.id 
                ORDER BY p.id DESC";
$resultado_pedidos = mysqli_query($conexao, $sql_pedidos);

$lista_funcionarios = [];
if ($eh_admin) {
    $res_func = mysqli_query($conexao, "SELECT id, nome, email, cargo, nivel FROM funcionarios ORDER BY FIELD(nivel, 'admin', 'funcionario'), nome ASC");
    if ($res_func) {
        while ($row = mysqli_fetch_assoc($res_func)) {
            $lista_funcionarios[] = $row;
        }
    }
}
?> 

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Funcionário - TRIFLORA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@500;700&display=swap" rel="stylesheet">
    
    <style>
        /* --- RESET --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Lato', sans-serif;
            background-color: #f4f6f8;
            color: #333;
            display: flex;
            min-height: 100vh;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: 250px;
            background-color: #2d4a22;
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

        .sidebar-menu { list-style: none; flex: 1; }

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
            border-left-color: #f29c38;
        }

        .sidebar-footer { padding: 0 30px; }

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

        .btn-logout-side:hover { background-color: #c0392b; }

        /* --- CONTEÚDO PRINCIPAL --- */
        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
        }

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

        .user-profile span { font-weight: 700; color: #2d4a22; }

        .cargo-badge {
            background-color: #f08a9e;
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
            margin: 0 auto;
        }

        .welcome-text {
            text-align: center;
            margin-bottom: 40px;
            color: #666;
        }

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

        .mural-avisos {
            background-color: #fffaf5;
            border: 1px solid #fce4d4;
            border-left: 5px solid #f29c38;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 40px;
        }

        .mural-avisos h3 { font-size: 1.1rem; color: #2d4a22; margin-bottom: 5px; }
        .mural-avisos p { color: #666; font-size: 0.95rem; font-style: italic; }

        /* --- TABELA DE PEDIDOS --- */
        .tabela-pedidos {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .tabela-pedidos thead {
            background-color: #faf6f0;
            border-bottom: 2px solid #eee;
        }

        .tabela-pedidos th {
            padding: 15px 10px;
            text-align: left;
            color: #2d4a22;
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
        }

        .tabela-pedidos td {
            padding: 15px 10px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
            font-size: 0.95rem;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 700;
            display: inline-block;
        }

        .status-aguardando { background: #fff3cd; color: #856404; }
        .status-confirmado { background: #cce5ff; color: #004085; }
        .status-preparacao { background: #e2e3e5; color: #383d41; }
        .status-entrega { background: #d4edda; color: #155724; }
        .status-entregue { background: #28a745; color: #fff; }
        .status-cancelado { background: #f8d7da; color: #721c24; }

        .form-status { display: flex; gap: 8px; align-items: center; }

        .form-status select {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Lato', sans-serif;
            font-size: 0.85rem;
            color: #333;
            background-color: #f9f9f9;
            cursor: pointer;
        }

        .btn-atualizar {
            background-color: #2d4a22;
            color: #fff;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 700;
            font-size: 0.8rem;
            transition: background 0.3s;
        }

        .btn-atualizar:hover { background-color: #1e3316; }

        .alerta {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        .alerta.ok { background: #e8f6ee; color: #1e6b3a; border: 1px solid #b7e0c5; }
        .alerta.erro { background: #fdecea; color: #8a2218; border: 1px solid #f5c2c0; }

        .badge-admin { background-color: #2d4a22; }
        .badge-func { background-color: #f29c38; }

        .form-equipe {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 25px;
        }

        .form-equipe label {
            display: block;
            font-size: 0.8rem;
            font-weight: 700;
            color: #2d4a22;
            margin-bottom: 4px;
        }

        .form-equipe input,
        .form-equipe select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-family: 'Lato', sans-serif;
        }

        .form-equipe .largura-total { grid-column: 1 / -1; }

        .btn-excluir {
            background-color: #e74c3c;
            color: #fff;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 700;
            font-size: 0.8rem;
        }

        .btn-excluir:hover { background-color: #c0392b; }

        .voce-mesmo {
            color: #777;
            font-size: 0.85rem;
            font-style: italic;
        }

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

        .back-to-store a:hover { text-decoration: underline; }

        @media (max-width: 900px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: relative; padding: 15px; flex-direction: row; justify-content: space-between; align-items: center; }
            .sidebar-logo { margin-bottom: 0; font-size: 1.3rem; }
            .sidebar-menu, .sidebar-footer { display: none; }
            .main-content { margin-left: 0; padding: 20px; }
            .top-header { flex-direction: column; gap: 15px; align-items: flex-start; }
            .resumo-grid { grid-template-columns: 1fr; }
            .dashboard-wrapper { padding: 20px; }
            .tabela-pedidos th, .tabela-pedidos td { padding: 10px 5px; font-size: 0.85rem; }
            .form-status { flex-direction: column; align-items: flex-start; }
            .form-equipe { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <a href="index.php" class="sidebar-logo">TRIFLORA</a>
        
        <ul class="sidebar-menu">
            <li><a href="#visao" class="active">Visão Geral</a></li>
            <?php if ($eh_admin): ?>
                <li><a href="#equipe">Equipe</a></li>
            <?php endif; ?>
        </ul>

        <div class="sidebar-footer">
            <a href="php/logout.php" class="btn-logout-side">Sair do Sistema</a>
        </div>
    </aside>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">
        
        <header class="top-header">
            <h1>Painel de Controle</h1>
            <div class="user-profile">
                <span><?php echo htmlspecialchars($nome_funcionario); ?></span>
                <span class="cargo-badge <?php echo $eh_admin ? 'badge-admin' : 'badge-func'; ?>">
                    <?php echo $eh_admin ? 'Administrador' : htmlspecialchars(ucfirst($cargo_funcionario)); ?>
                </span>
            </div>
        </header>

        <div class="dashboard-wrapper" id="visao">

            <?php if ($msg_texto): ?>
                <div class="alerta <?php echo in_array($msg_codigo, ['cadastrado', 'excluido'], true) ? 'ok' : 'erro'; ?>">
                    <?php echo htmlspecialchars($msg_texto); ?>
                </div>
            <?php endif; ?>
            
            <p class="welcome-text">
                <?php if ($eh_admin): ?>
                    Você está no acesso administrativo. Além dos pedidos, pode ver, cadastrar e excluir a equipe.
                <?php else: ?>
                    Bem-vindo(a) de volta! Você pode acompanhar e atualizar os pedidos. A exclusão de funcionários fica com o administrador.
                <?php endif; ?>
            </p>

            <!-- RESUMO -->
            <div class="resumo-grid">
                <div class="resumo-card laranja">
                    <span class="numero"><?php echo $pedidos_hoje; ?></span>
                    <span class="label">Pedidos Hoje</span>
                </div>
                <div class="resumo-card rosa">
                    <span class="numero"><?php echo $produtos_estoque; ?></span>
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

            <!-- TABELA DE PEDIDOS RECEBIDOS -->
            <div style="background: #fff; border: 1px solid #eee; border-radius: 10px; padding: 25px; margin-bottom: 30px; width: 100%;">
                <h3 style="font-family: 'Playfair Display', serif; color: #2d4a22; margin-bottom: 15px;">🛒 Últimos Pedidos Recebidos</h3>
                
                <table class="tabela-pedidos">
                    <thead>
                        <tr>
                            <th>Pedido</th>
                            <th>Cliente</th>
                            <th>Pagamento</th>
                            <th>Total</th>
                            <th>Status Atual</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if (mysqli_num_rows($resultado_pedidos) > 0) {
                            while($pedido = mysqli_fetch_assoc($resultado_pedidos)) { 
                                $status_class = 'status-aguardando';
                                if ($pedido['status'] == 'Confirmado') $status_class = 'status-confirmado';
                                if ($pedido['status'] == 'Em preparação') $status_class = 'status-preparacao';
                                if ($pedido['status'] == 'Saiu para entrega') $status_class = 'status-entrega';
                                if ($pedido['status'] == 'Entregue') $status_class = 'status-entregue';
                                if ($pedido['status'] == 'Cancelado') $status_class = 'status-cancelado';
                        ?>
                        <tr>
                            <td><strong>#<?php echo $pedido['id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($pedido['nome_cliente']); ?></td>
                            <td><?php echo htmlspecialchars($pedido['forma_pagamento'] ?: '—'); ?></td>
                            <td>R$ <?php echo number_format($pedido['valor_total'], 2, ',', '.'); ?></td>
                            <td>
                                <span class="status-badge <?php echo $status_class; ?>">
                                    <?php echo $pedido['status']; ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" class="form-status">
                                    <input type="hidden" name="pedido_id" value="<?php echo $pedido['id']; ?>">
                                    <select name="novo_status">
                                        <option value="Aguardando pagamento" <?php if($pedido['status'] == 'Aguardando pagamento') echo 'selected'; ?>>Aguardando pagamento</option>
                                        <option value="Aguardando confirmação" <?php if($pedido['status'] == 'Aguardando confirmação') echo 'selected'; ?>>Aguardando</option>
                                        <option value="Confirmado" <?php if($pedido['status'] == 'Confirmado') echo 'selected'; ?>>Confirmado</option>
                                        <option value="Em preparação" <?php if($pedido['status'] == 'Em preparação') echo 'selected'; ?>>Em preparação</option>
                                        <option value="Saiu para entrega" <?php if($pedido['status'] == 'Saiu para entrega') echo 'selected'; ?>>Saiu p/ entrega</option>
                                        <option value="Entregue" <?php if($pedido['status'] == 'Entregue') echo 'selected'; ?>>Entregue</option>
                                        <option value="Cancelado" <?php if($pedido['status'] == 'Cancelado') echo 'selected'; ?>>Cancelado</option>
                                    </select>
                                    <button type="submit" name="atualizar_status" class="btn-atualizar">Atualizar</button>
                                </form>
                            </td>
                        </tr>
                        <?php 
                            } 
                        } else {
                            echo "<tr><td colspan='6' style='padding: 20px; text-align: center; color: #777;'>Nenhum pedido recebido ainda.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <?php if ($eh_admin): ?>
            <div id="equipe" style="background: #fff; border: 1px solid #eee; border-radius: 10px; padding: 25px; margin-bottom: 30px; width: 100%;">
                <h3 style="font-family: 'Playfair Display', serif; color: #2d4a22; margin-bottom: 8px;">Equipe</h3>
                <p style="color: #666; margin-bottom: 18px; font-size: 0.95rem;">Quem entra aqui pode operar a loja. Só o administrador exclui um funcionário, e ninguém exclui o próprio acesso.</p>

                <form action="php/funcionarios.php" method="POST" class="form-equipe">
                    <input type="hidden" name="acao" value="cadastro">
                    <div>
                        <label for="novo-nome">Nome</label>
                        <input type="text" id="novo-nome" name="nome" required>
                    </div>
                    <div>
                        <label for="novo-email">E-mail</label>
                        <input type="email" id="novo-email" name="email" required>
                    </div>
                    <div>
                        <label for="novo-senha">Senha</label>
                        <input type="password" id="novo-senha" name="senha" required>
                    </div>
                    <div>
                        <label for="novo-cargo">Cargo</label>
                        <select id="novo-cargo" name="cargo" required>
                            <option value="atendente">Atendente</option>
                            <option value="florista">Florista</option>
                            <option value="gerente">Gerente</option>
                        </select>
                    </div>
                    <div class="largura-total">
                        <label for="novo-nivel">Nível de acesso</label>
                        <select id="novo-nivel" name="nivel" required>
                            <option value="funcionario">Funcionário (não exclui a equipe)</option>
                            <option value="admin">Administrador (vê e exclui a equipe)</option>
                        </select>
                    </div>
                    <div class="largura-total">
                        <button type="submit" class="btn-atualizar">Cadastrar funcionário</button>
                    </div>
                </form>

                <table class="tabela-pedidos">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Cargo</th>
                            <th>Acesso</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lista_funcionarios as $func): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($func['nome']); ?></td>
                            <td><?php echo htmlspecialchars($func['email']); ?></td>
                            <td><?php echo htmlspecialchars(ucfirst($func['cargo'])); ?></td>
                            <td><?php echo $func['nivel'] === 'admin' ? 'Administrador' : 'Funcionário'; ?></td>
                            <td>
                                <?php if ((int) $func['id'] === $funcionario_id): ?>
                                    <span class="voce-mesmo">Seu acesso</span>
                                <?php else: ?>
                                    <form method="POST" action="php/funcionarios.php" onsubmit="return confirm('Excluir este funcionário?');">
                                        <input type="hidden" name="acao" value="excluir">
                                        <input type="hidden" name="id" value="<?php echo (int) $func['id']; ?>">
                                        <button type="submit" class="btn-excluir">Excluir</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

            <div class="back-to-store">
                <a href="index.php">← Voltar para a Loja (Ver o site)</a>
            </div>

        </div>
    </main>

</body>
</html>