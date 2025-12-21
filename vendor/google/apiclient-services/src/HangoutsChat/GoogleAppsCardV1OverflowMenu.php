<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1OverflowMenu extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = GoogleAppsCardV1OverflowMenuItem::class;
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


class_alias(GoogleAppsCardV1OverflowMenu::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1OverflowMenu');
