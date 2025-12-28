<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1WebhookGenericWebServiceOAuthConfig extends \Google\Collection
{
  protected $collection_key = 'scopes';
  
  public $clientId;
  
  public $clientSecret;
  
  public $scopes;
  
  public $secretVersionForClientSecret;
  
  public $tokenEndpoint;

  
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
  
  public function setScopes($scopes)
  {
    $this->scopes = $scopes;
  }
  
  public function getScopes()
  {
    return $this->scopes;
  }
  
  public function setSecretVersionForClientSecret($secretVersionForClientSecret)
  {
    $this->secretVersionForClientSecret = $secretVersionForClientSecret;
  }
  
  public function getSecretVersionForClientSecret()
  {
    return $this->secretVersionForClientSecret;
  }
  
  public function setTokenEndpoint($tokenEndpoint)
  {
    $this->tokenEndpoint = $tokenEndpoint;
  }
  
  public function getTokenEndpoint()
  {
    return $this->tokenEndpoint;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1WebhookGenericWebServiceOAuthConfig::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1WebhookGenericWebServiceOAuthConfig');
