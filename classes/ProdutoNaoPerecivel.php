<?php
require_once 'Produto.php';

class ProdutoNaoPerecivel extends Produto {
    public function __construct($id = null, $nome, $quantidade, $preco) {
        parent::__construct($id, $nome, $quantidade, $preco);
    }
    
    public function verificarValidade() {
        // Produtos não perecíveis sempre estão válidos
        return true;
    }
}
?>