<?php


function generate_api_key_strong(string $input_string, string $secret_salt) : string
{
    $message = $input_string;
    $salt    = hash('sha256', $secret_salt, true); 

    
    $hmac = hash_hmac('sha256', $message, $secret_salt, true);

    $key = password_hash(
        base64_encode($hmac),
        PASSWORD_ARGON2ID,
        [
            'memory_cost' => 65536,   
            'time_cost'   => 4,       
            'threads'     => 2
        ]
    );

    $parts = explode('$', $key);
    $hash_part = end($parts);

    $api_key = str_replace(['+', '/', '='], ['-', '_', ''], $hash_part);

    return substr($api_key, 0, 43); 
}



?>