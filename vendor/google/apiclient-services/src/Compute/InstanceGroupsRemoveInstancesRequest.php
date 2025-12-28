<?php


namespace Google\Service\Compute;

class InstanceGroupsRemoveInstancesRequest extends \Google\Collection
{
  protected $collection_key = 'instances';
  protected $instancesType = InstanceReference::class;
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


class_alias(InstanceGroupsRemoveInstancesRequest::class, 'Google_Service_Compute_InstanceGroupsRemoveInstancesRequest');
