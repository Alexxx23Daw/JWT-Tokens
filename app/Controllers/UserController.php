<?php
namespace App\Controllers;

use App\Models\User;
use App\Traits\{Request, Response, AuthJwt};

class UserController{

    use Request, Response, AuthJwt;

    public function all(){

    // Obtener todos los headers
    $headers = getallheaders();
    
    // Obtener el token
    $token = $headers['auth-token'] ?? null;

    if(!$token) return $this->json(["error" => "Usuario no autorizado"]);

    // Validar el token
    try {
        $validate = $this->validateToken($token);  
        $username = $validate->data->username;
        // print_r($username); // opcional, solo debug
    } catch (\Exception $e) {
        return $this->json(["error" => "Token inválido"]);
    }

    // Obtener todos los usuarios
    $user = new User;
    $userResult = $user->allUsers();

    return $this->json($userResult);
    }
}
?>