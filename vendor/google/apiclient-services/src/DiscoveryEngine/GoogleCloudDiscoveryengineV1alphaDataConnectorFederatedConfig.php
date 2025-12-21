<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaDataConnectorFederatedConfig extends \Google\Model
{
  
  public $additionalParams;
  
  public $authParams;
  
  public $jsonAuthParams;

  
  public function setAdditionalParams($additionalParams)
  {
    $this->additionalParams = $additionalParams;
  }
  
  public function getAdditionalParams()
  {
    return $this->additionalParams;
  }
  
  public function setAuthParams($authParams)
  {
    $this->authParams = $authParams;
  }
  
  public function getAuthParams()
  {
    return $this->authParams;
  }
  
  public function setJsonAuthParams($jsonAuthParams)
  {
    $this->jsonAuthParams = $jsonAuthParams;
  }
  
  public function getJsonAuthParams()
  {
    return $this->jsonAuthParams;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaDataConnectorFederatedConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaDataConnectorFederatedConfig');
