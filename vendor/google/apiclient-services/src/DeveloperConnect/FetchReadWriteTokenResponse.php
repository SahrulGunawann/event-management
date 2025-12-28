<?php


namespace Google\Service\DeveloperConnect;

class FetchReadWriteTokenResponse extends \Google\Model
{
  
  public $expirationTime;
  
  public $gitUsername;
  
  public $token;

  
  public function setExpirationTime($expirationTime)
  {
    $this->expirationTime = $expirationTime;
  }
  
  public function getExpirationTime()
  {
    return $this->expirationTime;
  }
  
  public function setGitUsername($gitUsername)
  {
    $this->gitUsername = $gitUsername;
  }
  
  public function getGitUsername()
  {
    return $this->gitUsername;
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


class_alias(FetchReadWriteTokenResponse::class, 'Google_Service_DeveloperConnect_FetchReadWriteTokenResponse');
