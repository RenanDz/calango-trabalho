<?php
session_start();
require_once __DIR__ . '/config/db.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($email === '' || $senha === '') {
        $erro = 'Informe e-mail e senha.';
    } else {
        $stmt = $pdo->prepare('SELECT id, nome, email, senha_hash FROM usuarios WHERE email = ?');
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario['senha_hash'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_email'] = $usuario['email'];
            header('Location: home.php');
            exit;
        } else {
            $erro = 'E-mail ou senha inválidos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calango - Login</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<div class="main-wrapper">
    <div class="auth-card">
        <div class="auth-logo">Calango</div>
        <p class="auth-subtitle">Acesse sua conta <span>Calango</span>!</p>

        <!-- Botões sociais (só visuais por enquanto) -->
        <button class="social-btn">
            <!-- você pode pôr um ícone aqui se quiser -->
            Entrar com o Google
        </button>
        <button class="social-btn">
            Entrar com o Facebook
        </button>

        <div class="divider">
            <div class="divider-line"></div>
            <span>ou</span>
            <div class="divider-line"></div>
        </div>

        <?php if ($erro): ?>
            <p style="color:#b00020; font-size:13px; margin-bottom:8px;"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label for="email">Insira seu e-mail</label>
                <input type="email" id="email" name="email" placeholder="seuemail@exemplo.com">
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="Digite sua senha">
            </div>

            <div class="form-inline">
                <span></span>
                <a href="#">Esqueci minha senha</a> <!-- só visual -->
            </div>

            <button type="submit" class="btn-primary">ENTRAR</button>
        </form>

        <button class="btn-ghost" onclick="window.location.href='cadastro.php'">
            CRIAR CONTA
        </button>

        <div class="divider" style="margin-top:16px;">
            <div class="divider-line"></div>
        </div>

        <div class="auth-footer-link" onclick="window.location.href='admin_login.php'">
            ACESSO ADM
        </div>
    </div>
</div>
</body>
</html>
