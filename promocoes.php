<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

// promoções hardcoded pro trabalho
$promos = [
    [
        "destino" => "Recife, PE",
        "origem" => "Rio de Janeiro, RJ",
        "desconto" => 48,
        "preco" => 497.90,
        "classe" => "Promoção",     // aparece lá no topo do assentos.php
        "viagem_id" => 1,          // id mock
        "texto1" => "Compras até 11 de setembro",
        "texto2" => "Viagens a partir de 13 de setembro",
        "texto3" => "Classes convencional, semileito, leito e premium",
        "img" => "public/img/destino-recife.png"
    ],
    [
        "destino" => "Florianópolis, SC",
        "origem" => "Brasília, BSB",
        "desconto" => 50,
        "preco" => 328.41,
        "classe" => "Promoção",
        "viagem_id" => 2,
        "texto1" => "Compras até 11 de setembro",
        "texto2" => "Viagens a partir de 13 de setembro",
        "texto3" => "Classes convencional, semileito, leito e premium",
        "img" => "public/img/destino-floripa.png"
    ],
    [
        "destino" => "Ribeirão Preto, SP",
        "origem" => "Londrina, PR",
        "desconto" => 75,
        "preco" => 180.00,
        "classe" => "Promoção",
        "viagem_id" => 3,
        "texto1" => "Compras até 29 de agosto",
        "texto2" => "Viagens a partir de 30 de agosto",
        "texto3" => "Classe convencional e semileito",
        "img" => "public/img/destino-ribeirao.png"
    ],
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calango - Promoções</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<?php
$activePage = "promocoes";
include __DIR__ . '/includes/header.php';
?>

<!-- HERO ROXO -->
<section class="promo-hero">
    <h1>TOP OFERTAS LIMITADAS DO <span>CALANGO</span></h1>
    <p>Explore novos horizontes sobre rodas. Descubra ofertas imperdíveis em nosso site!</p>
</section>

<!-- CONTEÚDO BRANCO -->
<section class="promo-section">
    <div class="promo-grid">
        <?php foreach($promos as $p): ?>

            <?php
              // parâmetros pro link do assento
              $origemParam   = urlencode($p["origem"]);
              $destinoParam  = urlencode($p["destino"]);
              $classeParam   = urlencode($p["classe"]);
              $precoParam    = urlencode(number_format($p["preco"], 2, ",", ".")); // fica bonito no topo
              $viagemIdParam = (int)$p["viagem_id"];

              $linkAssentos = "assentos.php?origem={$origemParam}&destino={$destinoParam}&classe={$classeParam}&preco={$precoParam}&viagem_id={$viagemIdParam}";
            ?>

            <a class="promo-link" href="<?= $linkAssentos ?>">
              <article class="promo-card">
                  <div class="promo-img-wrap">
                      <img src="<?= $p["img"] ?>" alt="<?= htmlspecialchars($p["destino"]) ?>">
                      <span class="promo-badge"><?= (int)$p["desconto"] ?>% OFF</span>
                  </div>

                  <div class="promo-body">
                      <small class="promo-label">Desembarque em</small>
                      <h3 class="promo-destino"><?= htmlspecialchars($p["destino"]) ?></h3>

                      <span class="promo-origem">saindo de <?= htmlspecialchars($p["origem"]) ?></span>

                      <div class="promo-texts">
                          <p><?= $p["texto1"] ?></p>
                          <p><?= $p["texto2"] ?></p>
                          <p><?= $p["texto3"] ?></p>
                      </div>

                      <div class="promo-divider"></div>

                      <div class="promo-footer">
                          <div class="promo-preco">
                              <small>A partir de</small>
                              <strong>R$<?= number_format($p["preco"], 2, ",", ".") ?></strong>
                              <span>Taxas e impostos estão inclusos</span>
                          </div>
                      </div>
                  </div>
              </article>
            </a>

        <?php endforeach; ?>
    </div>
</section>

</body>
</html>
