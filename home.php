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
    <title>Calango - Home</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<!-- WRAPPER ROXO -->
<div class="hero-wrapper">

    <!-- BLOCO BRANCO ENCAIXADO -->
    <section class="hero">

        <!-- Imagem do cara -->
        <div class="hero-left">
            <img src="public/img/home-person.png" alt="Homem Apontando" class="hero-person">
        </div>

        <!-- Formulário -->
       <div class="hero-right">
    <h1>COMPRE SUA PASSAGEM DE ÔNIBUS!</h1>

    <form class="search-box-modern" method="get" action="viagens.php">

     <div class="row options-row">
            <label class="radio">
                <input type="radio" name="tipo" value="ida" checked>
                Somente ida
            </label>

            <label class="radio">
                <input type="radio" name="tipo" value="ida_volta">
                Ida e volta
            </label>
        </div>

        <div class="row">
            <div class="input-group">
                <label>Origem</label>
                <div class="input-icon">
                    <input type="text" name="origem" placeholder="Fortaleza, CE">
                    <span>🔍</span>
                </div>
            </div>

            <div class="input-group">
                <label>Destino</label>
                <div class="input-icon">
                    <input type="text" name="destino" placeholder="Rio de Janeiro, RJ">
                    <span>🚌</span>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="input-group">
                <label>Data de ida</label>
                <div class="input-icon">
                    <input type="date" name="data_ida">
                    <span>📅</span>
                </div>
            </div>

            <div class="input-group">
                <label>Data de volta</label>
                <div class="input-icon">
                    <input type="date" name="data_volta">
                    <span>📅</span>
                </div>
            </div>
        </div>

        <button type="submit" class="btn-modern">Buscar passagens</button>

    </form>
</div>


    </section>
</div>

<!-- DESTINOS POPULARES -->
<section class="popular">
    <h2>DESTINOS MAIS POPULARES!</h2>

    <div class="popular-grid">

        <div class="destination-card">
            <img src="public/img/destino-fortaleza.png" class="destination-img">
            <h3>#1 FORTALEZA</h3>
        </div>

        <div class="destination-card">
            <img src="public/img/destino-rio.png" class="destination-img">
            <h3>#2 RIO DE JANEIRO</h3>
        </div>

        <div class="destination-card">
            <img src="public/img/destino-salvador.png" class="destination-img">
            <h3>#3 SALVADOR</h3>
        </div>

    </div>
</section>

</body>
</html>
