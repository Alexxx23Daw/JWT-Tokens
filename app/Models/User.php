<?php
    namespace App\Models;
    use App\Core\Conexion;

    class User extends Conexion{

        function __construct(){

            return $this->connection();
        }

        function passHash(string $pass): string{

            return password_hash($pass, PASSWORD_DEFAULT);
        }

        function verifyHash(string $pass,string $passHash): string{
            
            return password_verify($pass, $passHash);
        }
    }
?>