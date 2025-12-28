<?php


namespace Google\Service\SecurityCommandCenter;

class ListResourceValueConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'resourceValueConfigs';
  
  public $nextPageToken;
  protected $resourceValueConfigsType = GoogleCloudSecuritycenterV1ResourceValueConfig::class;
  protected $resourceValueConfigsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setResourceValueConfigs($resourceValueConfigs)
  {
    $this->resourceValueConfigs = $resourceValueConfigs;
  }
  
  public function getResourceValueConfigs()
  {
    return $this->resourceValueConfigs;
  }
}


class_alias(ListResourceValueConfigsResponse::class, 'Google_Service_SecurityCommandCenter_ListResourceValueConfigsResponse');
