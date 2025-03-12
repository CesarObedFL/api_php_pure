<?php


class UserController {

    public function create() 
    {
        $data = json_decode(file_get_contents('php://input'), true);

        // user data
        if (!isset($data['fullname']) || !isset($data['email']) || !isset($data['password']) || !isset($data['role'])) {
            http_response_code(400);
            return json_encode(['error' => 'Incomplete user data']);
        }

        // validating email
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            return json_encode(['error' => 'Invalid email format']);
        }

        $user = new User($data['fullname'], $data['email'], $data['password'], $data['role']);
        $user->save();

        http_response_code(201);
        return json_encode(['message' => 'User created successfully!', 'user' => $user]);
    }

    public function read() {}

    public function update() {}

    public function delete() {}

}