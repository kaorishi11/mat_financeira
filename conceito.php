<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>O que é Matemática Financeira</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, sans-serif;
            margin: 60px;
            padding: 20px;
            background: linear-gradient(to bottom, #CFA4E7, #B594CD, rgba(95,71,120,1));
        }
        .flex{
            display: flex;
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

        .bloco1 h2 {
            text-align: center;
            margin: 40px auto 20px;
            background-color: #32313a;
            padding: 10px;
            border-radius: 8px;
            width: 50%;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .bloco1-content {
            display:flex; align-items:center; gap:20px; margin-top:14px; justify-content:center;
        }
        .bloco1-content p {
            padding: 15px; width: 40%; font-size:20px; font-family:'Poppins',sans-serif;
            color:#000; background:#CFA4E7; border-radius:8px; box-shadow:0 4px 8px rgba(0,0,0,0.1);
            transition: transform .35s;
        }
        .bloco1-content p:hover { transform: scale(1.02); }
        .bloco1-content img { border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,0.1); width:400px; }

        .bloco2 h2 {
            margin: 0 auto; text-align:center; background:#32313a; padding:10px; border-radius:8px;
            margin-bottom:10px; margin-top:150px; width:35%; box-shadow:0 4px 8px rgba(0,0,0,0.2);
        }
        .cards-container { display:flex; justify-content:center; gap:20px; flex-wrap:wrap; margin-top:10px; }
        .card1, .card2, .card3 { flex:1 1 250px; max-width:300px; }
        .card1 ul, .card2 ul, .card3 p {
            font-family:'Poppins',sans-serif; background:#CFA4E7; border-radius:12px; padding:20px;
            box-shadow:0 4px 8px rgba(0,0,0,0.1); transition: transform .4s; text-align:center;
        }
        .card1 ul:hover, .card2 ul:hover, .card3 p:hover { transform:scale(1.05); box-shadow:0 8px 16px rgba(0,0,0,0.2); }
        .card1 li, .card2 li { font-size:18px; margin-bottom:10px; }

        .fórmulas {
            margin: 30px auto 0; text-align:center; background:#32313a; padding:10px; border-radius:8px; width:35%;
            box-shadow:0 2px 4px rgba(0,0,0,0.2);
        }
        .card4 ul {
            font-family:'Poppins',sans-serif; background:#CFA4E7; border-radius:12px; padding:20px; max-width:450px;
            margin:20px auto; transition: transform .4s;
        }
        .fórmulas:hover, .card4:hover { transform: scale(1.02); box-shadow: 0 8px 16px rgba(0,0,0,0.2); }

        .divida h2, .juro h2, .investimento h2 {
            margin: 60px auto 12px; text-align:center; background:#32313a; color:#fff; padding:10px 18px;
            border-radius:8px; width:35%; box-shadow:0 4px 8px rgba(0,0,0,0.2); font-family:'Poppins',sans-serif;
        }

        .card5, .card6, .card7, .card8, .card9, .card10 {
            background-color: #CFA4E7;
            border-radius: 12px;
            padding: 20px;
            margin: 16px auto;
            width: 60%;
            box-shadow: 0 4px 8px rgba(0,0,0,0.12);
            transition: transform .35s, box-shadow .35s;
            font-family: 'Poppins', sans-serif;
            color: #000;
            text-align: left;
        }
        .card5 p, .card7 p, .card8 p { font-size:18px; line-height:1.5; margin-bottom:10px; }
        .card6 h3, .card9 h3, .card10 h3 { text-align:center; color:#32313a; margin-bottom:10px; font-family:'Poppins',sans-serif; }
        .card6 ul, .card9 ul, .card10 ul {
            list-style: disc; padding-left: 40px; font-size: 18px; color:#000; line-height:1.5;
        }
        .card5:hover, .card6:hover, .card7:hover, .card8:hover, .card9:hover, .card10:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.18);
        }

        .divida .flex {
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .card5, .card6 {
            width: 45%;
            font-size: 16px;
        }

        .video-container {
            display:flex; justify-content:center; gap:20px; flex-wrap:wrap; margin: 20px auto 40px;
            width: 80%;
        }
        .video-container iframe {
            width: 450px; height: 250px; border-radius: 10px; border: none; box-shadow:0 4px 8px rgba(0,0,0,0.2);
            transition: transform .25s, box-shadow .25s;
        }
        .video-container iframe:hover { transform: scale(1.03); box-shadow:0 10px 20px rgba(0,0,0,0.28); }

        .juro .video-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .juro .video-container iframe {
            width: 400px;
            height: 225px;
        }

        .investimento .flex {
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .card8, .card9 {
            width: 45%;
            font-size: 16px;
        }
        .card10 {
            width: 60%;
            font-size: 16px;
        }

        .imagem2-content {
            display:flex; align-items:center; gap:20px; justify-content:center; margin-top:40px;
        }
        .imagem2-content img { width:250px; height:auto; box-shadow:0 7px 13px rgba(0,0,0,0.7); border-radius:40px; }
        .imagem2-content .texto p { font-family:'Poppins',sans-serif; color:#fff; text-align:center; margin-bottom:8px; }
        .imagem2-content .texto p:first-child { font-size:46px; font-weight:700; }

        #footer {
            background-color:#5F4778; padding:15px; font-size:16px; color:#fff; text-align:center;
            position:fixed; bottom:0; left:0; width:100%;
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
            margin-bottom: 14px; 
        }
        .navbar-bottom { 
            display:flex; 
            align-items:center; 
            justify-content:center; 
            gap:20px; 
            position: relative;
        }
        .navbar-bottom img { 
            width:60px; 
            height:auto; 
            border-radius:8px; 
        }
        .navbar-bottom .menu { 
            display:flex; 
            gap:15px; 
        }
        .navbar-bottom .menu a, 
        .navbar-bottom .menu span { 
            text-decoration:none; 
            color:#664d68; 
            font-weight:700; 
            transition:transform .2s; 
        }
        .navbar-bottom .menu a:hover { 
            transform:scale(1.06); 
        }
        .menu-toggle {
            display: none; 
            background: none;
            border: none;
            font-size: 26px;
            cursor: pointer;
            color: #664d68;
        }
    @media (max-width: 768px) {
        .navbar-bottom {
            flex-direction: column;
            gap: 10px;
        }
        .menu-toggle {
            display: block;
        }
        .navbar-bottom .menu {
            display: none;
            flex-direction: column;
            gap: 10px;
            background-color: #d9d2f0;
            padding: 10px;
            border-radius: 8px;
            width: 100%;
            text-align: center;
        }
        .navbar-bottom .menu.show {
            display: flex;
        }
        .navbar-bottom img {
            width: 50px;
        }
        .navbar h1 {
            font-size: 20px;
        }
    }
    @media (max-width: 768px) {
        body {
            margin: 10px;
            padding: 10px;
        }
        h2 {
            font-size: 20px;
        }
        h1 {
            font-size: 22px;
        }
        .bloco1 h2 {
            width: 90%;
            font-size: 18px;
            padding: 8px;
        }
        .bloco1-content {
            flex-direction: column;
        }
        .bloco1-content p {
            width: 100%;
            font-size: 16px;
        }
        .bloco1-content img {
            width: 100%;
            max-width: 300px;
        }
        .bloco2 h2 {
            width: 90%;
            font-size: 18px;
        }
        .cards-container {
            flex-direction: column;
            align-items: center;
        }
        .card1, .card2, .card3 {
            max-width: 100%;
        }
        .fórmulas {
            width: 90%;
            font-size: 18px;
        }
        .card4 ul {
            font-size: 16px;
        }
        .divida h2, .juro h2, .investimento h2 {
            width: 90%;
            font-size: 18px;
        }
        .card5, .card6, .card7, .card8, .card9, .card10 {
            width: 100%;
            font-size: 16px;
        }
        .video-container iframe {
            width: 100%;
            max-width: 350px;
            height: 200px;
        }
        .imagem2-content {
            flex-direction: column;
        }
        .imagem2-content img {
            width: 150px;
        }
        .imagem2-content .texto p:first-child {
            font-size: 24px;
        }
        #footer {
            font-size: 14px;
            padding: 10px;
        }
    }
</style>

</head>
<body>
    <header>
   <nav class="navbar">
      <h1>Matemática Financeira</h1>
      <div class="navbar-bottom">
         <img src="img/perfil.png" alt="Logo">
         <button class="menu-toggle">☰</button>
         <div class="menu">
            <a href="index.php">Home</a>
            <a href="conceito.php">O que é?</a>
            <a href="gerenciador/gerenciador_despesas.php">Gerenciador de despesas</a>
            <a href="gerenciador/gerenciador_ganhos.php">Gerenciador de Ganhos</a>
            <a href="simulador/simulador.php">Simulador</a>
            <?php if (!empty($_SESSION['id'])): ?>
               <span style="font-weight:700; margin-left:8px;">Olá, <?= htmlspecialchars($_SESSION['nome'] ?? ''); ?></span>
               <a href="logout.php">Sair</a>
            <?php else: ?>
               <a href="cadastro.php">Cadastro</a>
               <a href="login.php">Login</a>
            <?php endif; ?>
         </div>
      </div>
   </nav>
</header>

    <main>
        <section class="bloco1">
            <h2>O que é Matemática Financeira?</h2>
            <div class="bloco1-content">
                <p>A Matemática Financeira estuda as operações financeiras e os conceitos relacionados ao valor do dinheiro no tempo. Ela é fundamental para a tomada de decisões financeiras, tanto em nível pessoal quanto empresarial.</p>
                <img src="img/matematica_financeira-1.jpg" alt="Matemática Financeira">
            </div>
        </section>

        <section class="bloco2">
            <h2>Qual a sua importância?</h2>
            <div class="cards-container">
                <div class="card1">
                    <ul>
                        <li>Tomada de decisões informadas</li>
                        <li>Planejamento financeiro</li>
                        <li>Avaliação de investimentos</li>
                    </ul>
                </div>
                <div class="card2">
                    <ul>
                        <li>Empréstimos e financiamentos</li>
                        <li>Investimentos</li>
                        <li>Planejamento de aposentadoria</li>
                    </ul>
                </div>
                <div class="card3">
                    <p>Compreender conceitos financeiros leva a decisões mais inteligentes.</p>
                </div>
            </div>
        </section>

        <section class="formulas">
            <div class="fórmulas"><h2>Fórmulas Mais Comuns</h2></div>
            <div class="card4">
                <ul>
                    <li>Juros Simples: J = P * i * n</li>
                    <li>Juros Compostos: M = P * (1 + i)^n</li>
                    <li>Valor Presente: VP = VF / (1 + i)^n</li>
                    <li>Valor Futuro: VF = VP * (1 + i)^n</li>
                    <li>Taxa de Juros: i = (VF / VP)^(1/n) - 1</li>
                </ul>
            </div>
        </section>

        <!--DÍVIDAS-->
        <section class="divida">
            <h2>O que são Dívidas?</h2>
            <div class="flex">
                <div class="card5">
                    <p>É um compromisso de pagar uma quantia específica dentro de um prazo determinado. Quando o prazo é ultrapassado, ocorre inadimplência, restrição de crédito e outros problemas.</p>
                </div>
                <div class="card6">
                    <h3>Dicas para sair das dívidas</h3>
                    <ul>
                        <li>Saiba o valor total das dívidas.</li>
                        <li>Controle seus gastos.</li>
                        <li>Crie um plano de ação.</li>
                        <li>Troque dívidas caras por opções com juros menores.</li>
                    </ul>
                </div>
            </div>
            <div class="video-container">
                <iframe src="https://www.youtube.com/embed/KuRZucr-YLE" title="Como sair das dívidas" allowfullscreen></iframe>
            </div>
        </section>

        <!--JUROS-->
        <section class="juro">
            <h2>Juros são um problema?</h2>
            <div class="card7">
                <p>Juros são o custo do dinheiro emprestado ou o rendimento de um investimento. Eles podem ser usados a favor ou contra você — depende de como são aplicados.</p>
            </div>
            <div class="video-container">
                <iframe src="https://www.youtube.com/embed/aZcETuhXxPw" title="Juros Simples" allowfullscreen></iframe>
                <iframe src="https://www.youtube.com/embed/X652ApXFTJA" title="Juros Compostos" allowfullscreen></iframe>
            </div>
        </section>

        <!--INVESTIMENTOS-->
        <section class="investimento">
            <h2>Investir leva a algum lugar?</h2>
            <div class="flex">
                <div class="card8">
                <p>Investimento é aplicar recursos com o objetivo de obter retorno no futuro. Muitas escolhas dependem de prazo, risco e objetivo.</p>
            </div>
            <div class="card9">
                <h3>Objetivos</h3>
                <ul>
                    <li>Acumular riqueza</li>
                    <li>Proteger da inflação</li>
                    <li>Alcançar metas de vida</li>
                    <li>Fazer um negócio prosperar</li>
                </ul>
            </div>
            </div>
            <div class="card10">
                <h3>Exemplos</h3>
                <ul>
                    <li>Poupança, Tesouro Direto, fundos e ações</li>
                    <li>Investimento em infraestrutura de um negócio</li>
                    <li>Investir em educação pessoal</li>
                </ul>
            </div>
            <div class="video-container">
                <iframe src="https://www.youtube.com/embed/zAJgVIOw6KU" title="Como investir" allowfullscreen></iframe>
            </div>
        </section>

        <section class="imagem2-content">
            <img src="img/benjamin-franklin.AVIF" alt="Benjamin Franklin">
            <div class="texto">
                <p>"INVESTIR EM CONHECIMENTO RENDE OS MELHORES JUROS"</p>
                <p>- Benjamin Franklin</p>
            </div>
        </section>
    </main>

    <p id="footer">Projeto de Desenvolvimento de Sistemas - 2025 - SENAI</p>

<script>
  const toggle = document.querySelector(".menu-toggle");
  const menu = document.querySelector(".menu");
  if (toggle) {
    toggle.addEventListener("click", () => {
      menu.classList.toggle("show");
    });
  }
</script>

</body>
</html>
