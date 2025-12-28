<?php


namespace Google\Service\Backupdr;

class FetchAccessTokenResponse extends \Google\Model
{
  
  public $expireTime;
  
  public $readLocation;
  
  public $token;
  
  public $writeLocation;

  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setReadLocation($readLocation)
  {
    $this->readLocation = $readLocation;
  }
  
  public function getReadLocation()
  {
    return $this->readLocation;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
  
  public function setWriteLocation($writeLocation)
  {
    $this->writeLocation = $writeLocation;
  }
  
  public function getWriteLocation()
  {
    return $this->writeLocation;
  }
}


class_alias(FetchAccessTokenResponse::class, 'Google_Service_Backupdr_FetchAccessTokenResponse');
