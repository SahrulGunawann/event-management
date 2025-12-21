<?php


namespace Google\Service\NetworkServices;

class ServiceLbPolicy extends \Google\Model
{
  
  public const LOAD_BALANCING_ALGORITHM_LOAD_BALANCING_ALGORITHM_UNSPECIFIED = 'LOAD_BALANCING_ALGORITHM_UNSPECIFIED';
  
  public const LOAD_BALANCING_ALGORITHM_SPRAY_TO_WORLD = 'SPRAY_TO_WORLD';
  
  public const LOAD_BALANCING_ALGORITHM_SPRAY_TO_REGION = 'SPRAY_TO_REGION';
  
  public const LOAD_BALANCING_ALGORITHM_WATERFALL_BY_REGION = 'WATERFALL_BY_REGION';
  
  public const LOAD_BALANCING_ALGORITHM_WATERFALL_BY_ZONE = 'WATERFALL_BY_ZONE';
  protected $autoCapacityDrainType = ServiceLbPolicyAutoCapacityDrain::class;
  protected $autoCapacityDrainDataType = '';
  
  public $createTime;
  
  public $description;
  protected $failoverConfigType = ServiceLbPolicyFailoverConfig::class;
  protected $failoverConfigDataType = '';
  protected $isolationConfigType = ServiceLbPolicyIsolationConfig::class;
  protected $isolationConfigDataType = '';
  
  public $labels;
  
  public $loadBalancingAlgorithm;
  
  public $name;
  
  public $updateTime;

  
  public function setAutoCapacityDrain(ServiceLbPolicyAutoCapacityDrain $autoCapacityDrain)
  {
    $this->autoCapacityDrain = $autoCapacityDrain;
  }
  
  public function getAutoCapacityDrain()
  {
    return $this->autoCapacityDrain;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFailoverConfig(ServiceLbPolicyFailoverConfig $failoverConfig)
  {
    $this->failoverConfig = $failoverConfig;
  }
  
  public function getFailoverConfig()
  {
    return $this->failoverConfig;
  }
  
  public function setIsolationConfig(ServiceLbPolicyIsolationConfig $isolationConfig)
  {
    $this->isolationConfig = $isolationConfig;
  }
  
  public function getIsolationConfig()
  {
    return $this->isolationConfig;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLoadBalancingAlgorithm($loadBalancingAlgorithm)
  {
    $this->loadBalancingAlgorithm = $loadBalancingAlgorithm;
  }
  
  public function getLoadBalancingAlgorithm()
  {
    return $this->loadBalancingAlgorithm;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(ServiceLbPolicy::class, 'Google_Service_NetworkServices_ServiceLbPolicy');
