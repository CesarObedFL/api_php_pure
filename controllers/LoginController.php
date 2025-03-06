<?php


class LoginController {
    public function login() {}

    public function register($fullname, $email, $password, $secret) 
    {
        $user = new User($fullname, $email, $password, 'user');
        $token = Helpers::create_header($user);

        http_response_code(201);
        return json_encode(['user' => ['fullname' => $user->fullname, 'email' => $user->email], 'token' => $token]);
    }

    public function logout() {}

}