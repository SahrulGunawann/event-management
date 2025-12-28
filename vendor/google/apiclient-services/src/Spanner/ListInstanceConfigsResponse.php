<?php


namespace Google\Service\Spanner;

class ListInstanceConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'instanceConfigs';
  protected $instanceConfigsType = InstanceConfig::class;
  protected $instanceConfigsDataType = 'array';
  
  public $nextPageToken;

  
  public function setInstanceConfigs($instanceConfigs)
  {
    $this->instanceConfigs = $instanceConfigs;
  }
  
  public function getInstanceConfigs()
  {
    return $this->instanceConfigs;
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


class_alias(ListInstanceConfigsResponse::class, 'Google_Service_Spanner_ListInstanceConfigsResponse');
