<?php


namespace Google\Service\Doubleclicksearch;

class SavedColumnList extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = SavedColumn::class;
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


class_alias(SavedColumnList::class, 'Google_Service_Doubleclicksearch_SavedColumnList');
