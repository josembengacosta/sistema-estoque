<?php
session_start();
require_once './includes/funcoes.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: home');
    exit();
}

$id = (int)$_GET['id'];

// Verificar se o produto existe
$produto = $estoque->buscarPorId($id);

if ($produto && $estoque->excluirProduto($id)) {
    $_SESSION['mensagem'] = 'Produto excluído com sucesso!';
} else {
    $_SESSION['mensagem'] = 'Erro ao excluir produto ou produto não encontrado.';
}

header('Location: home');
exit();
