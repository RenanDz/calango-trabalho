<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

// pega origem/destino do Explore
$origem  = isset($_GET['origem'])  ? $_GET['origem']  : "Rio de Janeiro, RJ";
$destino = isset($_GET['destino']) ? $_GET['destino'] : "Recife, PE";

// mock de horários RJ -> Recife (hardcoded pro trabalho)
$viagens = [
    ["id"=>1, "saida"=>"06:00", "chegada"=>"07:30", "duracao"=>"25:30hrs", "classe"=>"Cama",        "preco"=>497.90],
    ["id"=>2, "saida"=>"08:15", "chegada"=>"10:10", "duracao"=>"25:55hrs", "classe"=>"Semi-Leito",  "preco"=>459.90],
    ["id"=>3, "saida"=>"12:40", "chegada"=>"15:20", "duracao"=>"26:10hrs", "classe"=>"Leito-Cama",  "preco"=>529.50],
    ["id"=>4, "saida"=>"18:00", "chegada"=>"20:40", "duracao"=>"25:50hrs", "classe"=>"Executivo",   "preco"=>399.00],
];

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calango - Horários</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<?php
$activePage = "explore";
include __DIR__ . '/includes/header.php';
?>

<section class="routes-hero">
    <div class="routes-breadcrumb">
        Passagens de ônibus &gt; Rotas &gt; Saindo de <?= htmlspecialchars($origem) ?> para <?= htmlspecialchars($destino) ?>
    </div>
</section>

<!-- Card flutuante de resumo da busca -->
<form class="routes-search-card" method="get" action="viagens.php">
    <div class="field">
        <label>De</label>
        <input type="text" name="origem" value="<?= htmlspecialchars($origem) ?>">
    </div>

    <div class="swap-icon">⇄</div>

    <div class="field">
        <label>Para</label>
        <input type="text" name="destino" value="<?= htmlspecialchars($destino) ?>">
    </div>

    <div class="field">
        <label>Data de ida</label>
        <input type="date" name="data_ida" value="<?= $_GET['data_ida'] ?? '' ?>">
    </div>

    <div class="field">
        <label>Data de volta</label>
        <input type="date" name="data_volta" value="<?= $_GET['data_volta'] ?? '' ?>">
    </div>
</form>

<section class="routes-results">
    <?php foreach($viagens as $v): ?>

        <?php
            // monta link para assentos.php com os dados da viagem
            $linkAssentos = "assentos.php"
                . "?id=" . urlencode($v["id"])
                . "&origem=" . urlencode($origem)
                . "&destino=" . urlencode($destino)
                . "&saida=" . urlencode($v["saida"])
                . "&chegada=" . urlencode($v["chegada"])
                . "&duracao=" . urlencode($v["duracao"])
                . "&classe=" . urlencode($v["classe"])
                . "&preco=" . urlencode($v["preco"]);
        ?>

        <article class="route-card">
            <div class="route-logo">Calango</div>

            <div class="route-info">
                <div class="route-times">
                    <span><?= $v["saida"] ?></span>
                    <span><?= $v["chegada"] ?></span>
                </div>

                <div class="route-cities">
                    <span><?= htmlspecialchars($origem) ?></span>
                    <span><?= htmlspecialchars($destino) ?></span>
                </div>
            </div>

            <div class="route-duration"><?= $v["duracao"] ?></div>
            <div class="route-class"><?= $v["classe"] ?></div>
            <div class="route-price">R$ <?= number_format($v["preco"],2,",",".") ?></div>

            <!-- AGORA LEVA PARA A TELA DE ASSENTOS -->
           <a class="route-btn"
   href="assentos.php?<?= http_build_query([
        "viagem"  => $v["id"],
        "origem"  => $origem,
        "destino" => $destino,
        "classe"  => $v["classe"],
        "preco"   => $v["preco"]
   ]) ?>">
   selecionar
</a>
        </article>

    <?php endforeach; ?>
</section>

</body>
</html>
