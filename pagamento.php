<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

$origem   = $_GET['origem']   ?? "Rio de Janeiro, RJ";
$destino  = $_GET['destino']  ?? "Recife, PE";
$classe   = $_GET['classe']   ?? "Semi-Leito";
$preco    = $_GET['preco']    ?? "497,90";
$viagemId = $_GET['viagem_id'] ?? 1;

// Se quiser passar assentos depois via GET (?assentos=1,2,3)
$assentosSelecionados = $_GET['assentos'] ?? "";

// mock básico só pra ficar igual ao layout
$dadosViagem = [
    "chegada" => "RECIFE, PE",
    "saida"   => $origem,
    "hora_saida" => "00h20",
    "hora_chegada" => "10h40",
    "classe"  => $classe
];

// valores mock
$taxaServico = 1.00;

// garante float mesmo se vier "497,90"
$precoFloat = (float) str_replace([".", ","], ["", "."], $preco);
$totalPagar = $precoFloat + $taxaServico;

$activePage = "explore";
include __DIR__ . '/includes/header.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Calango - Pagamento</title>
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<section class="pagamento-page">

  <!-- breadcrumb / passos -->
  <div class="pagamento-steps">
    Seleção &gt; Escolha de assentos &gt; <strong>Pagamento</strong> &gt; Pagamento confirmado
  </div>

  <div class="pagamento-grid">

    <!-- COLUNA ESQUERDA -->
    <div class="pagamento-col-left">

      <div class="card">
        <h3>Dados de quem está comprando</h3>

        <label>Insira seu e-mail</label>
        <input type="email" placeholder="" />

        <label>Celular</label>
        <input type="text" placeholder="" />

        <label>CPF</label>
        <input type="text" placeholder="" />
      </div>

      <div class="card card-mini">
        <h3>Adicionar passageiros</h3>
        <p><strong>Informe um ou mais passageiros</strong></p>
      </div>

      <div class="card">
        <h3>Formas de pagamento</h3>

        <div class="pay-option">
          <div class="pay-left">
            <span class="pay-icon">◆</span>
            <div>
              <div class="pay-title">Pagar com Pix</div>
              <div class="pay-sub">Aprovação instantânea</div>
            </div>
          </div>
          <span class="pay-arrow">›</span>
        </div>

        <div class="pay-option">
          <div class="pay-left">
            <span class="pay-icon">▦</span>
            <div class="pay-title">Pagar com cartão de crédito</div>
          </div>
          <span class="pay-arrow">›</span>
        </div>

        <div class="pay-option">
          <div class="pay-left">
            <span class="pay-icon">▥</span>
            <div class="pay-title">Pagar com boleto</div>
          </div>
          <span class="pay-arrow">›</span>
        </div>

      </div>

    </div>

    <!-- COLUNA DIREITA -->
    <div class="pagamento-col-right">

      <div class="card">
        <h3>Dados da viagem</h3>

        <div class="trip-top">
          <div>
            <small>Chegada em</small>
            <div class="trip-dest"><?= htmlspecialchars($dadosViagem["chegada"]) ?></div>
            <small>Saindo de <?= htmlspecialchars($dadosViagem["saida"]) ?></small>
          </div>

          <div class="trip-hours">
            <div><?= $dadosViagem["hora_saida"] ?></div>
            <div class="trip-line"></div>
            <div><?= $dadosViagem["hora_chegada"] ?></div>
          </div>
        </div>

        <div class="trip-bottom">
          <span class="trip-class">🚌 <?= htmlspecialchars($dadosViagem["classe"]) ?></span>
          <a href="#" class="trip-link">Ver itinerário</a>
        </div>
      </div>

      <div class="card">
        <h3>Extrato</h3>

        <div class="extrato-row">
          <span>Extrato da ida</span>
          <span>-</span>
        </div>
        <div class="extrato-row">
          <span>Taxa de serviço <small class="info">ⓘ</small></span>
          <span>R$ <?= number_format($taxaServico,2,",",".") ?></span>
        </div>

        <div class="extrato-total">
          <span>Total a pagar</span>
          <span>R$ <?= number_format($totalPagar,2,",",".") ?></span>
        </div>
      </div>

      <label class="terms">
        <input type="checkbox" />
        Eu li e aceito os <a href="#">Termos de Uso</a>
      </label>

      <button class="btn-confirmar">Confirmar e pagar</button>

      <div class="card info-card">
        <ul>
          <li>Embarque apenas com documento</li>
          <li>Segurança em dobro: seguro de viagem obrigatório oferecido pela empresa carreia e cobertura de Acidentes Pessoais de Passageiros (AP) oferecida pela Busser</li>
          <li>Reembolso de 100% do valor em viagens canceladas em até 1 hora antes do embarque</li>
          <li>Cupom de remarcação de 80% do valor pago em caso de não comparecimento</li>
        </ul>
        <a href="#" class="info-link">Políticas de alterações e cancelamentos</a><br>
        <a href="#" class="info-link">Ver políticas de bagagem</a>
      </div>

    </div>

  </div>
</section>

</body>
</html>
