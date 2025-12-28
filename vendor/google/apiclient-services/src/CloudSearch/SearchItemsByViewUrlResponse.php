<?php


namespace Google\Service\CloudSearch;

class SearchItemsByViewUrlResponse extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = Item::class;
  protected $itemsDataType = 'array';
  
  public $nextPageToken;

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(SearchItemsByViewUrlResponse::class, 'Google_Service_CloudSearch_SearchItemsByViewUrlResponse');
