<?php


namespace Google\Service\Dfareporting;

class InventoryItemsListResponse extends \Google\Collection
{
  protected $collection_key = 'inventoryItems';
  protected $inventoryItemsType = InventoryItem::class;
  protected $inventoryItemsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setInventoryItems($inventoryItems)
  {
    $this->inventoryItems = $inventoryItems;
  }
  
  public function getInventoryItems()
  {
    return $this->inventoryItems;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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


class_alias(InventoryItemsListResponse::class, 'Google_Service_Dfareporting_InventoryItemsListResponse');
