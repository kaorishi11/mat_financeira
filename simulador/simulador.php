<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simulador</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Poppins', sans-serif;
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
      margin-bottom: 14px;
    }
    .navbar-bottom {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 20px;
      position: relative;
    }
    .navbar-bottom img {
      width: 60px;
      height: auto;
      border-radius: 8px;
    }
    .navbar-bottom .menu {
      display: flex;
      gap: 15px;
    }
    .navbar-bottom .menu a,
    .navbar-bottom .menu span {
      text-decoration: none;
      color: #664d68;
      font-weight: 700;
      transition: transform .2s;
    }
    .navbar-bottom .menu a:hover {
      transform: scale(1.06);
    }
    .menu-toggle {
      display: none;
      background: none;
      border: none;
      font-size: 26px;
      cursor: pointer;
      color: #664d68;
    }
    div h1 {
      text-align: center;
      margin: 60px auto 40px;
      background-color: #5F4778;
      padding: 15px;
      border-radius: 10px;
      width: 50%;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      color: #fff;
    }
    main {
      display: flex;
      align-items: stretch;
      justify-content: center;
      gap: 30px;
      margin-top: 20px;
      flex-wrap: wrap;
    }
    .card {
      background-color: #e0dff5;
      border-radius: 15px;
      padding: 25px;
      width: 45%;
      min-width: 320px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
      transition: transform .3s, box-shadow .3s;
      text-align: left;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 20px rgba(0,0,0,0.25);
    }
    .card h3 {
      text-align: center;
      font-size: 26px;
      margin-bottom: 15px;
      color: #4b2e7c;
    }
    .card ul {
      margin-bottom: 20px;
    }
    .card ul li {
      margin-left: 20px;
      margin-bottom: 10px;
      line-height: 1.4;
    }
    .card a {
      display: inline-block;
      text-align: center;
      background: #683a8a;
      color: #fff;
      font-weight: bold;
      text-decoration: none;
      padding: 12px 25px;
      border-radius: 25px;
      transition: background .3s, transform .2s;
    }
    .card a:hover {
      background: #B3ADE7;
      transform: scale(1.05);
    }
    #footer {
      background-color: #5F4778;
      padding: 15px;
      font-size: 16px;
      color: #fff;
      text-align: center;
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
    }
    @media (max-width: 768px) {
      #footer {
        position: relative;
        margin-top: 30px;
      }
    }
    @media (max-width: 768px) {
      body {
        margin: 20px;
        padding: 10px;
      }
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
      div h1 {
        width: 90%;
        font-size: 18px;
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
          <a href="../gerenciador/gerenciador_despesas.php">Gerenciador de despesas</a>
          <a href="../gerenciador/gerenciador_ganhos.php">Gerenciador de Ganhos</a>
          <a href="simulador.php">Simulador</a>
          <?php if (!empty($_SESSION['id'])): ?>
            <span>Olá, <?= htmlspecialchars($_SESSION['nome'] ?? ''); ?></span>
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
      <h1>Simulador</h1>
    </div>
    <main>
      <div class="card">
        <h3>Financiamento</h3>
        <ul>
          <li>Um financiamento é um contrato onde uma entidade (o financiador) empresta dinheiro a outra parte (o financiado) para que esta realize um investimento específico.</li>
          <li>Diferente de um empréstimo, os fundos de um financiamento devem ser usados no propósito acordado e não para fins gerais.</li>
        </ul>
        <a href="./financiamento.php" class="btn-simular">Simular</a>
      </div>
      <div class="card">
        <h3>Investimento</h3>
        <ul>
          <li>Um investimento é a aplicação de um recurso com o objetivo de obter um retorno futuro, seja financeiro, pessoal ou empresarial.</li>
          <li>A ideia é renunciar a algo hoje para receber mais no futuro, multiplicando o capital ou alcançando objetivos de vida.</li>
        </ul>
        <a href="./investimento.php" class="btn-simular">Simular</a>
      </div>
    </main>
  </section>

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
