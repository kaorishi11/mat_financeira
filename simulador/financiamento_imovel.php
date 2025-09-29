<?php
session_start();

$resultado = null;
$tabela = [];
$grafico = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valor = floatval($_POST['valor'] ?? 0);
    $entrada = floatval($_POST['entrada'] ?? 0);
    $taxa_input = floatval($_POST['taxa'] ?? 0);
    $taxa_periodo = $_POST['taxa_periodo'] ?? 'Mensal';
    $parcelas = max(1, intval($_POST['parcelas'] ?? 1));
    $tipo = $_POST['tipo'] ?? 'PRICE';

    $valor_financiado = max(0, $valor - $entrada);

    // converte taxa anual -> mensal se necessário
    if (strtolower($taxa_periodo) === 'anual') {
        $taxa = pow(1 + $taxa_input / 100, 1 / 12) - 1;
    } else {
        $taxa = $taxa_input / 100;
    }

    $saldo = $valor_financiado;
    $total_juros = 0;
    $tabela = [];
    $grafico = [];

    if ($tipo === 'PRICE') {
        if ($taxa == 0) {
            $prestacao = $valor_financiado / $parcelas;
        } else {
            $prestacao = $valor_financiado * ($taxa * pow(1 + $taxa, $parcelas)) / (pow(1 + $taxa, $parcelas) - 1);
        }

        for ($i = 1; $i <= $parcelas; $i++) {
            $juros = $saldo * $taxa;
            $amortizacao = $prestacao - $juros;
            $saldo -= $amortizacao;
            if ($saldo < 1e-8) $saldo = 0.0;
            $total_juros += $juros;

            $tabela[] = [
                "n" => $i,
                "parcela" => $prestacao,
                "juros" => $juros,
                "amortizacao" => $amortizacao,
                "saldo" => max($saldo, 0)
            ];
            $grafico[] = max($saldo, 0);
        }
    } else { 
        $amortizacao_const = ($parcelas > 0) ? $valor_financiado / $parcelas : 0;

        for ($i = 1; $i <= $parcelas; $i++) {
            $juros = $saldo * $taxa;
            $parcela = $amortizacao_const + $juros;
            $saldo -= $amortizacao_const;
            if ($saldo < 1e-8) $saldo = 0.0;
            $total_juros += $juros;

            $tabela[] = [
                "n" => $i,
                "parcela" => $parcela,
                "juros" => $juros,
                "amortizacao" => $amortizacao_const,
                "saldo" => max($saldo, 0)
            ];
            $grafico[] = max($saldo, 0);
        }
    }

    $total_financiamento = ($valor_financiado + $total_juros);
    $valor_total = $entrada + $total_financiamento;

    $resultado = [
        "valor" => $valor,
        "entrada" => $entrada,
        "valor_financiado" => $valor_financiado,
        "total_financiamento" => $total_financiamento,
        "total_juros" => $total_juros,
        "valor_total" => $valor_total,
        "taxa_percent_mensal" => $taxa * 100,
        "parcelas" => $parcelas,
        "tipo" => $tipo,
        "taxa_periodo" => $taxa_periodo
    ];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Financiamento de Imóvel</title>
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
    .navbar h1 {
        font-family: 'Poppins', sans-serif;
        color: #664d68;
        margin: 0 0 20px 0;
    }
    .navbar-bottom {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
    }
    .navbar-bottom img {
        width: 60px;
        height: auto;
    }
    .navbar-bottom .menu {
        display: flex;
        gap: 15px;
    }
    .navbar-bottom .menu a {
        text-decoration: none;
        color: #664d68;
        font-weight: bold;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .navbar-bottom .menu a:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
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
    .section-title { text-align:center; margin: 18px 0 10px; color:#fff; font-family:'Poppins', sans-serif; background:#32313a; padding:8px 12px; display:inline-block; border-radius:8px; }

    main { display: flex; justify-content: center; margin-top: 18px; }
    .form-card {
      background-color: #eceaea;
      padding: 28px 30px;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
      width: 750px;
      max-width: 100%;
    }
    .form-card h2 { text-align:center; font-family:'Poppins',sans-serif; margin-bottom: 12px; color:#000; }

    .row { display:flex; gap: 15px; flex-wrap:wrap; margin-bottom: 12px; }
    .col { flex:1; min-width: 180px; }
    label { display:block; font-weight:700; margin-bottom:6px; color:#000; }
    input[type="number"], select {
      width: 100%;
      padding: 8px;
      border-radius: 6px;
      border: 1px solid #bbb;
      outline: none;
      font-size: 14px;
    }
    .tipo-group { display:flex; gap:12px; align-items:center; margin-top:6px; }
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
      font-weight:700;
    }
    .btn-submit:hover { background:#B3ADE7; transform: scale(1.01); }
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

      .table-card { margin-top:20px; background:#fff; padding:12px; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.12); }
      .table-card table { width:100%; border-collapse:collapse; }
      .table-card th, .table-card td { padding:8px; border-bottom:1px solid #eee; text-align:right; }
      .table-card th { background:#f5f5f5; text-align:center; }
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
    #footer { background-color:#5F4778; padding:15px; font-size:16px; color:#fff; text-align:center; position:fixed; bottom:0; left:0; width:100%; }
    canvas { margin-top: 16px; max-width:100%; display:block; }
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
    <div style="text-align:center; margin-top:16px;">
      <h1>Simulador de Financiamento</h1>
    </div>
    <div class="tabs">
      <button type="button"><a href="financiamento_imovel.php">Imóvel</a></button>
      <button type="button"><a href="financiamento.php">Veículo</a></button>
    </div>
    <main>
      <form class="form-card" method="post" action="">
        <h2>Calcule o financiamento do seu imóvel</h2>

        <div class="row">
          <div class="col">
            <label for="valor">Valor do imóvel</label>
            <input type="number" name="valor" id="valor" step="0.01" required placeholder="0,00">
          </div>
          <div class="col">
            <label for="entrada">Valor da entrada</label>
            <input type="number" name="entrada" id="entrada" step="0.01" required placeholder="0,00">
          </div>
        </div>

        <div class="row">
          <div class="col">
            <label for="taxa">Taxa de juros</label>
            <input type="number" name="taxa" id="taxa" step="0.01" required placeholder="Ex: 1.20">
          </div>
          <div class="col">
            <label for="taxa_periodo">Período da taxa</label>
            <select name="taxa_periodo" id="taxa_periodo">
              <option>Mensal</option>
              <option>Anual</option>
            </select>
          </div>
        </div>

        <div class="row">
          <div class="col">
            <label for="parcelas">Número de parcelas</label>
            <input type="number" name="parcelas" id="parcelas" min="1" value="1" required>
          </div>
          <div class="col">
            <label>Tipo de financiamento</label>
            <div class="tipo-group">
              <label><input type="radio" name="tipo" value="PRICE" checked> PRICE</label>
              <label><input type="radio" name="tipo" value="SAC"> SAC</label>
            </div>
          </div>
        </div>

        <button class="btn-submit" type="submit">Calcular</button>
      </form>
    </main>

    <?php if ($resultado): ?>
      <div class="resultado" aria-live="polite">
        <h2>Resultado do Financiamento</h2>
        <table>
          <tr><th>Valor do imóvel</th><td>R$ <?= number_format($resultado["valor"],2,',','.') ?></td></tr>
          <tr><th>Entrada</th><td>R$ <?= number_format($resultado["entrada"],2,',','.') ?></td></tr>
          <tr><th>Valor do Financiamento</th><td>R$ <?= number_format($resultado["valor_financiado"],2,',','.') ?></td></tr>
          <tr><th>Valor Total do Financiamento</th><td>R$ <?= number_format($resultado["total_financiamento"],2,',','.') ?></td></tr>
          <tr><th>Valor Total de Juros</th><td>R$ <?= number_format($resultado["total_juros"],2,',','.') ?></td></tr>
          <tr><th>Valor Total do Bem</th><td>R$ <?= number_format($resultado["valor_total"],2,',','.') ?></td></tr>
          <tr><th>Taxa efetiva</th><td><?= number_format($resultado["taxa_percent_mensal"],3,',','.') ?>%/m (<?= htmlspecialchars($resultado["taxa_periodo"]) ?>)</td></tr>
          <tr><th>Tipo / Período</th><td><?= htmlspecialchars($resultado["tipo"]) ?> · <?= $resultado["parcelas"] ?> parcelas</td></tr>
        </table>

      <div class="table-card" role="region" aria-label="Tabela de amortização">
        <h3 style="margin:8px 0;">Tabela de Amortização</h3>
        <table>
          <thead>
            <tr>
              <th>Nº</th><th>Parcela (R$)</th><th>Juros (R$)</th><th>Amortização (R$)</th><th>Saldo Devedor (R$)</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($tabela as $linha): ?>
            <tr>
              <td style="text-align:center;"><?= $linha["n"] ?></td>
              <td><?= number_format($linha["parcela"],2,',','.') ?></td>
              <td><?= number_format($linha["juros"],2,',','.') ?></td>
              <td><?= number_format($linha["amortizacao"],2,',','.') ?></td>
              <td><?= number_format($linha["saldo"],2,',','.') ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>

        <h3 style="margin-top:14px;">Gráfico - Saldo devedor</h3>
        <canvas id="grafico"></canvas>
        <script>
          const ctx = document.getElementById('grafico').getContext('2d');
          new Chart(ctx, {
            type: 'line',
            data: {
              labels: <?= json_encode(range(1, count($grafico))) ?>,
              datasets: [{
                label: 'Saldo devedor (R$)',
                data: <?= json_encode($grafico) ?>,
                borderColor: '#683a8a',
                backgroundColor: 'rgba(104,58,138,0.08)',
                fill: true,
                tension: 0.25,
              }]
            },
            options: {
              responsive: true,
              scales: {
                y: {
                  beginAtZero: true,
                  ticks: {
                    callback: function(value){ return value.toLocaleString('pt-BR',{minimumFractionDigits:2, maximumFractionDigits:2}); }
                  }
                }
              },
              plugins: {
                tooltip: {
                  callbacks: {
                    label: function(context) {
                      return Number(context.formattedValue).toLocaleString('pt-BR', {style:'currency', currency:'BRL'});
                    }
                  }
                }
              }
            }
          });
        </script>
      </div>
    <?php endif; ?>

    <a class="voltar" href="simulador.php">&lt; Voltar</a>
  </section>
  <p id="footer">Projeto de Desenvolvimento de Sistemas - 2025 - SENAI</p>
</body>
</html>