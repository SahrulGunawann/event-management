<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageSuggestions extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = AppsDynamiteStorageSuggestionsSuggestionItem::class;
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


class_alias(AppsDynamiteStorageSuggestions::class, 'Google_Service_CloudSearch_AppsDynamiteStorageSuggestions');
