<?php


require_once '../controllers/AuthController.php';

// get the request route
$route = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// trim the route on segments
$segments = explode('/', trim($route, '/'));

// search the correct endpoint on the route
switch ($segments[0]) {
    case 'auth':
        switch ($method) {
            case 'POST':
                if (isset($segments[1]) && $segments[1] === 'login') {
                    echo AuthController::login();
                } else if(isset($segments[1]) && $segments[1] === 'register') {
                    echo AuthController::register();
                }else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Endpoint not found']);
                }
                break;
            case 'GET':
                 if (isset($segments[1]) && $segments[1] === 'logout') {
                    echo AuthController::logout();
                }else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Endpoint not found']);
                }
                break;
            default:
                http_response_code(405);
                echo json_encode(['error' => 'Method doesn\'t allowed']);
                break;
        }
        break;

    case 'users':
        switch ($method) {
            case 'GET':
                switch( $segments[1] ) {
                    case 'get_all':
                    break;
                    case 'get_by_id':
                    break;
                }
                break;
            // another methods to UserController (POST, PUT, DELETE)
            default:
                http_response_code(405);
                echo json_encode(['error' => 'Method not allowed']);
                break;
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Route not found']);
        break;
}