<?php
// classes/Venda.php
include_once 'Estoque.php'; // Inclui o Estoque para dar baixa

class Venda {
    private $conn;
    private $table_vendas = "vendas";
    private $table_itens = "itens_venda";
    private $estoque;

    public $valor_total;
    public $itens; // Array de itens vendidos

    public function __construct($db){
        $this->conn = $db;
        $this->estoque = new Estoque($db);
    }

    /**
     * Registra a venda completa (cabeçalho, itens e baixa no estoque)
     * Usa transação para garantir atomicidade.
     * @return bool
     */
    public function registrarVenda() {
        // Inicia uma transação para garantir que tudo seja salvo ou nada seja salvo
        $this->conn->beginTransaction();
        
        try {
            // 1. REGISTRAR CABEÇALHO DA VENDA
            $query_venda = "INSERT INTO " . $this->table_vendas . " SET valor_total=:valor_total";
            $stmt_venda = $this->conn->prepare($query_venda);
            $stmt_venda->bindParam(":valor_total", $this->valor_total);

            if (!$stmt_venda->execute()) {
                $this->conn->rollBack();
                return false;
            }

            $venda_id = $this->conn->lastInsertId();

            // 2. REGISTRAR ITENS E DAR BAIXA NO ESTOQUE
            foreach ($this->itens as $item) {
                // Sanitização e validação básica
                if (!isset($item['produto_id']) || !isset($item['quantidade']) || !isset($item['preco_unitario'])) {
                    $this->conn->rollBack();
                    return false; // Item mal formado
                }

                $produto_id = (int) $item['produto_id'];
                $quantidade = (int) $item['quantidade'];
                // Converte string com vírgula para float com ponto
                $preco_unitario = (float) str_replace(',', '.', $item['preco_unitario']);
                $subtotal = $quantidade * $preco_unitario;

                // A. Registrar o item na tabela itens_venda
                $query_item = "INSERT INTO " . $this->table_itens . " 
                               SET venda_id=:venda_id, produto_id=:produto_id, quantidade=:quantidade, 
                               preco_unitario=:preco_unitario, subtotal=:subtotal";
                
                $stmt_item = $this->conn->prepare($query_item);
                $stmt_item->bindParam(":venda_id", $venda_id);
                $stmt_item->bindParam(":produto_id", $produto_id);
                $stmt_item->bindParam(":quantidade", $quantidade);
                $stmt_item->bindParam(":preco_unitario", $preco_unitario);
                $stmt_item->bindParam(":subtotal", $subtotal);

                if (!$stmt_item->execute()) {
                    $this->conn->rollBack();
                    return false; // Erro ao salvar item
                }

                // B. Dar baixa no Estoque (SAÍDA)
                $this->estoque->produto_id = $produto_id;
                $this->estoque->tipo_movimentacao = 'SAIDA';
                $this->estoque->quantidade = $quantidade;
                
                // O método registrarMovimentacao já verifica se há saldo!
                if (!$this->estoque->registrarMovimentacao()) {
                    // Falhou, provavelmente saldo insuficiente
                    $this->conn->rollBack();
                    return false; 
                }
            }

            // 3. SE TUDO DEU CERTO, CONFIRMA (COMMIT)
            $this->conn->commit();
            return true;

        } catch (Exception $e) {
            // Qualquer exceção (ex: erro de PDO)
            $this->conn->rollBack();
            // Para debug: echo "Erro de Transação: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Lista o cabeçalho de todas as vendas
     * @return PDOStatement
     */
    public function listarVendas() {
        // 🚨 CORREÇÃO: A query SQL precisa estar entre aspas duplas/simples
        $query = "SELECT 
                    v.id, 
                    v.data_venda, 
                    v.valor_total 
                  FROM " . $this->table_vendas . " v
                  ORDER BY v.data_venda DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }

    /**
     * Busca os itens detalhados de uma venda específica
     * @param int $venda_id ID da venda
     * @return PDOStatement
     */
    public function getItensVenda($venda_id) {
        $query = "SELECT 
                    iv.quantidade, 
                    iv.preco_unitario, 
                    iv.subtotal,
                    p.nome AS produto_nome
                  FROM " . $this->table_itens . " iv
                  LEFT JOIN produtos p ON iv.produto_id = p.id
                  WHERE iv.venda_id = :venda_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":venda_id", $venda_id);
        $stmt->execute();
        
        return $stmt;
    }
}
?>