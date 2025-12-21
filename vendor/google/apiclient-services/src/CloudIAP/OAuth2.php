<?php


namespace Google\Service\CloudIAP;

class OAuth2 extends \Google\Model
{
  
  public $clientId;
  
  public $clientSecret;
  
  public $clientSecretSha256;

  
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
  
  public function setClientSecretSha256($clientSecretSha256)
  {
    $this->clientSecretSha256 = $clientSecretSha256;
  }
  
  public function getClientSecretSha256()
  {
    return $this->clientSecretSha256;
  }
}


class_alias(OAuth2::class, 'Google_Service_CloudIAP_OAuth2');
