<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedSuggestions extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = AppsDynamiteSharedSuggestionsSuggestionItem::class;
  protected $itemsDataType = 'array';
  public $items;

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
}


class_alias(AppsDynamiteSharedSuggestions::class, 'Google_Service_CloudSearch_AppsDynamiteSharedSuggestions');
