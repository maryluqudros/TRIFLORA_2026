<?php
// 1. Inicia a sessão
session_start();

// 2. Puxa a conexão
require_once 'conexao.php';

// 3. Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $acao = $_POST['acao']; 

    // ==========================================
    // LÓGICA DE CADASTRO DE FUNCIONÁRIO
    // ==========================================
    if ($acao == 'cadastro') {
        
        // Pega os dados do formulário
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        $cargo = $_POST['cargo'];
        $codigo_acesso = $_POST['codigo_acesso']; // O código da loja

        // REGRA DE SEGURANÇA: Verifica se o código de acesso está correto
        // Definimos que o código secreto da Triflora é "TRIFLORA2026"
        if ($codigo_acesso !== "TRIFLORA2026") {
            die("Erro: Código de acesso da loja incorreto! Volte e tente novamente.");
        }

        // Criptografa a senha
        $senha_criptografada = password_hash($senha, PASSWORD_DEFAULT);

        // Monta o SQL de INSERT (Atenção ao campo 'cargo')
        $sql = "INSERT INTO funcionarios (nome, email, senha, cargo) 
                VALUES ('$nome', '$email', '$senha_criptografada', '$cargo')";

        // Executa no banco
        $resultado = mysqli_query($conexao, $sql);

        if ($resultado) {
            // Deu certo! Volta para o login com mensagem de sucesso
            header("Location: ../login.php?sucesso=funcionario_cadastrado");
            exit;
        } else {
            // Deu erro (provavelmente e-mail já existe)
            echo "Erro ao cadastrar funcionário: " . mysqli_error($conexao);
        }
    }

    // ==========================================
    // LÓGICA DE LOGIN DE FUNCIONÁRIO
    // ==========================================
    elseif ($acao == 'login') {
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        // Monta o SQL de SELECT na tabela de funcionários
        $sql = "SELECT * FROM funcionarios WHERE email = '$email'";
        
        // Executa
        $resultado = mysqli_query($conexao, $sql);

        // Verifica se achou o funcionário
        if (mysqli_num_rows($resultado) > 0) {
            
            $funcionario = mysqli_fetch_assoc($resultado);
            
            // Compara a senha
            if (password_verify($senha, $funcionario['senha'])) {
                
                // Senha correta! Salva na sessão com nomes diferentes para não misturar com o cliente
                $_SESSION['funcionario_id'] = $funcionario['id'];
                $_SESSION['funcionario_nome'] = $funcionario['nome'];
                $_SESSION['funcionario_cargo'] = $funcionario['cargo'];
                
                // Redireciona para a loja (ou futuramente para um painel admin)
                header("Location: ../painel_funcionarios.php");
                exit;
            } else {
                echo "Senha incorreta!";
            }
        } else {
            echo "E-mail não encontrado!";
        }
    }
}

        

// Fecha a conexão
mysqli_close($conexao);
?>