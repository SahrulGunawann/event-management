<?php


namespace Google\Service\Directory;

class Privileges extends \Google\Collection
{
  protected $collection_key = 'items';
  
  public $etag;
  protected $itemsType = Privilege::class;
  protected $itemsDataType = 'array';
  
  public $kind;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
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


class_alias(Privileges::class, 'Google_Service_Directory_Privileges');
