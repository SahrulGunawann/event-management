<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1Suggestions extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = GoogleAppsCardV1SuggestionItem::class;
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


class_alias(GoogleAppsCardV1Suggestions::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1Suggestions');
