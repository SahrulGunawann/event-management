<?php


namespace Google\Service\Compute;

class RegionInstanceGroupManagersStopInstancesRequest extends \Google\Collection
{
  protected $collection_key = 'instances';
  
  public $forceStop;
  
  public $instances;

  
  public function setForceStop($forceStop)
  {
    $this->forceStop = $forceStop;
  }
  
  public function getForceStop()
  {
    return $this->forceStop;
  }
  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
}


class_alias(RegionInstanceGroupManagersStopInstancesRequest::class, 'Google_Service_Compute_RegionInstanceGroupManagersStopInstancesRequest');
