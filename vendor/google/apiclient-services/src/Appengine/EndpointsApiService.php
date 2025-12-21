<?php


namespace Google\Service\Appengine;

class EndpointsApiService extends \Google\Model
{
  
  public const ROLLOUT_STRATEGY_UNSPECIFIED_ROLLOUT_STRATEGY = 'UNSPECIFIED_ROLLOUT_STRATEGY';
  
  public const ROLLOUT_STRATEGY_FIXED = 'FIXED';
  
  public const ROLLOUT_STRATEGY_MANAGED = 'MANAGED';
  
  public $configId;
  
  public $disableTraceSampling;
  
  public $name;
  
  public $rolloutStrategy;

  
  public function setConfigId($configId)
  {
    $this->configId = $configId;
  }
  
  public function getConfigId()
  {
    return $this->configId;
  }
  
  public function setDisableTraceSampling($disableTraceSampling)
  {
    $this->disableTraceSampling = $disableTraceSampling;
  }
  
  public function getDisableTraceSampling()
  {
    return $this->disableTraceSampling;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRolloutStrategy($rolloutStrategy)
  {
    $this->rolloutStrategy = $rolloutStrategy;
  }
  
  public function getRolloutStrategy()
  {
    return $this->rolloutStrategy;
  }
}


class_alias(EndpointsApiService::class, 'Google_Service_Appengine_EndpointsApiService');
