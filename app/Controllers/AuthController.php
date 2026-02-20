<?php

    namespace App\Controllers;

    use App\Models\User;
    use App\Traits\{Request, Response, AuthJwt};

    class AuthController{

        use Request, Response, AuthJwt;

        function register(){

            $user = new User;
            $req = $this->body();

            $req["password"] = $user->passHash($req["password"]);

            $userSaved = $user->create($req);
            return $this->json($userSaved);
        }

        function login(){
            $user = new User;
            $req = $this->body();

            $username = $user->findByUsername($req["username"]);

            if(!$user->verifyHash($req["password"], $username["password"])){
                return "Las contraseñas no coinciden";
            }

            $token = $this->generateToken($username["id"], $username["username"]);
            $this->headerSend($username, 200, ["auth-token" => $token]);
            return $this->json(["message" => "Usuario logueado"]);
        }
    }
?>