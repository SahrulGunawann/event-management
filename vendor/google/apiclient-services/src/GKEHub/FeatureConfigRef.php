<?php


namespace Google\Service\GKEHub;

class FeatureConfigRef extends \Google\Model
{
  
  public $config;
  
  public $configUpdateTime;
  
  public $uuid;

  
  public function setConfig($config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setConfigUpdateTime($configUpdateTime)
  {
    $this->configUpdateTime = $configUpdateTime;
  }
  
  public function getConfigUpdateTime()
  {
    return $this->configUpdateTime;
  }
  
  public function setUuid($uuid)
  {
    $this->uuid = $uuid;
  }
  
  public function getUuid()
  {
    return $this->uuid;
  }
}


class_alias(FeatureConfigRef::class, 'Google_Service_GKEHub_FeatureConfigRef');
