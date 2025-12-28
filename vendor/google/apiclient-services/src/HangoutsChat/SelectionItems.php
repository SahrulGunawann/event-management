<?php


namespace Google\Service\HangoutsChat;

class SelectionItems extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = GoogleAppsCardV1SelectionItem::class;
  protected $itemsDataType = 'array';

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
}


class_alias(SelectionItems::class, 'Google_Service_HangoutsChat_SelectionItems');
