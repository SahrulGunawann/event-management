<?php


namespace Google\Service\Compute;

class InstanceGroupManagersPatchPerInstanceConfigsReq extends \Google\Collection
{
  protected $collection_key = 'perInstanceConfigs';
  protected $perInstanceConfigsType = PerInstanceConfig::class;
  protected $perInstanceConfigsDataType = 'array';

  
  public function setPerInstanceConfigs($perInstanceConfigs)
  {
    $this->perInstanceConfigs = $perInstanceConfigs;
  }
  
  public function getPerInstanceConfigs()
  {
    return $this->perInstanceConfigs;
  }
}


class_alias(InstanceGroupManagersPatchPerInstanceConfigsReq::class, 'Google_Service_Compute_InstanceGroupManagersPatchPerInstanceConfigsReq');
