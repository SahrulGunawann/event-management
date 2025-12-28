<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaAuthToken extends \Google\Model
{
  
  public $token;
  
  public $type;

  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaAuthToken::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaAuthToken');
