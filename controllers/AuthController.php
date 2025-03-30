<?php

require_once $_SERVER['DOCUMENT_ROOT'].'/models/User.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/helpers/Helpers.php';

class AuthController {
    public static function login($email, $password, $secret) 
    {
        $user = User::find($email);

        // Unauthorized
        if ( !$user || !password_verify($password, $user->password) ) {
            http_response_code(401); 
            return json_encode(['error' => 'Invalid credentials!...']); 
        }

        $token = Helpers::create_jwt_header($user);

        http_response_code(200);
        return json_encode(['token' => $token]);
    }

    public static function register($fullname, $email, $password, $secret) 
    {
        $user = new User($fullname, $email, $password, 'user');
        $token = Helpers::create_jwt_header($user);

        http_response_code(201);
        return json_encode(['user' => ['fullname' => $user->fullname, 'email' => $user->email], 'token' => $token]);
    }

    public static function logout() 
    {
        $headers = getallheaders();
        $jwt = $headers['Authorization'] ?? null;

        if (!$jwt) {
            http_response_code(401);
            return json_encode(['error' => 'JWT not provided']);
        }

        $jwt = str_replace('Bearer ', '', $jwt);

        try {
            //Aquí implementar la lógica de deslogueo, invalidación en la base de datos.

            http_response_code(200);
            return json_encode(['message' => 'Success logout!...']);

        } catch (Exception $e) {
            http_response_code(401);
            return json_encode(['error' => 'Invalid JWT: ' . $e->getMessage()]);
        }
    }

}