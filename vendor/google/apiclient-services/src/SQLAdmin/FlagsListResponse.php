<?php


namespace Google\Service\SQLAdmin;

class FlagsListResponse extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = Flag::class;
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


class_alias(FlagsListResponse::class, 'Google_Service_SQLAdmin_FlagsListResponse');
