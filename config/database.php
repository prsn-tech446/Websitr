<?php

class Database {


    private $host = "localhost";        
    private $db_name = "prashanna";  
    private $username = "root";         
    private $password = "";         


    public $conn;

    public function getConnection() {

        try {


            $this->conn = new PDO(
                "mysql:host=$this->host;dbname=$this->prashanna", 
                $this->username,   
                $this->password    
            );

            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            
            $this->conn->exec("SET NAMES utf8");

        } catch (PDOException $exception) {

            echo "Connection error: " . $exception->getMessage();
        }

      
        return $this->conn;
    }
}
?>
