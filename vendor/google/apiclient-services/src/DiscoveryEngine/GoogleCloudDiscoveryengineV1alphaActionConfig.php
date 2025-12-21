<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaActionConfig extends \Google\Model
{
  
  public $actionParams;
  
  public $isActionConfigured;
  
  public $jsonActionParams;
  
  public $serviceName;
  
  public $useStaticSecrets;

  
  public function setActionParams($actionParams)
  {
    $this->actionParams = $actionParams;
  }
  
  public function getActionParams()
  {
    return $this->actionParams;
  }
  
  public function setIsActionConfigured($isActionConfigured)
  {
    $this->isActionConfigured = $isActionConfigured;
  }
  
  public function getIsActionConfigured()
  {
    return $this->isActionConfigured;
  }
  
  public function setJsonActionParams($jsonActionParams)
  {
    $this->jsonActionParams = $jsonActionParams;
  }
  
  public function getJsonActionParams()
  {
    return $this->jsonActionParams;
  }
  
  public function setServiceName($serviceName)
  {
    $this->serviceName = $serviceName;
  }
  
  public function getServiceName()
  {
    return $this->serviceName;
  }
  
  public function setUseStaticSecrets($useStaticSecrets)
  {
    $this->useStaticSecrets = $useStaticSecrets;
  }
  
  public function getUseStaticSecrets()
  {
    return $this->useStaticSecrets;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaActionConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaActionConfig');
