<?php


namespace Google\Service\Books;

class OffersItems extends \Google\Collection
{
  protected $collection_key = 'items';
  
  public $artUrl;
  
  public $gservicesKey;
  
  public $id;
  protected $itemsType = OffersItemsItems::class;
  protected $itemsDataType = 'array';

  
  public function setArtUrl($artUrl)
  {
    $this->artUrl = $artUrl;
  }
  
  public function getArtUrl()
  {
    return $this->artUrl;
  }
  
  public function setGservicesKey($gservicesKey)
  {
    $this->gservicesKey = $gservicesKey;
  }
  
  public function getGservicesKey()
  {
    return $this->gservicesKey;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
}


class_alias(OffersItems::class, 'Google_Service_Books_OffersItems');
