<?php


namespace Google\Service\Compute;

class InstanceGroupManagersUpdatePerInstanceConfigsReq extends \Google\Collection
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


class_alias(InstanceGroupManagersUpdatePerInstanceConfigsReq::class, 'Google_Service_Compute_InstanceGroupManagersUpdatePerInstanceConfigsReq');
