<?php
// classes/Produto.php

class Produto {
    private $conn;
    private $table_name = "produtos";

    // Atributos do objeto
    public $id;
    public $nome;
    public $unidade_medida;
    public $preco_venda;
    public $descricao;
    public $ativo;
    public $data_cadastro;

    public function __construct($db){
        $this->conn = $db;
    }

    // Método para listar todos os produtos
    public function listar(){
        $query = "SELECT id, nome, unidade_medida, preco_venda, descricao, ativo, data_cadastro
                  FROM " . $this->table_name . "
                  ORDER BY nome ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    // Método para buscar um único produto por ID
    public function buscarPorId(){
        $query = "SELECT id, nome, unidade_medida, preco_venda, descricao, ativo
                  FROM " . $this->table_name . "
                  WHERE id = ? LIMIT 0,1";

        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row){
            // Popula os atributos com os valores encontrados
            $this->nome = $row['nome'];
            $this->unidade_medida = $row['unidade_medida'];
            $this->preco_venda = $row['preco_venda'];
            $this->descricao = $row['descricao'];
            $this->ativo = $row['ativo'];
            return true;
        }
        return false;
    }

    // Método para cadastrar um novo produto (Corrigido)
    public function cadastrar(){
        $query = "INSERT INTO " . $this->table_name . "
                  SET nome=:nome, unidade_medida=:unidade_medida, preco_venda=:preco_venda, descricao=:descricao, ativo=:ativo";

        $stmt = $this->conn->prepare($query);

        // Limpeza de dados (Sanitização)
        $this->nome=htmlspecialchars(strip_tags($this->nome));
        $this->unidade_medida=htmlspecialchars(strip_tags($this->unidade_medida));
        $this->preco_venda=htmlspecialchars(strip_tags($this->preco_venda));
        $this->descricao=htmlspecialchars(strip_tags($this->descricao));

        // Bind dos valores
        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":unidade_medida", $this->unidade_medida);
        $stmt->bindParam(":preco_venda", $this->preco_venda);
        $stmt->bindParam(":descricao", $this->descricao);
        $stmt->bindParam(":ativo", $this->ativo);

        try {
            $stmt->execute();
            $this->id = $this->conn->lastInsertId();
            return true;
        } catch (PDOException $e) {
            // Captura o erro de violação de unicidade (código 23000)
            if ($e->getCode() === '23000' && strpos($e->getMessage(), '1062 Duplicate entry') !== false) {
                // Retorna uma string específica que o produto_cadastrar.php pode tratar
                return "duplicate_name"; 
            }
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }

    // Método para atualizar um produto existente
    public function atualizar(){
        $query = "UPDATE " . $this->table_name . "
                  SET nome=:nome, unidade_medida=:unidade_medida, preco_venda=:preco_venda, descricao=:descricao, ativo=:ativo
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Limpeza de dados (Sanitização)
        $this->nome=htmlspecialchars(strip_tags($this->nome));
        $this->unidade_medida=htmlspecialchars(strip_tags($this->unidade_medida));
        $this->preco_venda=htmlspecialchars(strip_tags($this->preco_venda));
        $this->descricao=htmlspecialchars(strip_tags($this->descricao));
        $this->id=htmlspecialchars(strip_tags($this->id));
        
        // Bind dos valores
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":unidade_medida", $this->unidade_medida);
        $stmt->bindParam(":preco_venda", $this->preco_venda);
        $stmt->bindParam(":descricao", $this->descricao);
        $stmt->bindParam(":ativo", $this->ativo);

        try {
            return $stmt->execute();
        } catch (PDOException $e) {
             // Captura o erro de violação de unicidade (código 23000)
            if ($e->getCode() === '23000' && strpos($e->getMessage(), '1062 Duplicate entry') !== false) {
                // Se for uma atualização que tenta duplicar um nome já existente (fora o próprio ID), retorna erro
                return "duplicate_name"; 
            }
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }

    // Método para excluir um produto
    public function excluir(){
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);

        $this->id=htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()){
            return true;
        }

        return false;
    }
}
?>