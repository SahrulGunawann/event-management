<?php


namespace Google\Service\Appengine;

class ListInstancesResponse extends \Google\Collection
{
  protected $collection_key = 'instances';
  protected $instancesType = Instance::class;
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


class_alias(ListInstancesResponse::class, 'Google_Service_Appengine_ListInstancesResponse');
