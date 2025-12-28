<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaAccessToken extends \Google\Model
{
  
  public $accessToken;
  
  public $accessTokenExpireTime;
  
  public $refreshToken;
  
  public $refreshTokenExpireTime;
  
  public $tokenType;

  
  public function setAccessToken($accessToken)
  {
    $this->accessToken = $accessToken;
  }
  
  public function getAccessToken()
  {
    return $this->accessToken;
  }
  
  public function setAccessTokenExpireTime($accessTokenExpireTime)
  {
    $this->accessTokenExpireTime = $accessTokenExpireTime;
  }
  
  public function getAccessTokenExpireTime()
  {
    return $this->accessTokenExpireTime;
  }
  
  public function setRefreshToken($refreshToken)
  {
    $this->refreshToken = $refreshToken;
  }
  
  public function getRefreshToken()
  {
    return $this->refreshToken;
  }
  
  public function setRefreshTokenExpireTime($refreshTokenExpireTime)
  {
    $this->refreshTokenExpireTime = $refreshTokenExpireTime;
  }
  
  public function getRefreshTokenExpireTime()
  {
    return $this->refreshTokenExpireTime;
  }
  
  public function setTokenType($tokenType)
  {
    $this->tokenType = $tokenType;
  }
  
  public function getTokenType()
  {
    return $this->tokenType;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaAccessToken::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaAccessToken');
