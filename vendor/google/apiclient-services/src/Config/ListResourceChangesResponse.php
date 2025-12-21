<?php


namespace Google\Service\Config;

class ListResourceChangesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $resourceChangesType = ResourceChange::class;
  protected $resourceChangesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setResourceChanges($resourceChanges)
  {
    $this->resourceChanges = $resourceChanges;
  }
  
  public function getResourceChanges()
  {
    return $this->resourceChanges;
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


class_alias(ListResourceChangesResponse::class, 'Google_Service_Config_ListResourceChangesResponse');
