<?php
namespace App\Core;
use PDO;

class Conexion{

    protected $db_host = DB_HOST;
    protected $db_user = DB_USER;
    protected $db_pass = DB_PASS;
    protected $db_name = DB_NAME;

    protected $connect;

    function connection(){
        try{
            $pdo = "mysql:dbname={$this->db_name};host={$this->db_host}";
            $opt = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES => false
            ];

            $this->connect = new PDO($pdo, $this->db_user, $this->db_pass, $opt);
            // print_r($this->connect); // Opcional, solo debug

            return $this->connect;

        } catch(PDOException $e){
            echo "Error: {$e->getMessage()} <br>";
            echo "Error en la línea: {$e->getLine()}";
            exit;
        }
    }

    function allUsers(){
        $sql = "SELECT * FROM users";
        $query = $this->connection()->prepare($sql); 
        $query->execute();
        $rows = $query->fetchAll(PDO::FETCH_ASSOC); 
        return $rows; 
    }

    function create($data){
        $sql = "INSERT INTO users (username, password) VALUES (:username, :password)";
        $query = $this->connection()->prepare($sql);

        $query->bindParam(":username", $data["username"]);
        $query->bindParam(":password", $data["password"]);
        $query->execute();

        $user_id = $this->connect->lastInsertId();
        return $user_id;
    }

    function findByUsername($username){
        $sql = "SELECT * FROM users WHERE username = :username";
        $query = $this->connection()->prepare($sql);

        $query->bindParam(":username", $username);
        $query->execute();

        $row = $query->fetch(PDO::FETCH_ASSOC); 
        return $row;
    }
}
?>