<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

$destinos = [
    [
        "origem" => "Rio de Janeiro, RJ",
        "destino" => "Belo Horizonte, MG",
        "duracao" => "7h15 de viagem",
        "preco" => 86.90,
        "preco_antigo" => null,
        "img" => "public/img/destino-bh.png"
    ],
    [
        "origem" => "Guarulhos, SP",
        "destino" => "Vitória, ES",
        "duracao" => "12h de viagem",
        "preco" => 119.90,
        "preco_antigo" => null,
        "img" => "public/img/destino-vitoria.png"
    ],
    [
        "origem" => "Rio de Janeiro, RJ",
        "destino" => "Recife, PE",
        "duracao" => "48h de viagem",
        "preco" => 497.90,
        "preco_antigo" => 549.90,
        "img" => "public/img/destino-recife.png"
    ],
    [
        "origem" => "São Paulo, SP",
        "destino" => "Salvador, BA",
        "duracao" => "48h de viagem",
        "preco" => 450.00,
        "preco_antigo" => 597.90,
        "img" => "public/img/destino-salvador.png"
    ],
    [
        "origem" => "Rio de Janeiro, RJ",
        "destino" => "Ouro Preto, MG",
        "duracao" => "8h20 de viagem",
        "preco" => 232.99,
        "preco_antigo" => null,
        "img" => "public/img/destino-ouropreto.png"
    ],
    [
        "origem" => "São Paulo, SP",
        "destino" => "Brasília, DF",
        "duracao" => "18h de viagem",
        "preco" => 255.00,
        "preco_antigo" => null,
        "img" => "public/img/destino-brasilia.png"
    ],
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calango - Explore</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<?php
$activePage = "explore";
include __DIR__ . '/includes/header.php';
?>

<section class="explore-hero">
    <h1>DESTINOS DISPONÍVEIS</h1>
    <p>Navegue para onde desejar!</p>
</section>

<section class="explore-section">
    <div class="explore-grid">
        <?php foreach ($destinos as $d): 
    $link = "viagens.php?origem=" . urlencode($d["origem"]) .
            "&destino=" . urlencode($d["destino"]);
?>
    <a class="trip-card-link" href="<?= $link ?>">
        <article class="trip-card">
            <div class="trip-card-header">
                <div class="trip-route">
                    <h3><?= $d["origem"] ?></h3>
                    <div class="trip-arrow">↓</div>
                    <h3><?= $d["destino"] ?></h3>
                </div>

                <div class="trip-meta">
                    <span class="trip-bus">🚌</span>
                    <span><?= $d["duracao"] ?></span>
                </div>

                <div class="trip-price">
                    <small>A partir de</small>
                    <div class="price-line">
                        <?php if (isset($d["preco_antigo"]) && $d["preco_antigo"] !== null): ?>
                            <span class="old-price">
                                R$ <?= number_format((float)$d["preco_antigo"], 2, ",", ".") ?>
                            </span>
                        <?php endif; ?>

                        <span class="new-price">
                            R$ <?= number_format((float)$d["preco"], 2, ",", ".") ?>
                        </span>
                    </div>
                </div>
            </div>

            <img class="trip-img" src="<?= $d["img"] ?>" alt="<?= $d["destino"] ?>">
        </article>
    </a>
<?php endforeach; ?>

    </div>
</section>

</body>
</html>
