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


}