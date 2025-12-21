<?php


namespace Google\Service\CloudIdentity;

class OidcRpConfig extends \Google\Collection
{
  protected $collection_key = 'redirectUris';
  
  public $clientId;
  
  public $clientSecret;
  
  public $redirectUris;

  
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
  
  public function setRedirectUris($redirectUris)
  {
    $this->redirectUris = $redirectUris;
  }
  
  public function getRedirectUris()
  {
    return $this->redirectUris;
  }
}


class_alias(OidcRpConfig::class, 'Google_Service_CloudIdentity_OidcRpConfig');
