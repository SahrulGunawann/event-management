<?php


namespace Google\Service\CloudSearch;

class PollItemsResponse extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = Item::class;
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


class_alias(PollItemsResponse::class, 'Google_Service_CloudSearch_PollItemsResponse');
