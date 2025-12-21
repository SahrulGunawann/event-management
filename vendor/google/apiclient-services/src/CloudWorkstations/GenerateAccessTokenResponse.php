<?php


namespace Google\Service\CloudWorkstations;

class GenerateAccessTokenResponse extends \Google\Model
{
  
  public $accessToken;
  
  public $expireTime;

  
  public function setAccessToken($accessToken)
  {
    $this->accessToken = $accessToken;
  }
  
  public function getAccessToken()
  {
    return $this->accessToken;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
}


class_alias(GenerateAccessTokenResponse::class, 'Google_Service_CloudWorkstations_GenerateAccessTokenResponse');
