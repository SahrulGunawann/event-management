<?php


namespace Google\Service\Compute;

class RegionInstanceGroupManagersListInstancesResponse extends \Google\Collection
{
  protected $collection_key = 'managedInstances';
  protected $managedInstancesType = ManagedInstance::class;
  protected $managedInstancesDataType = 'array';
  
  public $nextPageToken;

  
  public function setManagedInstances($managedInstances)
  {
    $this->managedInstances = $managedInstances;
  }
  
  public function getManagedInstances()
  {
    return $this->managedInstances;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(RegionInstanceGroupManagersListInstancesResponse::class, 'Google_Service_Compute_RegionInstanceGroupManagersListInstancesResponse');
