<?php


namespace Google\Service\Directory;

class Tokens extends \Google\Collection
{
  protected $collection_key = 'items';
  
  public $etag;
  protected $itemsType = Token::class;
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


class_alias(Tokens::class, 'Google_Service_Directory_Tokens');
