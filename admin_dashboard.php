<?php
session_start();
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

$nome = $_SESSION["admin_nome"] ?? "Administrador";

// cache buster do css
$cssVersion = file_exists(__DIR__ . "/public/css/style.css")
    ? filemtime(__DIR__ . "/public/css/style.css")
    : time();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calango - Admin Dashboard</title>

    <!-- Fonte Karla -->
    <link href="https://fonts.googleapis.com/css2?family=Karla:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- CSS principal -->
    <link rel="stylesheet" href="public/css/style.css?v=<?= $cssVersion ?>">
</head>
<body class="admin-body">

<header class="admin-topbar">
    <a class="admin-logo" href="admin_dashboard.php">
  <img src="public/img/calango.png" alt="Calango">
</a>

    <div class="admin-topbar-right">
        <span class="admin-bell">🔔</span>
        <span class="admin-welcome">Bem vindo, <?= htmlspecialchars($nome) ?></span>
        <a class="admin-logout-btn" href="admin.logout.php">Sair</a>
    </div>
</header>

<div class="admin-layout">

    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-title">
            <span class="hamb">≡</span> MENU
        </div>

        <div class="sidebar-block">
            <h4>Gerenciar Viagens</h4>
            <a href="#">Editar</a>
            <a href="#">Adicionar</a>
            <a href="#">Excluir</a>
        </div>

        <div class="sidebar-block">
            <h4>Gerenciar Rotas</h4>
            <a href="#">Editar</a>
            <a href="#">Adicionar</a>
            <a href="#">Excluir</a>
        </div>

        <div class="sidebar-block">
            <h4>Gerenciar Frotas</h4>
            <a href="#">Editar</a>
            <a href="#">Adicionar</a>
            <a href="#">Excluir</a>
            <a href="#">Monitorar manutenção</a>
        </div>

        <div class="sidebar-block">
            <h4>Gerenciar Usuários</h4>
            <a href="#">Visualizar e Editar</a>
            <a href="#">Gerenciar privilégios</a>
        </div>

        <div class="sidebar-block">
            <h4>Relatórios e Estatística</h4>
            <a href="#">Gerar relatórios</a>
            <a href="#">Estatísticas de ocupação</a>
        </div>
    </aside>

    <!-- Conteúdo -->
    <main class="admin-main">

        <section class="admin-calendar">
            <h2>CALENDÁRIO DE VIAGENS</h2>

            <div class="calendar-card">
                <div class="calendar-header">
                    <button>&lt;</button>
                    <span>JULHO DE 2023</span>
                    <button>&gt;</button>
                </div>

                <div class="calendar-grid">
                    <?php
                    // calendário fake só pro layout
                    for ($i=1; $i<=31; $i++):
                        $active = ($i == 11) ? "active" : "";
                    ?>
                        <div class="day <?= $active ?>"><?= $i ?></div>
                    <?php endfor; ?>
                </div>
            </div>
        </section>

        <section class="admin-next">
            <h2>PRÓXIMAS PARTIDAS</h2>

            <div class="next-list">
                <div class="next-item">
                    <span class="time">09h45</span>
                    <span class="route"><b>Rio de Janeiro</b> para Fortaleza</span>
                </div>
                <div class="next-item">
                    <span class="time">09h50</span>
                    <span class="route"><b>Londrina</b> para Florianópolis</span>
                </div>
                <div class="next-item">
                    <span class="time">09h50</span>
                    <span class="route"><b>Belo Horizonte</b> para Curitiba</span>
                </div>
            </div>
        </section>

    </main>
</div>

</body>
</html>
