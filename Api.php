<?php 

namespace DocuApi;
session_start();


class Api

{



	public static $hostEnv            = "account-d.docusign.com";
	public static $apiVersion         = "v2.1";
	public static $integrationKey     = "##";
	public static $secretKey          = "####";
	public static $baseUrl            = "https://demo.docusign.net/restapi/";
	public static $accessToken        = "###";
	public static $refreshToken       = "####";
	public static $rsaPrivateKey      = "####";
	public static $rsaPublicKey       = "####";
    public static $keyPairId          = "####";


	/*
		generateCode :- The below function will generate a grant access code, which will be 
		used for Authorization. Then , after the authorization , again a new access code will be 
		given. That code is mandatory to call all the other api endpoints  / resources.
	*/
	public static function generateCode($instantLogin = false){

	}
}


