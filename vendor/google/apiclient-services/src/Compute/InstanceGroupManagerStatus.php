<?php


namespace Google\Service\Compute;

class InstanceGroupManagerStatus extends \Google\Model
{
  protected $allInstancesConfigType = InstanceGroupManagerStatusAllInstancesConfig::class;
  protected $allInstancesConfigDataType = '';
  
  public $autoscaler;
  
  public $isStable;
  protected $statefulType = InstanceGroupManagerStatusStateful::class;
  protected $statefulDataType = '';
  protected $versionTargetType = InstanceGroupManagerStatusVersionTarget::class;
  protected $versionTargetDataType = '';

  
  public function setAllInstancesConfig(InstanceGroupManagerStatusAllInstancesConfig $allInstancesConfig)
  {
    $this->allInstancesConfig = $allInstancesConfig;
  }
  
  public function getAllInstancesConfig()
  {
    return $this->allInstancesConfig;
  }
  
  public function setAutoscaler($autoscaler)
  {
    $this->autoscaler = $autoscaler;
  }
  
  public function getAutoscaler()
  {
    return $this->autoscaler;
  }
  
  public function setIsStable($isStable)
  {
    $this->isStable = $isStable;
  }
  
  public function getIsStable()
  {
    return $this->isStable;
  }
  
  public function setStateful(InstanceGroupManagerStatusStateful $stateful)
  {
    $this->stateful = $stateful;
  }
  
  public function getStateful()
  {
    return $this->stateful;
  }
  
  public function setVersionTarget(InstanceGroupManagerStatusVersionTarget $versionTarget)
  {
    $this->versionTarget = $versionTarget;
  }
  
  public function getVersionTarget()
  {
    return $this->versionTarget;
  }
}


class_alias(InstanceGroupManagerStatus::class, 'Google_Service_Compute_InstanceGroupManagerStatus');
