<?php


class AuthController {
    public function login($email, $password, $secret) 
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

    public function register($fullname, $email, $password, $secret) 
    {
        $user = new User($fullname, $email, $password, 'user');
        $token = Helpers::create_jwt_header($user);

        http_response_code(201);
        return json_encode(['user' => ['fullname' => $user->fullname, 'email' => $user->email], 'token' => $token]);
    }

    public function logout() {}

}