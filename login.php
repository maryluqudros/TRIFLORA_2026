<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TRIFLORA - Acesso e Cadastro</title>
    <link rel="stylesheet" href="css/style1.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@500;700&display=swap" rel="stylesheet">
</head>
<body>

    <a href="index.php" class="back-home">Voltar para a loja</a>

    <div class="auth-wrapper">
        
        <div class="auth-header">
            <a href="index.php" class="logo">
                <img src="fotos/logo.png" alt="Logo Triflora">
                <span>TRIFLORA</span>
            </a>
            <p>Bem-vindo(a). Faça seu login ou crie sua conta.</p>
        </div>

        <!-- Abas Principais -->
        <div class="main-tabs">
            <button class="main-tab-btn active" onclick="openMainTab('cliente')">Sou Cliente</button>
            <button class="main-tab-btn" onclick="openMainTab('funcionario')">Sou Funcionário</button>
        </div>

        <!-- CONTEÚDO: CLIENTE -->
        <div id="cliente" class="main-tab-content active">
            
            <div class="sub-tabs">
                <button class="sub-tab-btn active" onclick="openSubTab('cliente', 'login')">Login</button>
                <button class="sub-tab-btn" onclick="openSubTab('cliente', 'cadastro')">Criar Conta</button>
            </div>

            <!-- Login Cliente -->
            <div id="cliente-login" class="sub-tab-content active">
                <form action="php/clientes.php" method="POST" class="auth-form">
                    <input type="hidden" name="acao" value="login">
                    <div class="input-group">
                        <label for="cli-email-login">E-mail</label>
                        <input type="email" id="cli-email-login" name="email" placeholder="seu@email.com" required>
                    </div>
                    <div class="input-group">
                        <label for="cli-senha-login">Senha</label>
                        <input type="password" id="cli-senha-login" name="senha" placeholder="Sua senha" required>
                    </div>
                    <button type="submit" class="btn-submit">Entrar na Conta</button>
                    <a href="#" class="forgot-pass">Esqueceu a senha?</a>
                </form>
            </div>

            <!-- Cadastro Cliente -->
            <div id="cliente-cadastro" class="sub-tab-content">
                <form action="php/clientes.php" method="POST" class="auth-form">
                    <input type="hidden" name="acao" value="cadastro">
                    <div class="input-group">
                        <label for="cli-nome">Nome Completo</label>
                        <input type="text" id="cli-nome" name="nome" placeholder="Seu nome completo" required>
                    </div>
                    <div class="input-group">
                        <label for="cli-cpf">CPF</label>
                        <input type="text" id="cli-cpf" name="cpf" placeholder="000.000.000-00" required>
                    </div>
                    <div class="input-group">
                        <label for="cli-email-cad">E-mail</label>
                        <input type="email" id="cli-email-cad" name="email" placeholder="seu@email.com" required>
                    </div>
                    <div class="input-group">
                        <label for="cli-senha-cad">Senha</label>
                        <input type="password" id="cli-senha-cad" name="senha" placeholder="Crie uma senha forte" required>
                    </div>
                    <button type="submit" class="btn-submit">Criar Minha Conta</button>
                </form>
            </div>
        </div>

        <!-- CONTEÚDO: FUNCIONÁRIO -->
        <div id="funcionario" class="main-tab-content">
            
            <div class="sub-tabs">
                <button class="sub-tab-btn active" onclick="openSubTab('funcionario', 'login')">Login</button>
                <button class="sub-tab-btn" onclick="openSubTab('funcionario', 'cadastro')">Criar Acesso</button>
            </div>

            <!-- Login Funcionário -->
            <div id="funcionario-login" class="sub-tab-content active">
                <form action="php/funcionarios.php" method="POST" class="auth-form">
                    <input type="hidden" name="acao" value="login">
                    <div class="input-group">
                        <label for="func-email-login">E-mail Corporativo</label>
                        <input type="email" id="func-email-login" name="email" placeholder="nome@triflora.com" required>
                    </div>
                    <div class="input-group">
                        <label for="func-senha-login">Senha</label>
                        <input type="password" id="func-senha-login" name="senha" placeholder="Sua senha" required>
                    </div>
                    <button type="submit" class="btn-submit btn-func">Acessar Painel</button>
                </form>
            </div>

            <!-- Cadastro Funcionário -->
            <div id="funcionario-cadastro" class="sub-tab-content">
                <form action="php/funcionarios.php" method="POST" class="auth-form">
                    <input type="hidden" name="acao" value="cadastro">
                    <div class="input-group">
                        <label for="func-nome">Nome do Funcionário</label>
                        <input type="text" id="func-nome" name="nome" placeholder="Seu nome" required>
                    </div>
                    <div class="input-group">
                        <label for="func-cargo">Cargo</label>
                        <select id="func-cargo" name="cargo" required>
                            <option value="" disabled selected>Selecione o cargo...</option>
                            <option value="gerente">Gerente</option>
                            <option value="florista">Florista</option>
                            <option value="atendente">Atendente</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label for="func-email-cad">E-mail Corporativo</label>
                        <input type="email" id="func-email-cad" name="email" placeholder="nome@triflora.com" required>
                    </div>
                    <div class="input-group">
                        <label for="func-senha-cad">Senha</label>
                        <input type="password" id="func-senha-cad" name="senha" placeholder="Crie uma senha forte" required>
                    </div>
                    <div class="input-group">
                        <label for="func-codigo">Código de Acesso da Loja</label>
                        <input type="text" id="func-codigo" name="codigo_acesso" placeholder="Código fornecido pela gerência" required>
                        <small>Necessário para validar novos funcionários.</small>
                    </div>
                    <button type="submit" class="btn-submit btn-func">Criar Acesso de Funcionário</button>
                </form>
            </div>
        </div>

    </div>

    <script>
        function openMainTab(tabName) {
            let contents = document.querySelectorAll('.main-tab-content');
            contents.forEach(content => content.classList.remove('active'));

            let buttons = document.querySelectorAll('.main-tab-btn');
            buttons.forEach(btn => btn.classList.remove('active'));

            document.getElementById(tabName).classList.add('active');
            event.currentTarget.classList.add('active');
        }

        function openSubTab(mainTab, subTab) {
            let container = document.getElementById(mainTab);
            let subContents = container.querySelectorAll('.sub-tab-content');
            subContents.forEach(content => content.classList.remove('active'));

            let subButtons = container.querySelectorAll('.sub-tab-btn');
            subButtons.forEach(btn => btn.classList.remove('active'));

            document.getElementById(mainTab + '-' + subTab).classList.add('active');
            event.currentTarget.classList.add('active');
        }
    </script>
</body>
</html>