<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1AuthConfigOauth2ClientCredentials extends \Google\Model
{
  
  public $clientId;
  protected $clientSecretType = GoogleCloudConnectorsV1Secret::class;
  protected $clientSecretDataType = '';

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setClientSecret(GoogleCloudConnectorsV1Secret $clientSecret)
  {
    $this->clientSecret = $clientSecret;
  }
  
  public function getClientSecret()
  {
    return $this->clientSecret;
  }
}


class_alias(GoogleCloudConnectorsV1AuthConfigOauth2ClientCredentials::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1AuthConfigOauth2ClientCredentials');
