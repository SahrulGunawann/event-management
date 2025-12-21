<?php


namespace Google\Service\CloudBuild;

class FetchReadWriteTokenResponse extends \Google\Model
{
  
  public $expirationTime;
  
  public $token;

  
  public function setExpirationTime($expirationTime)
  {
    $this->expirationTime = $expirationTime;
  }
  
  public function getExpirationTime()
  {
    return $this->expirationTime;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
}


class_alias(FetchReadWriteTokenResponse::class, 'Google_Service_CloudBuild_FetchReadWriteTokenResponse');
