<?php 
require_once('./vendor/autoload.php');
use Firebase\JWT\JWT;
use Firebase\JWT\Key;


// Note :- You will need JWT to be installed in your server, via composer. For that check the official site of JWT

// Replace the private key with your private key . DONOT USE THE BELOW CREDENTIALS

$privateKey = <<<EOD
-----BEGIN RSA PRIVATE KEY-----
####
-----END RSA PRIVATE KEY-----
EOD;

// Replace the public key with your public key . DONOT USE THE BELOW CREDENTIALS
$publicKey = <<<EOD
-----BEGIN PUBLIC KEY-----
###
-----END PUBLIC KEY-----
EOD;


// Replace the credentials below with your code.
$payload = [
    'iss' => '####', // Integration key
    'sub' => '####', // The sub id , on hitting the https://{{hostenv}}/oauth/userinfo endpoint.
    'iat' =>  round(microtime(true)),
    'exp' =>  round(microtime(true) + 14000),
    "aud" => "account-d.docusign.com", // The endpoint base url
    "scope" => "signature" // type
];


$jwt = JWT::encode($payload, $privateKey, 'RS256'); // Algo :- RS256
echo($jwt);