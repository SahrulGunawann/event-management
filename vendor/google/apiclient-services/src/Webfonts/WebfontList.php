<?php


namespace Google\Service\Webfonts;

class WebfontList extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = Webfont::class;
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


class_alias(WebfontList::class, 'Google_Service_Webfonts_WebfontList');
