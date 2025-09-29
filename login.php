<?php
include("./conexao.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT id_usuarios, nome_usuarios, senha_usuarios FROM usuarios WHERE email_usuarios = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();

        if (password_verify($senha, $usuario['senha_usuarios'])) {
            $_SESSION['id']   = $usuario['id_usuarios'];
            $_SESSION['nome'] = $usuario['nome_usuarios'];
            header("Location: index.php");
            exit();
        } else {
            echo "<script>alert('Senha incorreta!'); window.location.href='login.php';</script>";
        }
    } else {
        echo "<script>alert('Usuário não encontrado!'); window.location.href='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container" id="container">
        <div class="esqueda">
            <h2>Login</h2>
            <form action="" method="post">
                <label for="email">Email: </label>
                <input type="email" name="email" required>

                <label for="senha">Senha: </label>
                <input type="password" name="senha" required>

                <button type="submit">Entrar</button>

                <p class="login">Não fez cadastro? <a href="cadastro.php">Cadastre-se</a></p>
                <p class="login"><a href="index.php">< Voltar</a></p>
            </form>
        </div>
        <div class="direita">
            <img src="img/perfil.png" alt="Logo">
            <h1>Matemática <br>Financeira</h1>
        </div>
    </div>
</body>
</html>