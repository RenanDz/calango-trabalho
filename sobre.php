<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calango - Sobre</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="sobre">
    <section class="sobre-texto">
        <h1>SAIBA MAIS SOBRE A<br>COMPANHIA CALANGO!</h1>

        <p><strong>A CALANGO</strong> é uma renomada empresa de transporte que opera em território nacional (centro-oeste, nordeste, sudeste e sul), oferecendo serviços de alta qualidade para passageiros que desejam viajar entre diferentes estados do país.</p>

        <p>O que torna a empresa única é o fato de ter uma equipe dedicada exclusivamente de <strong>empregadas femininas</strong>, refletindo nosso compromisso em promover a igualdade de gênero e proporcionar oportunidades para mulheres dentro do mercado de trabalho.</p>

        <p>Além disso, a companhia também visa a inclusão de <strong>PCD’s</strong>, oferecendo suporte exclusivo para clientes com deficiência e garantindo acessibilidade em todos os nossos serviços.</p>

        <p class="sobre-subtitle">Atendentes da nossa central especial:</p>
        <ul class="sobre-lista">
            <li>Elaine Martinez Bassi</li>
            <li>Alcina Carvalho</li>
            <li>Maria Aparecida Gomes</li>
        </ul>
    </section>

    <!-- imagem colada no canto -->
    <aside class="sobre-hero">
        <img src="public/img/fundadora.png" alt="Fundadora da Calango" class="fundadora-img">

        <!-- se quiser manter o nome em cima, deixa. se não quiser, apaga esse bloco -->
        <div class="fundadora-info">
            <h2>Lindynalva Ferreira, 25</h2>
            <p>Fundadora da Calango Transportes</p>
        </div>
    </aside>
</main>

</body>
</html>
