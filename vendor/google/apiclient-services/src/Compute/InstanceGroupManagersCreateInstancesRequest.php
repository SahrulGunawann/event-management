<?php


namespace Google\Service\Compute;

class InstanceGroupManagersCreateInstancesRequest extends \Google\Collection
{
  protected $collection_key = 'instances';
  protected $instancesType = PerInstanceConfig::class;
  protected $instancesDataType = 'array';

  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
}


class_alias(InstanceGroupManagersCreateInstancesRequest::class, 'Google_Service_Compute_InstanceGroupManagersCreateInstancesRequest');
