<?php


namespace Google\Service\Compute;

class InstanceGroupManagersDeleteInstancesRequest extends \Google\Collection
{
  protected $collection_key = 'instances';
  
  public $instances;
  
  public $skipInstancesOnValidationError;

  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setSkipInstancesOnValidationError($skipInstancesOnValidationError)
  {
    $this->skipInstancesOnValidationError = $skipInstancesOnValidationError;
  }
  
  public function getSkipInstancesOnValidationError()
  {
    return $this->skipInstancesOnValidationError;
  }
}


class_alias(InstanceGroupManagersDeleteInstancesRequest::class, 'Google_Service_Compute_InstanceGroupManagersDeleteInstancesRequest');
