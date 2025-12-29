<?php
require_once 'conexao.php';
require_once 'classes/ProdutoPerecivel.php';
require_once 'classes/ProdutoNaoPerecivel.php';

class FuncoesEstoque {
    private $conn;
    
    public function __construct() {
        $this->conn = Conexao::getInstance();
    }
    
    // CRUD - CREATE
    public function cadastrarProduto($produto) {
        $sql = "INSERT INTO produtos (nome, tipo, quantidade, preco, data_validade) VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        $tipo = ($produto instanceof ProdutoPerecivel) ? 'perecivel' : 'nao_perecivel';
        $dataValidade = ($produto instanceof ProdutoPerecivel) ? $produto->getDataValidade() : null;
        
        $stmt->bind_param(
            "ssids",
            $produto->getNome(),
            $tipo,
            $produto->getQuantidade(),
            $produto->getPreco(),
            $dataValidade
        );
        
        return $stmt->execute();
    }
    
    // CRUD - READ (Todos)
    public function listarProdutos() {
        $sql = "SELECT * FROM produtos ORDER BY nome";
        $result = $this->conn->query($sql);
        
        $produtos = [];
        while ($row = $result->fetch_assoc()) {
            if ($row['tipo'] == 'perecivel') {
                $produto = new ProdutoPerecivel(
                    $row['id'],
                    $row['nome'],
                    $row['quantidade'],
                    $row['preco'],
                    $row['data_validade']
                );
            } else {
                $produto = new ProdutoNaoPerecivel(
                    $row['id'],
                    $row['nome'],
                    $row['quantidade'],
                    $row['preco']
                );
            }
            $produtos[] = $produto;
        }
        
        return $produtos;
    }
    
    // CRUD - READ (Por ID)
    public function buscarPorId($id) {
        $sql = "SELECT * FROM produtos WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            if ($row['tipo'] == 'perecivel') {
                return new ProdutoPerecivel(
                    $row['id'],
                    $row['nome'],
                    $row['quantidade'],
                    $row['preco'],
                    $row['data_validade']
                );
            } else {
                return new ProdutoNaoPerecivel(
                    $row['id'],
                    $row['nome'],
                    $row['quantidade'],
                    $row['preco']
                );
            }
        }
        
        return null;
    }
    
    // CRUD - UPDATE
    public function atualizarProduto($produto) {
        $sql = "UPDATE produtos SET nome = ?, quantidade = ?, preco = ?, data_validade = ? WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $dataValidade = ($produto instanceof ProdutoPerecivel) ? $produto->getDataValidade() : null;
        
        $stmt->bind_param(
            "sidsi",
            $produto->getNome(),
            $produto->getQuantidade(),
            $produto->getPreco(),
            $dataValidade,
            $produto->getId()
        );
        
        return $stmt->execute();
    }
    
    // CRUD - DELETE
    public function excluirProduto($id) {
        $sql = "DELETE FROM produtos WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    // RELATÓRIOS
    public function produtosVencidos() {
        $sql = "SELECT * FROM produtos WHERE tipo = 'perecivel' AND data_validade < CURDATE() ORDER BY data_validade";
        return $this->executarConsulta($sql);
    }
    
    public function produtosEstoqueBaixo($limite = 5) {
        $sql = "SELECT * FROM produtos WHERE quantidade <= ? ORDER BY quantidade";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $limite);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    public function produtosProximosVencer($dias = 7) {
        $sql = "SELECT * FROM produtos WHERE tipo = 'perecivel' AND data_validade BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY) ORDER BY data_validade";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $dias);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    private function executarConsulta($sql) {
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // ESTATÍSTICAS
    public function totalProdutos() {
        $sql = "SELECT COUNT(*) as total FROM produtos";
        $result = $this->conn->query($sql);
        $row = $result->fetch_assoc();
        return $row['total'];
    }
    
    public function valorTotalEstoque() {
        $sql = "SELECT SUM(quantidade * preco) as total FROM produtos";
        $result = $this->conn->query($sql);
        $row = $result->fetch_assoc();
        return $row['total'] ?: 0;
    }
}

// Instância global para uso nas páginas
$estoque = new FuncoesEstoque();
?>