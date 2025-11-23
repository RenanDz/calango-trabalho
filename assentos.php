<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

$origem   = $_GET['origem']  ?? "Rio de Janeiro, RJ";
$destino  = $_GET['destino'] ?? "Recife, PE";
$classe   = $_GET['classe']  ?? "Cama";
$preco    = $_GET['preco']   ?? "497,90";
$viagemId = $_GET['viagem_id'] ?? 1;

// Layout 2 + corredor + 2 (horizontal)
// null = corredor (não renderiza assento)
$layout = [
    [1,  2,  null, 3,  4],
    [5,  6,  null, 7,  8],
    [9,  10, null, 11, 12],
    [13, 14, null, 15, 16],
    [17, 18, null, 19, 20],
    [21, 22, null, 23, 24],
    [25, 26, null, 27, 28],
];

// só pra simular indisponível no trabalho
$indisponiveis = [3,4,8,12,18,19,24];

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Calango - Assentos</title>
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<?php
$activePage = "explore";
include __DIR__ . '/includes/header.php';
?>

<section class="assentos-page">

  <!-- Card topo -->
  <div class="assentos-topcard">
    <div class="top-left">
      <div class="logo-text">Calango</div>
      <div class="route-line">
        <strong><?= htmlspecialchars($origem) ?></strong> → <strong><?= htmlspecialchars($destino) ?></strong>
      </div>
      <div class="route-sub">
        <?= htmlspecialchars($classe) ?> • R$ <?= htmlspecialchars($preco) ?>
      </div>
    </div>

    <div class="top-right">
      <div class="legend">
        <span class="lg-item"><i class="lg-box disponivel"></i> Disponível</span>
        <span class="lg-item"><i class="lg-box indisponivel"></i> Indisponível</span>
        <span class="lg-item"><i class="lg-box selecionado"></i> Selecionado</span>
      </div>

      <a class="btn-cancelar" href="explore.php">cancelar</a>
    </div>
  </div>

  <!-- Ônibus + overlay -->
  <div class="bus-area">
    <img class="bus-img" src="public/img/onibus-topo.png" alt="Ônibus">

    <div class="seats-overlay" data-viagem="<?= (int)$viagemId ?>">
      <?php foreach ($layout as $row): ?>
        <?php foreach ($row as $seatNum): ?>
          <?php if ($seatNum === null): ?>
            <div class="seat aisle"></div>
          <?php else:
            $isOff = in_array($seatNum, $indisponiveis);
          ?>
            <button
              type="button"
              class="seat <?= $isOff ? 'indisponivel' : 'disponivel' ?>"
              <?= $isOff ? 'disabled' : '' ?>
              data-seat="<?= $seatNum ?>"
            >
              <?= $seatNum ?>
            </button>
          <?php endif; ?>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </div>
  </div>

  <form id="formContinuar" action="pagamento.php" method="get">
  <input type="hidden" name="origem" value="<?= htmlspecialchars($origem) ?>">
  <input type="hidden" name="destino" value="<?= htmlspecialchars($destino) ?>">
  <input type="hidden" name="classe" value="<?= htmlspecialchars($classe) ?>">
  <input type="hidden" name="preco" value="<?= htmlspecialchars($preco) ?>">
  <input type="hidden" name="viagem_id" value="<?= (int)$viagemId ?>">
  <input type="hidden" name="assentos" id="assentosInput" value="">
  
  <button id="btnContinuar" class="btn-continuar" type="submit">
    Continuar a reserva
  </button>
</form>
</section>

<script>
  // seleção simples (pro trabalho)
  document.querySelectorAll('.seat.disponivel').forEach(btn => {
    btn.addEventListener('click', () => {
      btn.classList.toggle('selecionado');
    });
  });

  // envia assentos escolhidos para pagamento.php
  document.getElementById('formContinuar').addEventListener('submit', function (e) {
    const selecionados = [...document.querySelectorAll('.seat.selecionado')]
      .map(b => b.dataset.seat);

    if (selecionados.length === 0) {
      e.preventDefault();
      alert("Selecione pelo menos 1 assento.");
      return;
    }

    document.getElementById('assentosInput').value = selecionados.join(',');
  });
</script>

</body>
</html>
