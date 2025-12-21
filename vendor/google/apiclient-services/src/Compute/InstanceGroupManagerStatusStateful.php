<?php


namespace Google\Service\Compute;

class InstanceGroupManagerStatusStateful extends \Google\Model
{
  
  public $hasStatefulConfig;
  protected $perInstanceConfigsType = InstanceGroupManagerStatusStatefulPerInstanceConfigs::class;
  protected $perInstanceConfigsDataType = '';

  
  public function setHasStatefulConfig($hasStatefulConfig)
  {
    $this->hasStatefulConfig = $hasStatefulConfig;
  }
  
  public function getHasStatefulConfig()
  {
    return $this->hasStatefulConfig;
  }
  
  public function setPerInstanceConfigs(InstanceGroupManagerStatusStatefulPerInstanceConfigs $perInstanceConfigs)
  {
    $this->perInstanceConfigs = $perInstanceConfigs;
  }
  
  public function getPerInstanceConfigs()
  {
    return $this->perInstanceConfigs;
  }
}


class_alias(InstanceGroupManagerStatusStateful::class, 'Google_Service_Compute_InstanceGroupManagerStatusStateful');
