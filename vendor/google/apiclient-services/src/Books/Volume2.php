<?php


namespace Google\Service\Books;

class Volume2 extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = Volume::class;
  protected $itemsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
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
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(Volume2::class, 'Google_Service_Books_Volume2');
