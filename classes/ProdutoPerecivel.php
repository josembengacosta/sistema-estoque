<?php
require_once 'Produto.php';

class ProdutoPerecivel extends Produto {
    private $dataValidade;
    
    public function __construct($id = null, $nome, $quantidade, $preco, $dataValidade) {
        parent::__construct($id, $nome, $quantidade, $preco);
        $this->dataValidade = $dataValidade;
    }
    
    public function getDataValidade() {
        return $this->dataValidade;
    }
    
    public function setDataValidade($dataValidade) {
        $this->dataValidade = $dataValidade;
    }
    
    public function verificarValidade() {
        if (!$this->dataValidade) {
            return true; // Sem data definida
        }
        
        $hoje = new DateTime();
        $validade = new DateTime($this->dataValidade);
        
        return $validade >= $hoje;
    }
    
    public function diasParaVencer() {
        if (!$this->dataValidade) {
            return null;
        }
        
        $hoje = new DateTime();
        $validade = new DateTime($this->dataValidade);
        $intervalo = $hoje->diff($validade);
        
        return $intervalo->invert ? -$intervalo->days : $intervalo->days;
    }
    
    public function estaProximoVencer($diasLimite = 7) {
        $dias = $this->diasParaVencer();
        return $dias !== null && $dias >= 0 && $dias <= $diasLimite;
    }
}
?>