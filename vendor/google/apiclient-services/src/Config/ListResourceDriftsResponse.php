<?php


namespace Google\Service\Config;

class ListResourceDriftsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $resourceDriftsType = ResourceDrift::class;
  protected $resourceDriftsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setResourceDrifts($resourceDrifts)
  {
    $this->resourceDrifts = $resourceDrifts;
  }
  
  public function getResourceDrifts()
  {
    return $this->resourceDrifts;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListResourceDriftsResponse::class, 'Google_Service_Config_ListResourceDriftsResponse');
