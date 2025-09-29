<?php
session_start();
require_once __DIR__ . '/../conexao.php';

// Salvar ganho
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoria = $conexao->real_escape_string($_POST['categoria']);
    $data = $conexao->real_escape_string($_POST['data']);
    $descricao = $conexao->real_escape_string($_POST['descricao']);
    $valor = floatval($_POST['valor']);

    $sql = "INSERT INTO ganhos (categoria, data, descricao, valor) 
            VALUES ('$categoria', '$data', '$descricao', $valor)";
    $conexao->query($sql);

    header("Location: gerenciador_ganhos.php?sucesso=1");
    exit;
}

// Calcular totais
$sqlGanhos = $conexao->query("SELECT SUM(valor) AS total FROM ganhos");
$rowGanhos = $sqlGanhos->fetch_assoc();
$total_ganhos = $rowGanhos['total'] ?? 0;

$sqlDespesas = $conexao->query("SELECT SUM(valor) AS total FROM despesas");
$rowDespesas = $sqlDespesas->fetch_assoc();
$total_despesas = $rowDespesas['total'] ?? 0;

$total_final = $total_ganhos - $total_despesas;

// Buscar transações
$sqlTransacoes = "
    SELECT id, categoria, data, descricao, valor, 'ganho' AS tipo
    FROM ganhos
    UNION ALL
    SELECT id, categoria, data, descricao, valor, 'despesa' AS tipo
    FROM despesas
    ORDER BY data DESC
";
$resTransacoes = $conexao->query($sqlTransacoes);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciador de Ganhos</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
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
        .menu a{
            font-family: 'Poppins', sans-serif;
        }
        .cards-container { display: flex; justify-content: center; gap: 20px; margin: 30px auto; flex-wrap: wrap; }
        .card1, .card2, .card3 { background-color: #9147ebff; color: white; padding: 20px; border-radius: 8px; width: 200px; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.2); font-family: 'Poppins', sans-serif; }
        .card1 .valor, .card2 .valor, .card3 .valor { font-size: 24px; margin: 10px 0 0 0; font-weight: bold; }

        .transacoes-container {
            background: #e0dff5;
            max-width: 1000px;
            margin: 40px auto;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .topo-transacoes {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .topo-transacoes h2 {
            color: #4b2e7c;
            margin: 0;
        }
        .filtro-categoria select {
            padding: 10px 15px;
            border-radius: 25px;
            border: 2px solid #5F4778;
            background: #fff;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            color: #4b2e7c;
            cursor: pointer;
            outline: none;
            transition: all 0.3s ease;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }
        .filtro-categoria select:hover {
            background: #f4f0fa;
            border-color: #4b2e7c;
            transform: scale(1.03);
        }
        .filtro-categoria select:focus {
            border-color: #9147eb;
            box-shadow: 0 0 8px rgba(145,71,235,0.6);
        }
        .transacao-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #b8aafc;
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .transacao-card .icone img {
            width: 32px;
            height: 32px;
        }
        .graficos-container {
            max-width: 1000px;
            margin: 60px auto;
            padding: 30px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            text-align: center;
        }
        .graficos-container h2 {
            color: #4b2e7c;
            margin-bottom: 25px;
            font-family: 'Poppins', sans-serif;
        }
        .graficos {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 40px;
        }
        .graficos canvas {
            max-width: 400px;
            max-height: 400px;
        }
        .acoes form { display: inline; }
        .acoes button { background: none; border: none; cursor: pointer; }
        .acoes img { width: 25px; }

        .cadastro-container { display: flex; justify-content: center; align-items: flex-start; gap: 30px; margin: 40px auto; max-width: 1000px; }
        .categoria { display: grid; grid-template-columns: repeat(2, 180px); gap: 20px; }
        .categoria button { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; padding: 20px; background: #ddd; border: none; border-radius: 15px; cursor: pointer; font-weight: bold; font-size: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.2); transition: all 0.3s; }
        .categoria button img { width: 40px; height: 40px; }
        .categoria button:hover { background: #cfa4e7; transform: scale(1.05); }
        .categoria button.ativo { background: #b8aafc; border: 2px solid #4b2e7c; }

        .formulario { flex: 1; max-width: 400px; padding: 25px; background: #ddd; border-radius: 15px; display: none; flex-direction: column; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        .formulario h3 { margin-bottom: 15px; color: #4b2e7c; }
        .formulario input, .formulario textarea { width: 100%; padding: 10px; margin-top: 5px; border-radius: 8px; border: 1px solid #aaa; font-size: 14px; }
        .formulario button { margin-top: 20px; padding: 12px; width: 100%; border: none; border-radius: 25px; background-color: #4b2e7c; color: #fff; font-weight: bold; cursor: pointer; transition: all 0.3s ease; }
        .formulario button:hover { background: #3e2f55; transform: scale(1.03); }

        #footer { background-color: #5F4778; padding: 15px; font-size: 16px; color: #fff; text-align: center; position: fixed; bottom: 0; left: 0; width: 100%; margin: 0; }
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 28px;
            cursor: pointer;
            color: #664d68;
        }

        @media (max-width: 768px) {
        .menu-toggle {
            display: block;
        }
        .navbar-bottom .menu {
            display: none;
            flex-direction: column;
            background: #e8daef;
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            padding: 10px 0;
        }
        .navbar-bottom .menu.show {
            display: flex; 
        }

        .navbar-bottom .menu li {
            margin: 10px 0;
            text-align: center;
        }
        }
    </style>
</head>
<body>
    <header>
    <nav class="navbar">
        <h1>Matemática Financeira</h1>
        <div class="navbar-bottom">
            <img src="../img/perfil.png" alt="Logo">
            
            <button class="menu-toggle">☰</button>
            
            <div class="menu">
                <a href="../index.php">Home</a>
                <a href="../conceito.php">O que é?</a>
                <a href="gerenciador_despesas.php">Gerenciador de despesas</a>
                <a href="gerenciador_ganhos.php">Gerenciador de Ganhos</a>
                <a href="../simulador/simulador.php">Simulador</a>
                <?php if (!empty($_SESSION['id'])): ?>
                    <span style="font-weight:700; margin-left:8px; color: #664d68;">Olá, <?= htmlspecialchars($_SESSION['nome'] ?? ''); ?></span>
                    <a href="../logout.php">Sair</a>
                <?php else: ?>
                    <a href="../cadastro.php">Cadastro</a>
                    <a href="../login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>
<div class="cards-container">
    <div class="card1"><h2>Entrada</h2><p class="valor">R$<?= number_format($total_ganhos, 2, ',', '.') ?></p></div>
    <div class="card2"><h2>Saída</h2><p class="valor">R$<?= number_format($total_despesas, 2, ',', '.') ?></p></div>
    <div class="card3"><h2>Total</h2><p class="valor">R$<?= number_format($total_final, 2, ',', '.') ?></p></div>
</div>

<div class="cadastro-container">
    <div class="categoria">
        <button type="button" onclick="abrirFormulario('Salário')"><img src="../img/salario.png" alt=""> Salário</button>
        <button type="button" onclick="abrirFormulario('Depósito')"><img src="../img/deposito.png" alt="">Depósito</button>
        <button type="button" onclick="abrirFormulario('Outro')"><img src="../img/outros.png" alt=""> Outro</button>
    </div>

    <form class="formulario" id="formulario" method="POST" style="display:none;">
        <h3 id="categoriaSelecionada">Categoria</h3>
        <input type="hidden" name="categoria" id="categoriaInput">

        <label for="data">Data:</label>
        <input type="date" name="data" required>

        <label for="descricao">Descrição:</label>
        <textarea name="descricao" rows="3" required></textarea>

        <label for="valor">Valor:</label>
        <input type="number" name="valor" step="0.01" required>

        <button type="submit">Cadastrar Ganho</button>
    </form>
</div>

<div class="transacoes-container">
    <div class="topo-transacoes">
        <h2>Transações</h2>
        <div class="filtro-categoria">
            <form method="GET" action="">
                <select name="filtro" onchange="this.form.submit()">
                    <option value="">Todas as categorias</option>
                    <option value="Salário">Salário</option>
                    <option value="Depósito">Depósito</option>
                    <option value="Outro">Outro</option>
                </select>
            </form>
        </div>
    </div>

    <?php while ($t = mysqli_fetch_assoc($resTransacoes)): ?>
    <div class="transacao-card">
        <span class="icone">
            <?php if ($t['tipo'] === 'ganho'): ?>
                <?php if ($t['categoria'] === 'Salário'): ?>
                    <img src="../img/salario.png" alt="Salário">
                <?php elseif ($t['categoria'] === 'Depósito'): ?>
                    <img src="../img/deposito.png" alt="Depósito">
                <?php else: ?>
                    <img src="../img/Outros.png" alt="Outro">
                <?php endif; ?>
            <?php else: ?>
                <?php if ($t['categoria'] === 'Alimentação'): ?>
                    <img src="../img/alimentacao.png" alt="Alimentação">
                <?php elseif ($t['categoria'] === 'Transporte'): ?>
                    <img src="../img/Transporte.png" alt="Transporte">
                <?php elseif ($t['categoria'] === 'Lazer'): ?>
                    <img src="../img/Lazer.png" alt="Lazer">
                <?php else: ?>
                    <img src="../img/contas.png" alt="Despesa">
                <?php endif; ?>
            <?php endif; ?>
        </span>
        <span><?= htmlspecialchars($t['descricao']) ?></span>
        <span><?= date("d/m/Y", strtotime($t['data'])) ?></span>
        <span><?= $t['tipo'] === 'ganho' ? "+" : "-" ?> R$<?= number_format($t['valor'], 2, ',', '.') ?></span>
        <span class="acoes">
            <form method="GET" action="editar_gerenciamento.php">
                <input type="hidden" name="id" value="<?= $t['id'] ?>">
                <input type="hidden" name="tipo" value="<?= $t['tipo'] ?>">
                <button type="submit"><img src="../img/borracha.png" alt="editar"></button>
            </form>
            <form method="GET" action="excluir_gerenciamento.php">
                <input type="hidden" name="id" value="<?= $t['id'] ?>">
                <input type="hidden" name="tipo" value="<?= $t['tipo'] ?>">
                <button type="submit"><img src="../img/menos.png" alt="excluir"></button>
            </form>
        </span>
    </div>
    <?php endwhile; ?>
</div>

<footer id="footer">
    <p>Projeto de Desenvolvimento de Sistemas - 2025 - SENAI</p>
</footer>

<script>
function abrirFormulario(categoria) {
    document.getElementById('formulario').style.display = 'flex';
    document.getElementById('categoriaSelecionada').innerText = categoria;
    document.getElementById('categoriaInput').value = categoria;
}
</script>

<div class="graficos-container">
    <h2>Resumo em Gráficos</h2>
    <div class="graficos">
        <canvas id="graficoBarras"></canvas>
        <canvas id="graficoPizza"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const totalGanhos = <?= $total_ganhos ?>;
    const totalDespesas = <?= $total_despesas ?>;
    const saldo = <?= $total_final ?>;

    new Chart(document.getElementById('graficoBarras'), {
        type: 'bar',
        data: {
            labels: ['Ganhos', 'Despesas', 'Saldo'],
            datasets: [{
                label: 'Valores (R$)',
                data: [totalGanhos, totalDespesas, saldo],
                backgroundColor: ['#2ecc71', '#e74c3c', '#3498db']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => 'R$ ' + ctx.raw.toFixed(2) } }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    new Chart(document.getElementById('graficoPizza'), {
        type: 'doughnut',
        data: {
            labels: ['Ganhos', 'Despesas'],
            datasets: [{
                data: [totalGanhos, totalDespesas],
                backgroundColor: ['#2ecc71', '#e74c3c']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                tooltip: { callbacks: { label: ctx => ctx.label + ': R$ ' + ctx.raw.toFixed(2) } }
            }
        }
    });


const toggle = document.querySelector(".menu-toggle");
const menu = document.querySelector(".menu");
if (toggle && menu) {
  toggle.addEventListener("click", () => {
    menu.classList.toggle("show");
  });
}
</script>
</body>
</html>