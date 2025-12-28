<?php


namespace Google\Service\CloudBuild;

class HybridPoolConfig extends \Google\Model
{
  protected $defaultWorkerConfigType = HybridWorkerConfig::class;
  protected $defaultWorkerConfigDataType = '';
  
  public $membership;

  
  public function setDefaultWorkerConfig(HybridWorkerConfig $defaultWorkerConfig)
  {
    $this->defaultWorkerConfig = $defaultWorkerConfig;
  }
  
  public function getDefaultWorkerConfig()
  {
    return $this->defaultWorkerConfig;
  }
  
  public function setMembership($membership)
  {
    $this->membership = $membership;
  }
  
  public function getMembership()
  {
    return $this->membership;
  }
}


class_alias(HybridPoolConfig::class, 'Google_Service_CloudBuild_HybridPoolConfig');
