<?php
include("./conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome  = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    $sql  = "INSERT INTO usuarios (nome_usuarios, email_usuarios, senha_usuarios) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nome, $email, $senhaHash);

    if ($stmt->execute()) {
        echo "<script>alert('Usuário cadastrado com sucesso!'); window.location.href='cadastro.php';</script>";
        header("Location: login.php");
    } else {
        echo "Erro: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="esquerda1">
            <img src="img/perfil.png" alt="Logo">
            <h1>Matemática<br>Financeira</h1>
        </div>
        <div class="direita1" id="container">
            <h2>Cadastro</h2>
            <form action="" method="post">
                <label for="nome">Nome:</label>
                <input type="text" name="nome" required>

                <label for="email">Email:</label>
                <input type="email" name="email" required>

                <label for="senha">Senha:</label>
                <input type="password" name="senha" required>

                <button type="submit">Cadastrar</button>

                <p class="login">Já fez login? <a href="login.php">Logar</a></p>
                <p class="login"><a href="index.php">< Voltar</a></p>
            </form>
        </div>
    </div>
</body>
</html>