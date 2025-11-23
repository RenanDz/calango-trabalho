<?php
session_start();

// se já estiver logado, manda pro dashboard
if (isset($_SESSION["admin_id"])) {
    header("Location: admin_dashboard.php");
    exit;
}

$erro = "";

// login simples hardcoded pro trabalho
$ADMIN_USER = "admin@calango.com";
$ADMIN_PASS = "123";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = trim($_POST["usuario"] ?? "");
    $pass = trim($_POST["senha"] ?? "");

    if ($user === $ADMIN_USER && $pass === $ADMIN_PASS) {
        $_SESSION["admin_id"] = 1;
        $_SESSION["admin_nome"] = "Ana Marjo";
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $erro = "Usuário ou senha inválidos.";
    }
}

// cache buster do css
$cssVersion = file_exists(__DIR__ . "/public/css/style.css")
    ? filemtime(__DIR__ . "/public/css/style.css")
    : time();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calango - Acesso Administrador</title>

    <!-- Fonte Karla -->
    <link href="https://fonts.googleapis.com/css2?family=Karla:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- CSS principal do site -->
    <link rel="stylesheet" href="public/css/style.css?v=<?= $cssVersion ?>">
</head>
<body class="admin-login-body">

<div class="admin-login-wrap">
    <div class="admin-login-card">
        <div class="admin-login-logo">Calango</div>
        <h1>Acesso Administrador</h1>
        <p>Entre para gerenciar viagens, rotas e frotas.</p>

        <?php if ($erro): ?>
            <div class="admin-login-erro"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="post" class="admin-login-form">
            <label>Usuário</label>
            <input type="email" name="usuario" required placeholder="admin@calango.com">

            <label>Senha</label>
            <input type="password" name="senha" required placeholder="••••••••">

            <button type="submit">Entrar</button>
        </form>

        <a class="admin-login-back" href="index.php">← voltar ao site</a>
    </div>
</div>

</body>
</html>
