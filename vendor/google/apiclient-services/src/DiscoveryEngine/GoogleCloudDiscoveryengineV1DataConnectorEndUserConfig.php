<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1DataConnectorEndUserConfig extends \Google\Model
{
  
  public $additionalParams;
  
  public $authParams;
  
  public $jsonAuthParams;
  protected $tenantType = GoogleCloudDiscoveryengineV1Tenant::class;
  protected $tenantDataType = '';

  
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
  
  public function setTenant(GoogleCloudDiscoveryengineV1Tenant $tenant)
  {
    $this->tenant = $tenant;
  }
  
  public function getTenant()
  {
    return $this->tenant;
  }
}


class_alias(GoogleCloudDiscoveryengineV1DataConnectorEndUserConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1DataConnectorEndUserConfig');
