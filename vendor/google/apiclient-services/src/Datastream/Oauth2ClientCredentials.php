<?php


namespace Google\Service\Datastream;

class Oauth2ClientCredentials extends \Google\Model
{
  
  public $clientId;
  
  public $clientSecret;
  
  public $secretManagerStoredClientSecret;

  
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
  
  public function setSecretManagerStoredClientSecret($secretManagerStoredClientSecret)
  {
    $this->secretManagerStoredClientSecret = $secretManagerStoredClientSecret;
  }
  
  public function getSecretManagerStoredClientSecret()
  {
    return $this->secretManagerStoredClientSecret;
  }
}


class_alias(Oauth2ClientCredentials::class, 'Google_Service_Datastream_Oauth2ClientCredentials');
