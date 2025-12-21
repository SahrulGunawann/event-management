<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaOidcToken extends \Google\Model
{
  
  public $audience;
  
  public $serviceAccountEmail;
  
  public $token;
  
  public $tokenExpireTime;

  
  public function setAudience($audience)
  {
    $this->audience = $audience;
  }
  
  public function getAudience()
  {
    return $this->audience;
  }
  
  public function setServiceAccountEmail($serviceAccountEmail)
  {
    $this->serviceAccountEmail = $serviceAccountEmail;
  }
  
  public function getServiceAccountEmail()
  {
    return $this->serviceAccountEmail;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
  
  public function setTokenExpireTime($tokenExpireTime)
  {
    $this->tokenExpireTime = $tokenExpireTime;
  }
  
  public function getTokenExpireTime()
  {
    return $this->tokenExpireTime;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaOidcToken::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaOidcToken');
