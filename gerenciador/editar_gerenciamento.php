<?php
session_start();
require_once __DIR__ . '/../conexao.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : '';

if (!$id || !in_array($tipo, ['despesa', 'ganho'])) {
    die("Parâmetros inválidos.");
}

// Define a tabela correta
$tabela = $tipo === 'despesa' ? 'despesas' : 'ganhos';

// Busca registro no banco
$sql = "SELECT * FROM $tabela WHERE id = $id";
$result = $conexao->query($sql);

if (!$result || $result->num_rows === 0) {
    die("Registro não encontrado.");
}

$registro = $result->fetch_assoc();

// Se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoria = $conexao->real_escape_string($_POST['categoria']);
    $data = $conexao->real_escape_string($_POST['data']);
    $descricao = $conexao->real_escape_string($_POST['descricao']);
    $valor = floatval($_POST['valor']);

    $update = "UPDATE $tabela 
               SET categoria='$categoria', data='$data', descricao='$descricao', valor=$valor 
               WHERE id=$id";

    if ($conexao->query($update) === TRUE) {
        header("Location: gerenciador_" . ($tipo === 'despesa' ? "despesas" : "ganhos") . ".php?editado=1");
        exit;
    } else {
        echo "Erro ao atualizar: " . $conexao->error;
    }
}

$conexao->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar <?php echo ucfirst($tipo); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        .form-container {
            max-width: 450px;
            margin: 60px auto;
            padding: 25px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        h1 {
            text-align: center;
            color: #4b2e7c;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #333;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #aaa;
            font-size: 14px;
        }
        textarea {
            resize: vertical;
        }
        button {
            margin-top: 20px;
            padding: 12px;
            width: 100%;
            border: none;
            background: #5F4778;
            color: #fff;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: .3s;
        }
        button:hover {
            background: #3e2f55;
            transform: scale(1.02);
        }
    </style>
</head>
<body>

<div class="form-container">
    <h1>Editar <?php echo ucfirst($tipo); ?></h1>

    <form method="POST">
        <label for="categoria">Categoria:</label>
        <?php if ($tipo === 'despesa'): ?>
            <select name="categoria" id="categoria" required>
                <?php
                $categorias = ['Mercado','Contas','Alimentação','Transporte','Saúde','Lazer','Outros'];
                foreach ($categorias as $cat) {
                    $selected = ($registro['categoria'] == $cat) ? 'selected' : '';
                    echo "<option value=\"$cat\" $selected>$cat</option>";
                }
                ?>
            </select>
        <?php else: ?>
            <input type="text" name="categoria" id="categoria" 
                   value="<?php echo htmlspecialchars($registro['categoria']); ?>" required>
        <?php endif; ?>

        <label for="data">Data:</label>
        <input type="date" name="data" id="data" 
               value="<?php echo $registro['data']; ?>" required>

        <label for="descricao">Descrição:</label>
        <textarea name="descricao" id="descricao" rows="3"><?php echo htmlspecialchars($registro['descricao']); ?></textarea>

        <label for="valor">Valor:</label>
        <input type="number" step="0.01" name="valor" id="valor" 
               value="<?php echo $registro['valor']; ?>" required>

        <button type="submit">Salvar Alterações</button>
    </form>
</div>

</body>
</html>
