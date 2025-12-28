<?php


namespace Google\Service\IAMCredentials;

class GenerateIdTokenResponse extends \Google\Model
{
  
  public $token;

  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
}


class_alias(GenerateIdTokenResponse::class, 'Google_Service_IAMCredentials_GenerateIdTokenResponse');
