<?php
abstract class Produto {
    protected $id;
    protected $nome;
    protected $quantidade;
    protected $preco;
    protected $dataCadastro;
    
    public function __construct($id = null, $nome, $quantidade, $preco) {
        $this->id = $id;
        $this->nome = $this->sanitizar($nome);
        $this->quantidade = (int)$quantidade;
        $this->preco = (float)$preco;
    }
    
    protected function sanitizar($dado) {
        return htmlspecialchars(strip_tags(trim($dado)));
    }
    
    // Getters
    public function getId() { return $this->id; }
    public function getNome() { return $this->nome; }
    public function getQuantidade() { return $this->quantidade; }
    public function getPreco() { return $this->preco; }
    public function getDataCadastro() { return $this->dataCadastro; }
    
    // Setters com validação
    public function setNome($nome) { $this->nome = $this->sanitizar($nome); }
    public function setQuantidade($quantidade) { $this->quantidade = (int)$quantidade; }
    public function setPreco($preco) { $this->preco = (float)$preco; }
    
    // Método abstrato
    abstract public function verificarValidade();
    
    // Métodos comuns
    public function calcularValorTotal() {
        return $this->quantidade * $this->preco;
    }
    
    public function estoqueBaixo($limite = 5) {
        return $this->quantidade <= $limite;
    }
}
?>