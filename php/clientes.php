<?php
// 1. Inicia a sessão para podermos logar o usuário depois
session_start();

// 2. Puxa o arquivo de conexão que acabamos de criar
require_once 'conexao.php';

// 3. Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $acao = $_POST['acao']; 

    // ==========================================
    // LÓGICA DE CADASTRO
    // ==========================================
    if ($acao == 'cadastro') {
        // Pega os dados do formulário
        $nome = $_POST['nome'];
        $cpf = $_POST['cpf'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        // Criptografa a senha para segurança
        $senha_criptografada = password_hash($senha, PASSWORD_DEFAULT);

        // Monta o comando SQL (INSERT)
        $sql = "INSERT INTO clientes (nome, cpf, email, senha) 
                VALUES ('$nome', '$cpf', '$email', '$senha_criptografada')";

        // Executa no banco
        $resultado = mysqli_query($conexao, $sql);

        if ($resultado) {
            // Deu certo! Volta para o login com mensagem de sucesso
            header("Location: ../login.php?sucesso=cadastrado");
            exit;
        } else {
            // Deu erro (provavelmente CPF ou Email já existem)
            echo "Erro ao cadastrar: " . mysqli_error($conexao);
        }
    }

    // ==========================================
    // LÓGICA DE LOGIN
    // ==========================================
    elseif ($acao == 'login') {
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        // Monta o comando SQL (SELECT)
        $sql = "SELECT * FROM clientes WHERE email = '$email'";
        
        // Executa no banco
        $resultado = mysqli_query($conexao, $sql);

        // Verifica se achou alguém com esse e-mail
        if (mysqli_num_rows($resultado) > 0) {
            
            // Transforma o resultado em um array para pegar os dados
            $cliente = mysqli_fetch_assoc($resultado);
            
            // Compara a senha digitada com a criptografada no banco
            if (password_verify($senha, $cliente['senha'])) {
                // Senha correta! Salva na sessão
                $_SESSION['cliente_id'] = $cliente['id'];
                $_SESSION['cliente_nome'] = $cliente['nome'];
                
                // Redireciona para a loja (index.php)
                header("Location: ../painel_clientes.php");
                exit;
            } else {
                // Senha errada
                echo "Senha incorreta!";
            }
        } else {
            // E-mail não encontrado
            echo "E-mail não encontrado!";
        }
    }
}

// Fecha a conexão
mysqli_close($conexao);
?>