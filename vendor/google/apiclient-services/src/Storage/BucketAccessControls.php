<?php


namespace Google\Service\Storage;

class BucketAccessControls extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = BucketAccessControl::class;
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


class_alias(BucketAccessControls::class, 'Google_Service_Storage_BucketAccessControls');
