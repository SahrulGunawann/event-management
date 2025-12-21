<?php


namespace Google\Service\FirebaseRealtimeDatabase;

class ListDatabaseInstancesResponse extends \Google\Collection
{
  protected $collection_key = 'instances';
  protected $instancesType = DatabaseInstance::class;
  protected $instancesDataType = 'array';
  
  public $nextPageToken;

  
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


class_alias(ListDatabaseInstancesResponse::class, 'Google_Service_FirebaseRealtimeDatabase_ListDatabaseInstancesResponse');
