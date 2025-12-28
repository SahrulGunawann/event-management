<?php


namespace Google\Service\Connectors;

class Oauth2ClientCredentials extends \Google\Model
{
  
  public $clientId;
  protected $clientSecretType = Secret::class;
  protected $clientSecretDataType = '';

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setClientSecret(Secret $clientSecret)
  {
    $this->clientSecret = $clientSecret;
  }
  
  public function getClientSecret()
  {
    return $this->clientSecret;
  }
}


class_alias(Oauth2ClientCredentials::class, 'Google_Service_Connectors_Oauth2ClientCredentials');
