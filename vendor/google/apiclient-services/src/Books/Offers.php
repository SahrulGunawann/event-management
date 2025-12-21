<?php


namespace Google\Service\Books;

class Offers extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = OffersItems::class;
  protected $itemsDataType = 'array';
  
  public $kind;

  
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
}


class_alias(Offers::class, 'Google_Service_Books_Offers');
