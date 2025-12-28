<?php


namespace Google\Service\Compute;

class RegionInstanceGroupManagersAbandonInstancesRequest extends \Google\Collection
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


class_alias(RegionInstanceGroupManagersAbandonInstancesRequest::class, 'Google_Service_Compute_RegionInstanceGroupManagersAbandonInstancesRequest');
