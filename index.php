<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Apresentação</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
        padding: 20px;
        background: linear-gradient(to bottom, #CFA4E7, #B594CD, #5F4778);
    }
    .navbar {
      text-align: center;
      background-color: #B3ADE7;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 -7px 5px rgba(0,0,0,0.1);
      position: relative;
    }

    .navbar h1 {
      font-family: 'Poppins', sans-serif;
      color: #664d68;
      margin: 0 0 10px 0;
      font-size: 24px;
    }

    .navbar-bottom {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 15px;
      flex-wrap: wrap;
    }

    .navbar-bottom img {
      width: 50px;
      height: auto;
    }

    .menu {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }

    .menu a {
      text-decoration: none;
      color: #664d68;
      font-weight: bold;
      font-family: 'Poppins', sans-serif;
      font-size: 14px;
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .menu a:hover {
      transform: scale(1.05);
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    /* Botão Hamburguer */
    .hamburger {
      display: none;
      flex-direction: column;
      cursor: pointer;
      position: absolute;
      top: 15px;
      right: 15px;
    }

    .hamburger span {
      height: 3px;
      width: 22px;
      background: #664d68;
      margin: 4px 0;
      border-radius: 3px;
      transition: 0.3s;
    }

    /* Responsividade */
    @media (max-width: 768px) {
      .navbar h1 {
        font-size: 18px;
      }
      .navbar-bottom img {
        width: 40px;
      }
      .menu {
        display: none;
        flex-direction: column;
        gap: 8px;
        margin-top: 8px;
      }
      .menu a {
        font-size: 13px;
        padding: 6px;
      }
      .menu.active {
        display: flex;
      }
      .hamburger {
        display: flex;
      }
    }

    h2 {
      font-family: 'Poppins', sans-serif;
      font-size: 22px;
      text-align: center;
      color: #000000;
      margin-top: 20px;
    }

    .card {
      font-family: 'Poppins', sans-serif;
      background-color: #CFA4E7;
      border-radius: 12px;
      padding: 15px;
      max-width: 400px;
      margin: 20px auto;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .card:hover {
      transform: scale(1.03);
      box-shadow: 0 4px 10px rgba(0,0,0,0.2); 
    }
    .card ul {
      display: flex;
      gap: 20px;
      list-style: none;
      padding: 0;
      margin: 0;
      flex-wrap: wrap;
      justify-content: center;
    }

    .card li {
      text-align: center;
      font-size: 14px;
    }

    .card img {
      display: block;
      margin: 8px auto 0;
      border-radius: 8px;   
      width: 150px;
      height: auto;
    }

    p {
      background-color: #5F4778;
      padding: 12px;        
      font-size: 14px;
      color: #ffffff;
      text-align: center;
      position: fixed;        
      bottom: 0;              
      left: 0;
      width: 100%;            
      margin: 0;
    }
  </style>
</head>
<body>
  <header> 
    <nav class="navbar">
      <h1>Matemática Financeira</h1>
      <div class="hamburger" onclick="toggleMenu()">
        <span></span>
        <span></span>
        <span></span>
      </div>
      <div class="navbar-bottom">
        <img src="img/perfil.png" alt="Logo">
        <div class="menu" id="menu">
          <a href="index.php">Home</a>
          <a href="conceito.php">O que é?</a>
          <a href="gerenciador/gerenciador_despesas.php">Gerenciador de despesas</a>
          <a href="gerenciador/gerenciador_ganhos.php">Gerenciador de Ganhos</a>
          <a href="simulador/simulador.php">Simulador</a>
          <?php if (!empty($_SESSION['id'])): ?>
               <span style="margin-left:8px; color:#664d68;">Olá, <?= htmlspecialchars($_SESSION['nome'] ?? ''); ?></span>
               <a href="logout.php">Sair</a>
            <?php else: ?>
               <a href="cadastro.php">Cadastro</a>
               <a href="login.php">Login</a>
            <?php endif; ?>
        </div>
      </div>
    </nav>
  </header>

  <h2> DESENVOLVEDORAS: </h2>
  <div class="card">
    <ul>
      <li>
        Jamile de Oliveira Franquilim
        <img src="img/foto da jamile.jpg" alt="Foto da Jamile">
      </li>
      <li>
        Geovanna Kaori Shimada
        <img src="img/foto da geovanna.jpeg" alt="Foto da Geovanna">
      </li>
    </ul>
  </div>
    
  <p> Projeto de Desenvolvimento de Sistemas - 2025 - SENAI </p>

  <script>
    function toggleMenu() {
      document.getElementById("menu").classList.toggle("active");
    }
  </script>
</body>
</html>
