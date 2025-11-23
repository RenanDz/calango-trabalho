<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nomeUsuario = $_SESSION['usuario_nome'] ?? null;
$emailUsuario = $_SESSION['usuario_email'] ?? null;
?>
<header class="site-header">
    <div class="logo">
    <a href="home.php">
        <img src="public/img/calango.png" alt="Calango" class="logo-img">
    </a>
</div>

    <nav class="site-nav">
        <a href="sobre.php" class="<?= basename($_SERVER['PHP_SELF']) == 'sobre.php' ? 'active' : '' ?>">Sobre</a>
        <a href="explore.php" class="<?= basename($_SERVER['PHP_SELF']) === 'explore.php' ? 'active' : '' ?>">Explore</a>
        <a href="promocoes.php" class="<?= basename($_SERVER['PHP_SELF']) === 'promocoes.php' ? 'active' : '' ?>">Promoções</a>
        <a href="atendimento.php" class="<?= basename($_SERVER['PHP_SELF']) === 'atendimento.php' ? 'active' : '' ?>">Atendimento</a>

        <?php if ($nomeUsuario): ?>
            <div class="user-badge">
                <div style="width:28px;height:28px;border-radius:50%;background:#000;display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px;cursor:pointer;"
                     onclick="document.getElementById('user-menu').classList.toggle('open')">
                    <?php echo strtoupper(substr($nomeUsuario, 0, 1)); ?>
                </div>
                <span>Olá, <?= htmlspecialchars($nomeUsuario) ?></span>
            </div>
        <?php else: ?>
            <a href="index.php">Entrar</a>
        <?php endif; ?>
    </nav>

    <?php if ($nomeUsuario): ?>
        <div id="user-menu" style="
            position:absolute; top:64px; right:32px; background:#fff; color:#000;
            padding:12px 16px; border-radius:8px; box-shadow:0 12px 30px rgba(0,0,0,.18);
            font-size:13px; display:none;">
            <p style="margin-bottom:4px;"><strong>E-mail:</strong><br><?= htmlspecialchars($emailUsuario) ?></p>
            <a href="logout.php" style="display:flex;align-items:center;gap:8px;margin-top:4px;color:#1b1464;font-weight:600;">
                &raquo;&raquo; SAIR
            </a>
        </div>

        <script>
            document.addEventListener('click', function (e) {
                const menu = document.getElementById('user-menu');
                if (!menu) return;
                const avatar = document.querySelector('.user-badge div');
                if (avatar && avatar.contains(e.target)) {
                    menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
                } else if (!menu.contains(e.target)) {
                    menu.style.display = 'none';
                }
            });
        </script>
    <?php endif; ?>
</header>
