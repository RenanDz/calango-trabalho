<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

$activePage = "atendimento";
include __DIR__ . '/includes/header.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calango - Atendimento</title>
    <link rel="stylesheet" href="public/css/style.css">

    <!-- Fonte Karla -->
    <link href="https://fonts.googleapis.com/css2?family=Karla:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<section class="atendimento-hero">
  <div class="container">
    <h1>CENTRAL DE ATENDIMENTO</h1>
    <p>Tire todas suas dúvidas com nossos contatos disponibilizados!</p>
  </div>
</section>

<section class="atendimento-panel">
  <div class="atendimento-top">

    <!-- COLUNA ESQUERDA -->
    <div class="left-col">
      <p class="atendimento-intro">
        Nessa página você encontrará as respostas de suas dúvidas e dos principais assuntos.
      </p>

      <ul class="atendimento-list">
        <li>Central de Atendimento – 0800 042 4223</li>
        <li>Central de Atendimento para deficientes auditivos e de fala – 0800 000 0696</li>
      </ul>

      <div class="support-card">
        <img src="public/img/conversa 1.png" alt="Suporte online">
        <div>
          <h3>Suporte online</h3>
          <p>Das 07h às 22h de segunda a sexta.</p>
          <p>Sábado, domingo e feriados das 09h às 18h.</p>
        </div>
      </div>
    </div>

    <!-- COLUNA DIREITA -->
    <div class="right-col">
      <div class="whatsapp-card">
        <img src="public/img/whatsapp.png" alt="WhatsApp">
        <div>
          <p>
            Caso queira o atendimento em mensagem, entre em contato pelo número a seguir:
          </p>
          <div class="num">+55 21 9994-3214</div>
        </div>
      </div>
    </div>

  </div>

  <!-- GRADE DE ASSUNTOS -->
  <div class="atendimento-grid">

    <!-- ESQUERDA -->
    <div class="topics-col">
      <div class="topic">
        <img src="public/img/lapis 1.png" alt="">
        <span>GERENCIE SUAS AÇÕES</span>
      </div>

      <div class="topic">
        <img src="public/img/criancas 1.png" alt="">
        <span>RESERVAS PARA CRIANÇAS</span>
      </div>

      <div class="topic">
        <img src="public/img/deficiente 1.png" alt="">
        <span>PASSAGEIROS COM DEFICIÊNCIA</span>
      </div>
    </div>

    <!-- DIREITA -->
    <div class="topics-col">
      <div class="topic">
        <img src="public/img/seguranca 1.png" alt="">
        <span>SEGURANÇA E CONFORTO</span>
      </div>

      <div class="topic">
        <img src="public/img/pngwing 4.png" alt="">
        <span>PROBLEMAS DE PAGAMENTO</span>
      </div>

      <div class="topic">
        <img src="public/img/pngwing 5.png" alt="">
        <span>POLÍTICAS DE BAGAGEM</span>
      </div>

      <div class="topic">
        <img src="public/img/feedback-do-cliente 1.png" alt="">
        <span>FEEDBACK</span>
      </div>
    </div>

  </div>
</section>

</body>
</html>
