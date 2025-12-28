<?php


namespace Google\Service\SQLAdmin;

class TiersListResponse extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = Tier::class;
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


class_alias(TiersListResponse::class, 'Google_Service_SQLAdmin_TiersListResponse');
