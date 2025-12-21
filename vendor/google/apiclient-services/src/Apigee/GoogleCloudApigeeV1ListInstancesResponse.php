<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListInstancesResponse extends \Google\Collection
{
  protected $collection_key = 'instances';
  protected $instancesType = GoogleCloudApigeeV1Instance::class;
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


class_alias(GoogleCloudApigeeV1ListInstancesResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListInstancesResponse');
