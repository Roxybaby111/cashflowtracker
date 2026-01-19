<?php
class DBconnect {
    private $host = "localhost";
    private $db_name = "Mama_saheed";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getconnection() {
        $this->conn = null;
        try{
            $this->conn = new PDO(
                "mysql:host={$this-> host};dbname={$this->db_name}",
                $this->username,
                $this->password

            );
            $this->conn->setAttribute(PDO:: ATTRR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        }catch (PDOException $e){
            echo "connection error here!!: " . $e->getMessage();
        }
        return $this->conn;
    }
}