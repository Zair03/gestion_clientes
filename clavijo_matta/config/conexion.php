<?php
class Database{
    private $host = 'localhost';
    private $dbname = 'bdprueba';
    private $user = 'root';
    private $pass = '';
    private $conn = null;
    
    public function connect(){
        try {
            $this->conn = new PDO('mysql:host='.$this->host.';dbname='.$this->dbname,
                $this->user, $this->pass, array(PDO::ATTR_PERSISTENT => true));
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec('set names utf8');
        } catch (PDOException $e) {
            echo 'Error de conexión: '.$e->getMessage();
        }
        return $this->conn;
    }
}
?>