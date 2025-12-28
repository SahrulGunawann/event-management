<?php


namespace Google\Service\Books;

class Metadata extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = MetadataItems::class;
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


class_alias(Metadata::class, 'Google_Service_Books_Metadata');
