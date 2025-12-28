<?php


namespace Google\Service\Compute;

class InstanceGroupManagersAbandonInstancesRequest extends \Google\Collection
{
  protected $collection_key = 'instances';
  
  public $instances;

  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
}


class_alias(InstanceGroupManagersAbandonInstancesRequest::class, 'Google_Service_Compute_InstanceGroupManagersAbandonInstancesRequest');
