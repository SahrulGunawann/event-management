<?php


namespace Google\Service\DisplayVideo;

class ListAssignedInventorySourcesResponse extends \Google\Collection
{
  protected $collection_key = 'assignedInventorySources';
  protected $assignedInventorySourcesType = AssignedInventorySource::class;
  protected $assignedInventorySourcesDataType = 'array';
  
  public $nextPageToken;

  
  public function setAssignedInventorySources($assignedInventorySources)
  {
    $this->assignedInventorySources = $assignedInventorySources;
  }
  
  public function getAssignedInventorySources()
  {
    return $this->assignedInventorySources;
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


class_alias(ListAssignedInventorySourcesResponse::class, 'Google_Service_DisplayVideo_ListAssignedInventorySourcesResponse');
