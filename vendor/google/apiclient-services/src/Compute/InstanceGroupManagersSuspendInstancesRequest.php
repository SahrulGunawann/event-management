<?php


namespace Google\Service\Compute;

class InstanceGroupManagersSuspendInstancesRequest extends \Google\Collection
{
  protected $collection_key = 'instances';
  
  public $forceSuspend;
  
  public $instances;

  
  public function setForceSuspend($forceSuspend)
  {
    $this->forceSuspend = $forceSuspend;
  }
  
  public function getForceSuspend()
  {
    return $this->forceSuspend;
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


class_alias(InstanceGroupManagersSuspendInstancesRequest::class, 'Google_Service_Compute_InstanceGroupManagersSuspendInstancesRequest');
