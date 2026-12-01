<?php
session_start();
require_once 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login.php");
    exit;
}

$acao = $_POST['acao'] ?? '';

function redirecionar_painel($msg)
{
    header("Location: ../painel_funcionarios.php?msg=" . urlencode($msg));
    exit;
}

function exigir_admin()
{
    if (($_SESSION['funcionario_nivel'] ?? '') !== 'admin') {
        redirecionar_painel('sem_permissao');
    }
}

if ($acao === 'login') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $stmt = $conexao->prepare("SELECT id, nome, email, senha, cargo, nivel FROM funcionarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $funcionario = $stmt->get_result()->fetch_assoc();

    if (!$funcionario || !password_verify($senha, $funcionario['senha'])) {
        header("Location: ../login.php?aba=funcionario&erro=login");
        exit;
    }

    $_SESSION['funcionario_id'] = $funcionario['id'];
    $_SESSION['funcionario_nome'] = $funcionario['nome'];
    $_SESSION['funcionario_cargo'] = $funcionario['cargo'];
    $_SESSION['funcionario_nivel'] = $funcionario['nivel'] ?? 'funcionario';

    header("Location: ../painel_funcionarios.php");
    exit;
}

if ($acao === 'cadastro') {
    exigir_admin();

    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $cargo = $_POST['cargo'] ?? '';
    $nivel = $_POST['nivel'] ?? 'funcionario';

    $cargos_validos = ['gerente', 'florista', 'atendente'];
    $niveis_validos = ['admin', 'funcionario'];

    if ($nome === '' || $email === '' || $senha === '' || !in_array($cargo, $cargos_validos, true) || !in_array($nivel, $niveis_validos, true)) {
        redirecionar_painel('dados_invalidos');
    }

    $stmt_email = $conexao->prepare("SELECT id FROM funcionarios WHERE email = ?");
    $stmt_email->bind_param("s", $email);
    $stmt_email->execute();
    if ($stmt_email->get_result()->num_rows > 0) {
        redirecionar_painel('email_duplicado');
    }

    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $conexao->prepare("INSERT INTO funcionarios (nome, email, senha, cargo, nivel) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nome, $email, $senha_hash, $cargo, $nivel);

    if (!$stmt->execute()) {
        redirecionar_painel('dados_invalidos');
    }

    redirecionar_painel('cadastrado');
}

if ($acao === 'excluir') {
    exigir_admin();

    $id = (int) ($_POST['id'] ?? 0);
    if ($id <= 0) {
        redirecionar_painel('dados_invalidos');
    }

    if ($id === (int) $_SESSION['funcionario_id']) {
        redirecionar_painel('nao_excluir_voce');
    }

    $stmt = $conexao->prepare("SELECT id, nivel FROM funcionarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $alvo = $stmt->get_result()->fetch_assoc();

    if (!$alvo) {
        redirecionar_painel('dados_invalidos');
    }

    if ($alvo['nivel'] === 'admin') {
        $total_admins = (int) mysqli_fetch_assoc(mysqli_query($conexao, "SELECT COUNT(id) AS total FROM funcionarios WHERE nivel = 'admin'"))['total'];
        if ($total_admins <= 1) {
            redirecionar_painel('ultimo_admin');
        }
    }

    $stmt_del = $conexao->prepare("DELETE FROM funcionarios WHERE id = ?");
    $stmt_del->bind_param("i", $id);
    $stmt_del->execute();

    redirecionar_painel('excluido');
}

header("Location: ../login.php");
exit;
