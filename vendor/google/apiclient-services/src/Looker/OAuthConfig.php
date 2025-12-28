<?php


namespace Google\Service\Looker;

class OAuthConfig extends \Google\Model
{
  
  public $clientId;
  
  public $clientSecret;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setClientSecret($clientSecret)
  {
    $this->clientSecret = $clientSecret;
  }
  
  public function getClientSecret()
  {
    return $this->clientSecret;
  }
}


class_alias(OAuthConfig::class, 'Google_Service_Looker_OAuthConfig');
