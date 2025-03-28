<?php


class Helpers {

    /**
     * redirect function
     * 
     * @param String with the url to redirect
     */
    public static function redirect($url)
    {
        echo "<script>location.href = '".$url."';</script>";
    }

    /**
     * encoded URL base 64 function to the JWT
     * 
     * @param String to encode
     * @return String encoded
     */
    public static function base64_url_encode($text) {
        return str_replace(
            ['+', '/', '='],
            ['-', '_', ''],
            base64_encode($text)
        );
    }

    /**
     * function to create the header with the JWT token in the login function
     * 
     * @param Object with the user created/loged
     * @return String with the JWT already decoded
     */
    public static function create_jwt_header($user)
    {
        $header = json_encode([
            // type = Json Web Token
            'typ' => 'JWT',
            // algorithm = HS256
            'alg' => 'HS256'
        ]);

        $payload = json_encode([
            // issuer = JWT transmitter
            'iss' => 'domain.com',
            // subject = JWT subject, generally the user
            'sub' => $user,
            // issued at = JWT transmitter hour
            'iat' => time(),
            // expiration time
            'exp' => time() + 3600,
            // role = user role
            'rol' => $user->role,
        
        ]);

        $secret = 'secret_key';

        $base64_url_header = self::base64_url_encode($header);
        $base64_url_payload = self::base64_url_encode($payload);

        $signature = hash_hmac('sha256', $base64_url_header . '.' . $base64_url_payload, $secret, true);
        $base64_url_signature = base64_url_encode($signature);

        $jwt = $base64_url_header . '.' . $base64_url_payload . '.' . $base64_url_signature;

        return $jwt;
    }

    public static function create_UUID() 
    {
        $data = random_bytes(16);
    
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
    
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }


}