<?php


namespace Google\Service\DisplayVideo;

class ListInventorySourceGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'inventorySourceGroups';
  protected $inventorySourceGroupsType = InventorySourceGroup::class;
  protected $inventorySourceGroupsDataType = 'array';
  
  public $nextPageToken;

  
  public function setInventorySourceGroups($inventorySourceGroups)
  {
    $this->inventorySourceGroups = $inventorySourceGroups;
  }
  
  public function getInventorySourceGroups()
  {
    return $this->inventorySourceGroups;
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


class_alias(ListInventorySourceGroupsResponse::class, 'Google_Service_DisplayVideo_ListInventorySourceGroupsResponse');
