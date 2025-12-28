<?php


namespace Google\Service\CloudSearch;

class AutoComplete extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = AutoCompleteItem::class;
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


class_alias(AutoComplete::class, 'Google_Service_CloudSearch_AutoComplete');
