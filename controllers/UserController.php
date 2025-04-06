<?php


require_once $_SERVER['DOCUMENT_ROOT'].'/models/User.php';

class UserController {

    public static function create() 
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

    public static function read($user_id) 
    {
        if ( !User::is_admin($user_id) ) {
            http_response_code(403); 
            echo json_encode(['error' => 'Forbidden 403: You aren\'t allowed to this resource' ]);
            return;
        }

        $users = User::get_all();

        if (!$users) {
            http_response_code(404); // Not Found
            echo json_encode(['error' => 'Not Found: users not found']);
            return;
        }

        http_response_code(200);
        echo json_encode([ 'users' => $users ]);
    }

    public static function update($user_id, $new_data) {
        $user = User::get_user_by_id($user_id);

        if (!$user) {
            http_response_code(404);
            echo json_encode(['error' => 'User not found']);
            return;
        }

        $user->update($new_data);

        http_response_code(200);
        echo json_encode(['message' => 'User updated successfully!...']);

    }

    public static function delete($user_id) {
        if ( User::delete('users', $user_id) ) {
            http_response_code(200);
            echo json_encode(['message' => 'User deleted successfully!...']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'User not found']);
        }
    }

}