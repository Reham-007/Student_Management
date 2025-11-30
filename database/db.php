<?php
class Database {
    
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname   = "crud";
    public $conn;

    
    public function __construct() {
        try {
            // Create PDO connection
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",
                $this->user,
                $this->pass
            );

            // Set PDO options
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            
            

        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
}
?>
