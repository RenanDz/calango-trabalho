<?php
session_start();
require_once __DIR__ . '/config/db.php';

$erro = '';
$ok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome    = trim($_POST['nome'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $cpf     = preg_replace('/\D/', '', $_POST['cpf'] ?? '');
    $celular = trim($_POST['celular'] ?? '');
    $senha   = $_POST['senha'] ?? '';

    if ($nome === '' || $email === '' || $cpf === '' || $senha === '') {
        $erro = 'Preencha todos os campos obrigatórios.';
    } else {
        try {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, cpf, celular, senha_hash) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$nome, $email, $cpf, $celular, $hash]);
            $ok = 'Cadastro realizado com sucesso! Você já pode fazer login.';
        } catch (PDOException $e) {
            if (str_contains($e->getMessage(), 'Duplicate')) {
                $erro = 'E-mail ou CPF já cadastrado.';
            } else {
                $erro = 'Erro ao cadastrar: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calango - Cadastro</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<div class="main-wrapper">
    <div class="auth-card">
        <div class="auth-logo">Calango</div>
        <p class="auth-subtitle" style="text-transform:uppercase; font-weight:600;">
            Cadastre-se e viaje <span>conosco!</span>
        </p>

        <?php if ($erro): ?>
            <p style="color:#b00020; font-size:13px; margin-bottom:8px;"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>

        <?php if ($ok): ?>
            <p style="color:#0c8a00; font-size:13px; margin-bottom:8px;"><?= htmlspecialchars($ok) ?></p>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" name="nome" placeholder="Digite seu nome completo" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Digite seu email" required>
            </div>

            <div class="form-group">
                <label for="cpf">CPF</label>
                <input type="text" id="cpf" name="cpf" placeholder="Digite seu CPF" required>
            </div>

            <div class="form-group">
                <label for="celular">Celular</label>
                <input type="text" id="celular" name="celular" placeholder="Digite seu celular">
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>
            </div>

            <p style="font-size:11px; color:#777; margin-top:-4px; margin-bottom:12px;">
                Ao fazer seu cadastro você concorda com a nossa política de privacidade.
            </p>

            <button type="submit" class="btn-primary">Cadastrar</button>
        </form>

        <button class="btn-ghost" onclick="window.location.href='index.php'">
            Já tenho conta
        </button>
    </div>
</div>
</body>
</html>
