<?php
session_start();

function taxa_mensal_from_input($valor, $unidade) {
    $v = floatval($valor);
    if ($unidade === 'anual') {
        if ($v == 0) return 0.0;
        return pow(1 + $v / 100, 1/12) - 1;
    } else {
        return $v / 100;
    }
}

function br($n) {
    return 'R$ ' . number_format($n, 2, ',', '.');
}

function aliquota_ir_por_meses($meses) {
    $dias = $meses * 30;
    if ($dias <= 180) return 0.225;
    if ($dias <= 360) return 0.20;
    if ($dias <= 720) return 0.175;
    return 0.15;
}

$resultado = null;
$tabela = [];
$grafico = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo_investimento = $_POST['tipo_investimento'] ?? 'cdb';
    $fixacao = $_POST['fixacao'] ?? 'pre'; 

    $inicial = floatval($_POST['inicial'] ?? 0);
    $mensal = floatval($_POST['mensal'] ?? 0);
    $prazo_val = intval($_POST['prazo_val'] ?? 0);
    $prazo_unidade = $_POST['prazo_unidade'] ?? 'anos';

    $rentabilidade_val = floatval($_POST['rentabilidade_val'] ?? 0);
    $rentabilidade_unidade = $_POST['rentabilidade_unidade'] ?? 'anual';

    $referencia_val = floatval($_POST['referencia_val'] ?? 0);
    $referencia_unidade = $_POST['referencia_unidade'] ?? 'anual';
    $ipca_val = floatval($_POST['ipca_val'] ?? 0); 

    $meses = ($prazo_unidade === 'anos') ? max(0, $prazo_val * 12) : max(0, $prazo_val);

    $taxa_mensal = 0.0;
    if ($fixacao === 'pre') {
        $taxa_mensal = taxa_mensal_from_input($rentabilidade_val, $rentabilidade_unidade);
    } elseif ($fixacao === 'pos') {
        $taxa_mensal = taxa_mensal_from_input($referencia_val, $referencia_unidade);
    } else { 
        $ipca_annual = ($referencia_unidade ?? 'anual') == 'anual' ? $ipca_val/100 : (pow(1 + $ipca_val/100, 12) - 1);
        $real_annual = ($rentabilidade_unidade === 'anual') ? $rentabilidade_val/100 : (pow(1 + $rentabilidade_val/100, 12) - 1);
        $combined_annual = (1 + $ipca_annual) * (1 + $real_annual) - 1;
        $taxa_mensal = ($combined_annual > 0) ? pow(1 + $combined_annual, 1/12) - 1 : 0.0;
    }

    $isento_ir = ($tipo_investimento === 'lci');

    $saldo = $inicial;
    $tabela = [];
    $grafico = [];

    for ($m = 1; $m <= $meses; $m++) {
        $contribuicao = $mensal;
        $antes = $saldo + $contribuicao;
        $juros_mes = $antes * $taxa_mensal;
        $saldo = $antes + $juros_mes;

        $tabela[] = [
            'mes' => $m,
            'contribuicao' => $contribuicao,
            'juros_mes' => $juros_mes,
            'saldo' => $saldo
        ];
        $grafico[] = round($saldo, 2);
    }

    $valor_investido = $inicial + ($mensal * $meses);
    if ($meses == 0) $saldo = $inicial;
    $valor_bruto = $saldo;
    $valor_juros = $valor_bruto - $valor_investido;

    $aliquota_ir = $isento_ir ? 0.0 : aliquota_ir_por_meses($meses);
    $ir_pago = ($valor_juros > 0) ? $valor_juros * $aliquota_ir : 0.0;
    $valor_liquido = $valor_bruto - $ir_pago;

    $resultado = [
        'valorBruto' => $valor_bruto,
        'valorInvestido' => $valor_investido,
        'juros' => $valor_juros,
        'ir' => $ir_pago,
        'valorLiquido' => $valor_liquido,
        'meses' => $meses,
        'aliquota_ir' => $aliquota_ir * 100,
        'taxa_mensal' => $taxa_mensal * 100,
        'taxa_anual_equivalente' => (pow(1 + $taxa_mensal, 12) - 1) * 100,
        'tipo_investimento' => $tipo_investimento,
        'fixacao' => $fixacao,
        'rentabilidade_input' => $rentabilidade_val,
        'rentabilidade_unidade' => $rentabilidade_unidade
    ];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Simulador de Investimento</title>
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
main { display:flex; justify-content:center; margin-top: 18px; }
.form-card {
  background-color: #eceaea;
  padding: 28px;
  border-radius: 12px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.15);
  width: 820px;
  max-width: 100%;
}
.form-card h2 { text-align:center; font-family:'Poppins',sans-serif; margin-bottom:12px; color:#000; }

.row { display:flex; gap:12px; flex-wrap:wrap; margin-bottom:12px; }
.col { flex:1; min-width:160px; }
label { display:block; font-weight:700; margin-bottom:6px; color:#000; }
input[type="number"], input[type="date"], select {
  width:100%; padding:8px; border-radius:6px; border:1px solid #bbb; font-size:14px;
}
.inline-group { display:flex; gap:12px; align-items:center; flex-wrap:wrap; justify-content:center; }
.centered-options { display:flex; justify-content:center; gap:30px; margin:15px 0; flex-wrap:wrap; }

.input-select-group { display:flex; align-items:center; gap:6px; }
.input-select-group input {
  flex: 2;
}
.input-select-group select {
  flex: 1; height:34px; padding:4px; border-radius:6px; border:1px solid #bbb; }

.btn-submit {
  width: 100%; padding: 10px; margin-top: 12px;
  border: none; background: #683a8a; color: white;
  font-size: 1em; border-radius: 25px;
  cursor: pointer; transition: background 0.3s, transform 0.2s;
}
.btn-submit:hover { background: #B3ADE7; transform: scale(1.03); }

.cards { display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:12px; margin-top:18px; }
.card { background:#fff; padding:12px; border-radius:10px; text-align:center; box-shadow:0 2px 6px rgba(0,0,0,0.08); }
.card h3 { font-size:13px; color:#444; margin-bottom:8px; }
.card p { font-size:18px; font-weight:800; }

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

canvas { margin-top:12px; max-width:100%; display:block; }
.voltar { text-decoration: none; color: #B3ADE7; display: block; margin-top: 15px; font-weight: bold; margin-left: 520px; }
.voltar:hover { color: #683a8a; }
#footer { background-color:#5F4778; padding:15px; font-size:16px; color:#fff; text-align:center; position:fixed; bottom:0; left:0; width:100%; }
.help { font-size:12px; color:#666; margin-left:6px; }
.small { font-size:13px; color:#333; }

.resultado table, .table-card table {   
  display: block;   
  overflow-x: auto;   
  white-space: nowrap;   
  font-size: 14px; }  
  @media (min-width: 768px) {   
    .row { flex-direction: row; }   
    .col { min-width: 160px; }   
    #footer { position: fixed; bottom:0; } }
</style>
</head>
<body>
<header>
  <nav class="navbar">
    <h1>Matemática Financeira</h1>
    <div class="navbar-bottom">
      <img src="../img/perfil.png" alt="Logo" width="60">
      <div class="menu">
        <a href="../index.php">Home</a>
        <a href="../conceito.php">O que é?</a>
        <a href="../gerenciador/gerenciador_despesas.php">Gerenciador de despesas</a>
        <a href="../simulador/simulador.php">Simulador</a>
        <?php if (!empty($_SESSION['id'])): ?>
          <span style="font-weight:700; margin-left:8px;">Olá, <?= htmlspecialchars($_SESSION['nome'] ?? '') ?></span>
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
    <h1>Simulador de Investimentos</h1>
  </div>

  <main>
    <form class="form-card" method="post" action="">
      <h2>Calcule o seu investimento</h2>

      <label style="text-align:center; display:block;">Tipo de investimento</label>
      <div class="centered-options">
        <label><input type="radio" name="tipo_investimento" value="cdb" <?= (($_POST['tipo_investimento'] ?? '') === 'cdb') ? 'checked' : '' ?>> CDB/LC/Títulos públicos/Debêntures</label>
        <label><input type="radio" name="tipo_investimento" value="lci" <?= (($_POST['tipo_investimento'] ?? '') === 'lci') ? 'checked' : '' ?>> LCI/LCA</label>
        <label><input type="radio" name="tipo_investimento" value="tesouro" <?= (($_POST['tipo_investimento'] ?? '') === 'tesouro') ? 'checked' : '' ?>> Tesouro</label>
      </div>

      <label style="text-align:center; display:block;">É PRÉ fixado ou PÓS fixado?</label>
      <div class="centered-options">
        <label><input type="radio" name="fixacao" value="pre" <?= (($_POST['fixacao'] ?? '') === 'pre' || !isset($_POST['fixacao'])) ? 'checked' : '' ?>> PRÉ</label>
        <label><input type="radio" name="fixacao" value="pos" <?= (($_POST['fixacao'] ?? '') === 'pos') ? 'checked' : '' ?>> PÓS</label>
        <label><input type="radio" name="fixacao" value="ipca" <?= (($_POST['fixacao'] ?? '') === 'ipca') ? 'checked' : '' ?>> IPCA</label>
      </div>

      <div class="row">
        <div class="col">
          <label for="inicial">Investimento inicial</label>
          <input id="inicial" name="inicial" type="number" step="0.01" value="<?= isset($_POST['inicial']) ? htmlspecialchars($_POST['inicial']) : '' ?>" required>
        </div>
        <div class="col">
          <label for="mensal">Investimento mensal</label>
          <input id="mensal" name="mensal" type="number" step="0.01" value="<?= isset($_POST['mensal']) ? htmlspecialchars($_POST['mensal']) : '' ?>" required>
        </div>
      </div>

      <div class="row">
        <div class="col">
          <label for="prazo_val">Prazo</label>
          <div class="input-select-group">
            <input id="prazo_val" name="prazo_val" type="number" min="0" value="<?= isset($_POST['prazo_val']) ? htmlspecialchars($_POST['prazo_val']) : '' ?>" required>
            <select name="prazo_unidade">
              <option value="anos" <?= (($_POST['prazo_unidade'] ?? '') === 'anos') ? 'selected' : '' ?>>Anos</option>
              <option value="meses" <?= (($_POST['prazo_unidade'] ?? '') === 'meses') ? 'selected' : '' ?>>Meses</option>
            </select>
          </div>
        </div>

        <div class="col">
          <label for="rentabilidade_val">Rentabilidade</label>
          <div class="input-select-group">
            <input id="rentabilidade_val" name="rentabilidade_val" type="number" step="0.01" value="<?= isset($_POST['rentabilidade_val']) ? htmlspecialchars($_POST['rentabilidade_val']) : '' ?>" required placeholder="Ex: 10">
            <select name="rentabilidade_unidade">
              <option value="anual" <?= (($_POST['rentabilidade_unidade'] ?? '') === 'anual') ? 'selected' : '' ?>>Anual</option>
              <option value="mensal" <?= (($_POST['rentabilidade_unidade'] ?? '') === 'mensal') ? 'selected' : '' ?>>Mensal</option>
            </select>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col">
          <label for="referencia_val">Taxa de referência (p.ex. CDI) — use se PÓS</label>
          <div class="input-select-group">
            <input id="referencia_val" name="referencia_val" type="number" step="0.01" value="<?= isset($_POST['referencia_val']) ? htmlspecialchars($_POST['referencia_val']) : '' ?>" placeholder="Ex: 13.65">
            <select name="referencia_unidade">
              <option value="anual" <?= (($_POST['referencia_unidade'] ?? '') === 'anual') ? 'selected' : '' ?>>Anual</option>
              <option value="mensal" <?= (($_POST['referencia_unidade'] ?? '') === 'mensal') ? 'selected' : '' ?>>Mensal</option>
            </select>
          </div>
        </div>
        <div class="col">
          <label for="ipca_val">IPCA (use se IPCA)</label>
          <input id="ipca_val" name="ipca_val" type="number" step="0.01" value="<?= isset($_POST['ipca_val']) ? htmlspecialchars($_POST['ipca_val']) : '' ?>" placeholder="Ex: 4.00">
        </div>
      </div>

      <button class="btn-submit" type="submit">Calcular</button>
    </form>
  </main>

  <?php if ($resultado): ?>
      <section class="resultado">
        <h2>Resultado do Investimento</h2>
        <table>
          <tr><th>Total investido</th><td><?= br($resultado['valorInvestido']) ?></td></tr>
          <tr><th>Valor bruto</th><td><?= br($resultado['valorBruto']) ?></td></tr>
          <tr><th>Juros</th><td><?= br($resultado['juros']) ?></td></tr>
          <tr><th>IR (<?= $resultado['aliquota_ir'] ?>%)</th><td><?= br($resultado['ir']) ?></td></tr>
          <tr><th>Valor líquido</th><td><?= br($resultado['valorLiquido']) ?></td></tr>
        </table>

    <div class="table-card">
      <h3>Detalhamento mês a mês</h3>
      <table>
        <thead>
          <tr><th>Mês</th><th>Contribuição</th><th>Juros</th><th>Saldo</th></tr>
        </thead>
        <tbody>
        <?php foreach ($tabela as $row): ?>
          <tr>
            <td><?= $row['mes'] ?></td>
            <td><?= br($row['contribuicao']) ?></td>
            <td><?= br($row['juros_mes']) ?></td>
            <td><?= br($row['saldo']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <canvas id="grafico"></canvas>
  </section>
  <?php endif; ?>
</section>
<a class="voltar" href="simulador.php">&lt; Voltar</a>

<footer id="footer">
  <p>&copy; 2025 Matemática Financeira. Todos os direitos reservados.</p>
</footer>

<?php if ($resultado): ?>
<script>
const ctx = document.getElementById('grafico').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: Array.from({length: <?= count($grafico) ?>}, (_, i) => i+1),
    datasets: [{
      label: 'Evolução do saldo',
      data: <?= json_encode($grafico) ?>,
      borderColor: '#683a8a',
      backgroundColor: 'rgba(104,58,138,0.2)',
      fill: true,
      tension: 0.1
    }]
  },
  options: {
    responsive: true,
    scales: {
      x: { title: { display: true, text: 'Meses' } },
      y: { title: { display: true, text: 'Saldo (R$)' } }
    }
  }
});
</script>
<?php endif; ?>
</body>
</html>