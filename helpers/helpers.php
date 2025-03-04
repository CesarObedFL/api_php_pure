<?php


class Helpers {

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
     * 
     */
    public static function create_header($user)
    {
        $header = json_encode([
            // type = Json Web Token
            'typ' => 'JWT',
            // algorithm = HS256
            'alg' => 'HS256'
        ]);

        
    }


}