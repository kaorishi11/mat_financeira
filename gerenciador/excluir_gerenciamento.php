<?php
session_start();
require_once __DIR__ . '/../conexao.php';

$id = intval($_GET['id'] ?? 0);
$tipo = $_GET['tipo'] ?? '';

if (!$id || !in_array($tipo, ['despesa', 'ganho'])) {
    die("Parâmetros inválidos.");
}

$tabela = $tipo === 'despesa' ? 'despesas' : 'ganhos';
$sql = "DELETE FROM $tabela WHERE id = $id";

if ($conexao->query($sql)) {
    header("Location: gerenciador_" . ($tipo === 'despesa' ? 'despesas' : 'ganhos') . ".php?excluido=1");
    exit;
} else {
    echo "Erro ao excluir: " . $conexao->error;
}
