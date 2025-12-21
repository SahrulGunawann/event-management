<?php


namespace Google\Service\Storage;

class Notifications extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = Notification::class;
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


class_alias(Notifications::class, 'Google_Service_Storage_Notifications');
