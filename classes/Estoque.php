<?php
// classes/Estoque.php

class Estoque {
    private $conn;
    private $table_name = "movimentacoes_estoque";

    // Atributos do objeto para registro de movimento
    public $id;
    public $produto_id;
    public $tipo_movimentacao; // ENUM('ENTRADA', 'SAIDA')
    public $quantidade;
    public $data_movimentacao;

    public function __construct($db){
        $this->conn = $db;
    }

    /**
     * Registra uma nova movimentação de estoque (Entrada ou Saída).
     * @return bool
     */
    public function registrarMovimentacao(){
        
        // Se for SAIDA, verifica o saldo ANTES de registrar a movimentação
        if ($this->tipo_movimentacao === 'SAIDA') {
            $saldo_atual = $this->calcularSaldoAtual($this->produto_id);
            if ($saldo_atual < $this->quantidade) {
                // Saldo insuficiente
                return false;
            }
        }

        $query = "INSERT INTO " . $this->table_name . "
                  SET produto_id=:produto_id, tipo_movimentacao=:tipo_movimentacao, quantidade=:quantidade";

        $stmt = $this->conn->prepare($query);

        // Limpeza de dados (Sanitização)
        $this->produto_id=htmlspecialchars(strip_tags($this->produto_id));
        $this->tipo_movimentacao=htmlspecialchars(strip_tags($this->tipo_movimentacao));
        $this->quantidade=htmlspecialchars(strip_tags($this->quantidade));

        // Bind dos valores
        $stmt->bindParam(":produto_id", $this->produto_id);
        $stmt->bindParam(":tipo_movimentacao", $this->tipo_movimentacao);
        $stmt->bindParam(":quantidade", $this->quantidade);

        if($stmt->execute()){
            return true;
        }

        return false;
    }

    /**
     * Calcula o saldo atual para um produto específico.
     * @param int $produto_id
     * @return int Saldo atual do produto.
     */
    public function calcularSaldoAtual($produto_id){
        $query = "SELECT
                    SUM(CASE WHEN tipo_movimentacao = 'ENTRADA' THEN quantidade ELSE 0 END) -
                    SUM(CASE WHEN tipo_movimentacao = 'SAIDA' THEN quantidade ELSE 0 END) AS saldo_atual
                  FROM " . $this->table_name . "
                  WHERE produto_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $produto_id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        // Retorna 0 se for NULL (nenhuma movimentação)
        return (int)$row['saldo_atual'];
    }

    /**
     * Lista o estoque atual de todos os produtos.
     * Calcula o saldo e junta com os dados do produto.
     * @return PDOStatement
     */
    public function listarEstoqueAtual(){
        $query = "SELECT
                    p.id AS produto_id,
                    p.nome AS produto_nome,
                    p.preco_venda,
                    SUM(CASE WHEN me.tipo_movimentacao = 'ENTRADA' THEN me.quantidade ELSE 0 END) -
                    SUM(CASE WHEN me.tipo_movimentacao = 'SAIDA' THEN me.quantidade ELSE 0 END) AS saldo_atual
                  FROM produtos p
                  LEFT JOIN " . $this->table_name . " me ON p.id = me.produto_id
                  WHERE p.ativo = 1 -- Apenas produtos ativos
                  GROUP BY p.id, p.nome, p.preco_venda
                  HAVING saldo_atual > 0 OR SUM(me.quantidade) IS NOT NULL -- Lista apenas quem tem histórico de estoque
                  ORDER BY p.nome ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }
}
?>