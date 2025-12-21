<?php


namespace Google\Service\SearchConsole;

class DetectedItems extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = Item::class;
  protected $itemsDataType = 'array';
  
  public $richResultType;

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setRichResultType($richResultType)
  {
    $this->richResultType = $richResultType;
  }
  
  public function getRichResultType()
  {
    return $this->richResultType;
  }
}


class_alias(DetectedItems::class, 'Google_Service_SearchConsole_DetectedItems');
