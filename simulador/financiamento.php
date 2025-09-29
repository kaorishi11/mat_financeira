<?php
session_start();
$resultado = null;
$grafico = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valor = $_POST['valor'];
    $entrada = $_POST['entrada'];
    $taxa = $_POST['taxa'] / 100;
    $parcelas = $_POST['parcelas'];

    $valor_financiado = $valor - $entrada;

    $prestacao = $valor_financiado * ($taxa * pow(1 + $taxa, $parcelas)) / (pow(1 + $taxa, $parcelas) - 1);

    $total_financiamento = $prestacao * $parcelas;
    $total_juros = $total_financiamento - $valor_financiado;
    $valor_total_veiculo = $entrada + $total_financiamento;

    $resultado = [
        "prestacao" => $prestacao,
        "valor_financiado" => $valor_financiado,
        "total_financiamento" => $total_financiamento,
        "total_juros" => $total_juros,
        "valor_total_veiculo" => $valor_total_veiculo
    ];

    for ($i = 1; $i <= $parcelas; $i++) {
        $grafico[] = round($prestacao * $i, 2);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Financiamento de Veículo</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: Arial, sans-serif;
      margin: 60px;
      padding: 20px;
      background: linear-gradient(to bottom, #CFA4E7, #B594CD, rgba(95,71,120,1));
    }

    .navbar {
      text-align: center;
      background-color: #B3ADE7;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 -7px 5px rgba(0,0,0,0.1);
    }
    .navbar h1 { font-family: 'Poppins', sans-serif; color: #664d68; margin-bottom: 14px; }
    .navbar-bottom { display:flex; align-items:center; justify-content:center; gap:20px; }
    .navbar-bottom img { width:60px; height:auto; border-radius:8px; }
    .navbar-bottom .menu { display:flex; gap:15px; }
    .navbar-bottom .menu a { text-decoration:none; color:#664d68; font-weight:700; transition:transform .2s; }
    .navbar-bottom .menu a:hover { transform:scale(1.06); }

    h1 { color: #664d68; }
    h2 { font-family: 'Poppins', sans-serif; font-size: 28px; color: #ffffff; }
    div h1 {
      text-align: center;
      margin: 40px auto 25px;
      background-color: #32313a;
      padding: 12px 25px;
      border-radius: 8px;
      width: fit-content;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      color: #fff;
    }

    .tabs {
      text-align: center;
      margin-bottom: 25px;
    }
    .tabs button {
      padding: 6px 16px;
      font-size: 17px;
      border: none;
      background-color: #cdbce0;
      color: #32313a;
      font-weight: bold;
      border-radius: 6px;
      margin: 0 3px;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .tabs button:hover { background-color: #b9a3d4; }
    .tabs button a { text-decoration: none; color: inherit; }

    main { display: flex; justify-content: center; }
    .form-card {
      background-color: #eceaea;
      padding: 35px 40px; 
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
      width: 650px;
      max-width: 90%;  
    }
    .form-card h2 {
      text-align: center;
      font-family: 'Poppins', sans-serif;
      margin-bottom: 25px;
      color: #000;
      font-weight: bold;
    }

    .row { display: flex; gap: 15px; margin-bottom: 15px; }
    .row .col { flex: 1; }
    label {
      display: block;
      font-size: 14px;
      font-weight: bold;
      margin-bottom: 5px;
      color: #000;
    }
    input[type="number"], select {
      width: 90%;
      padding: 6px;
      border-radius: 6px;
      border: 1px solid #bbb;
      outline: none;
      font-size: 13px;
    }

    .taxa-container {
      display: flex;
      gap: 6px;
      align-items: center;
    }
    .taxa-container img{ height: 19px;}
    .taxa-container input { flex: none; width: 95px;}
    .taxa-container span { font-size: 14px; font-weight: bold; }
    .taxa-container select {
        flex: none;
        width: 85px;
        padding: 4px;
        border-radius: 6px;
        border: 1px solid #bbb;
        background-color: #fff;
    }

    .parcelas-container {
      display: flex;
      align-items: center;
      gap: 5px;
    }
    .parcelas-card {
      background: #683a8a;
      padding: 5px 5px;
      border-radius: 6px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.2);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .parcelas-card img {
      width: 19px;
      height: 19px;
      cursor: pointer;
      transition: transform 0.2s;
    }
    .parcelas-card img:hover { transform: scale(1.1); }
    .parcelas-container input {
      width: 50px;
      text-align: center;
      padding: 5px;
      font-size: 13px;
    }

    .btn-submit {
      width: 100%;
      padding: 10px;
      margin-top: 12px;
      border: none;
      background: #683a8a;
      color: white;
      font-size: 1em;
      border-radius: 25px;
      cursor: pointer;
      transition: background 0.3s, transform 0.2s;
    }
    .btn-submit:hover {
      background: #B3ADE7;
      transform: scale(1.03);
    }

    #footer {
      background-color:#5F4778; 
      padding:15px; 
      font-size:16px; 
      color:#fff; 
      text-align:center;
      position:fixed; 
      bottom:0; 
      left:0; 
      width:100%;
    }

    .resultado {
      margin: 30px auto;
      max-width: 800px;
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    .resultado h2 {
      color: #683a8a;
      margin-bottom: 15px;
    }
    .resultado table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    .resultado th, .resultado td {
      padding: 10px;
      border-bottom: 1px solid #ddd;
    }
    .resultado th {
      text-align: left;
      color: #333;
    }
    .resultado td {
      text-align: right;
      font-weight: bold;
    }
    canvas { margin-top: 20px; }
    .voltar {
      text-decoration: none;
      color: #B3ADE7;
      display: block;
      margin-top: 15px;
      font-weight: bold;
      margin-left: 530px;
    }
    .voltar:hover {
      color: #683a8a;
    }
  </style>
</head>
<body>
  <header>
    <nav class="navbar">
        <h1>Matemática Financeira</h1>
        <div class="navbar-bottom">
            <img src="../img/perfil.png" alt="Logo">
            <div class="menu">
                <a href="../index.php">Home</a>
                <a href="../conceito.php">O que é?</a>
                <a href="../gerenciador/gerenciador_despesas.php">Gerenciador de despesas</a>
                <a href="../gerenciador/gerenciador_ganhos.php">Gerenciador de Ganhos</a>
                <a href="../simulador/simulador.php">Simulador</a>
                <?php if (!empty($_SESSION['id'])): ?>
                    <span style="font-weight:700; margin-left:8px;">Olá, <?= htmlspecialchars($_SESSION['nome'] ?? ''); ?></span>
                    <a href="../logout.php">Sair</a>
                <?php else: ?>
                    <a href="../cadastro.php">Cadastro</a>
                    <a href="../login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>

  <section>
    <div>
      <h1>Simulador de Financiamento</h1>
    </div>

    <div class="tabs">
      <button type="button"><a href="financiamento_imovel.php">Imóvel</a></button>
      <button type="button"><a href="financiamento.php">Veículo</a></button>
    </div>

    <main>
      <form class="form-card" method="post">
        <h2>Calcule o financiamento do seu veículo</h2>
        <label for="valor">Valor do veículo
          <input type="number" name="valor" required placeholder="00,00">
        </label><br>
        <div class="col">
          <label for="entrada">Valor da entrada 
            <input type="number" name="entrada" required placeholder="00,00">
          </label><br>
        </div>
        <div class="row">
          <div class="col">
            <label for="taxa">Taxa de juros (% ao mês)
              <div class="taxa-container">
                <input type="number" step="0.01" name="taxa" required>
                <img src="../img/porcentagem.png" alt="Porcentagem">
              </div>
            </label><br>
          </div>
          <div class="col">
            <label for="parcelas">Número de parcelas:</label>
            <div class="parcelas-container">
              <div class="parcelas-card">
                <img src="../img/-.png" alt="menos" id="menos">
              </div>
              <input type="number" name="parcelas" id="parcelas" value="1" min="1" required>
              <div class="parcelas-card">
                <img src="../img/mais.png" alt="mais" id="mais">
              </div>
            </div>
          </div>
        </div>
        <button class="btn-submit" type="submit">Calcular</button>
      </form>
    </main>

    <?php if ($resultado): ?>
      <section class="resultado">
        <h2>Resultado do Financiamento</h2>
        <table>
          <tr><th>Valor das Parcelas</th><td>R$ <?= number_format($resultado["prestacao"], 2, ',', '.') ?></td></tr>
          <tr><th>Valor do Financiamento</th><td>R$ <?= number_format($resultado["valor_financiado"], 2, ',', '.') ?></td></tr>
          <tr><th>Valor Total do Financiamento (com juros)</th><td>R$ <?= number_format($resultado["total_financiamento"], 2, ',', '.') ?></td></tr>
          <tr><th>Valor Total de Juros</th><td>R$ <?= number_format($resultado["total_juros"], 2, ',', '.') ?></td></tr>
          <tr><th>Valor Total do Veículo</th><td>R$ <?= number_format($resultado["valor_total_veiculo"], 2, ',', '.') ?></td></tr>
        </table>

        <canvas id="grafico"></canvas>
        <script>
          new Chart(document.getElementById('grafico'), {
            type: 'line',
            data: {
              labels: <?= json_encode(range(1, count($grafico))) ?>,
              datasets: [{
                label: 'Acumulado pago',
                data: <?= json_encode($grafico) ?>,
                borderColor: '#683a8a',
                borderWidth: 2,
                fill: false,
                tension: 0.2
              }]
            }
          });
        </script>
      </section>
    <?php endif; ?>

    <a class="voltar" href="simulador.php">&lt; Voltar</a>
  </section>

  <p id="footer">Projeto de Desenvolvimento de Sistemas - 2025 - SENAI</p>

  <script>
    const parcelasInput = document.getElementById("parcelas");
    const mais = document.getElementById("mais");
    const menos = document.getElementById("menos");

    mais.addEventListener("click", () => {
      parcelasInput.value = parseInt(parcelasInput.value) + 1;
    });
    menos.addEventListener("click", () => {
      if (parseInt(parcelasInput.value) > 1) {
        parcelasInput.value = parseInt(parcelasInput.value) - 1;
      }
    });
  </script>
</body>
</html>