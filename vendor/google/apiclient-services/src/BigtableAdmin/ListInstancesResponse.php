<?php


namespace Google\Service\BigtableAdmin;

class ListInstancesResponse extends \Google\Collection
{
  protected $collection_key = 'instances';
  
  public $failedLocations;
  protected $instancesType = Instance::class;
  protected $instancesDataType = 'array';
  
  public $nextPageToken;

  
  public function setFailedLocations($failedLocations)
  {
    $this->failedLocations = $failedLocations;
  }
  
  public function getFailedLocations()
  {
    return $this->failedLocations;
  }
  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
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


class_alias(ListInstancesResponse::class, 'Google_Service_BigtableAdmin_ListInstancesResponse');
