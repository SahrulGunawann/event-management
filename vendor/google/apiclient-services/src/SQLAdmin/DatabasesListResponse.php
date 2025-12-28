<?php


namespace Google\Service\SQLAdmin;

class DatabasesListResponse extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = Database::class;
  protected $itemsDataType = 'array';
  
  public $kind;

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(DatabasesListResponse::class, 'Google_Service_SQLAdmin_DatabasesListResponse');
