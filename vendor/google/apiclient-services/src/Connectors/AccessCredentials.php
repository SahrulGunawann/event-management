<?php


namespace Google\Service\Connectors;

class AccessCredentials extends \Google\Model
{
  
  public $accessToken;
  
  public $expiresIn;
  
  public $refreshToken;

  
  public function setAccessToken($accessToken)
  {
    $this->accessToken = $accessToken;
  }
  
  public function getAccessToken()
  {
    return $this->accessToken;
  }
  
  public function setExpiresIn($expiresIn)
  {
    $this->expiresIn = $expiresIn;
  }
  
  public function getExpiresIn()
  {
    return $this->expiresIn;
  }
  
  public function setRefreshToken($refreshToken)
  {
    $this->refreshToken = $refreshToken;
  }
  
  public function getRefreshToken()
  {
    return $this->refreshToken;
  }
}


class_alias(AccessCredentials::class, 'Google_Service_Connectors_AccessCredentials');
