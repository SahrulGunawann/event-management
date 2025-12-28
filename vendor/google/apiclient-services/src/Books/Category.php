<?php


namespace Google\Service\Books;

class Category extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = CategoryItems::class;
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


class_alias(Category::class, 'Google_Service_Books_Category');
