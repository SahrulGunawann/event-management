<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Oauth2ClientCredentialsConfig extends \Google\Model
{
  
  public $clientId;
  protected $clientSecretType = GoogleCloudApihubV1Secret::class;
  protected $clientSecretDataType = '';

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setClientSecret(GoogleCloudApihubV1Secret $clientSecret)
  {
    $this->clientSecret = $clientSecret;
  }
  
  public function getClientSecret()
  {
    return $this->clientSecret;
  }
}


class_alias(GoogleCloudApihubV1Oauth2ClientCredentialsConfig::class, 'Google_Service_APIhub_GoogleCloudApihubV1Oauth2ClientCredentialsConfig');
