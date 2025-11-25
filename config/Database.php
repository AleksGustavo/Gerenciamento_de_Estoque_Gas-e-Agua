<?php


class Database {
    
    private $host = "localhost";
    private $port = 3307; 
    private $db_name = "gaseagua_db";
    private $username = "root"; 
    private $password = "";     
    public $conn;

    /**
     * Obtém a conexão com o banco de dados.
     * @return PDO|null Objeto de conexão PDO ou null em caso de erro.
     */
    public function getConnection() {
        $this->conn = null;
        
        
        $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db_name};charset=utf8mb4";
        
        
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,   
            PDO::ATTR_EMULATE_PREPARES => false,               
        ];

        try {
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
           
        } catch (\PDOException $exception) {
            
            echo "Erro crítico: Falha na conexão PDO com o banco de dados. Detalhes: " . $exception->getMessage();
            exit; 
        }

        return $this->conn;
    }
}
?>