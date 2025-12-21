<?php


namespace Google\Service\Compute;

class InstanceGroupManagersResumeInstancesRequest extends \Google\Collection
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


class_alias(InstanceGroupManagersResumeInstancesRequest::class, 'Google_Service_Compute_InstanceGroupManagersResumeInstancesRequest');
