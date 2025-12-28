<?php


namespace Google\Service\Backupdr;

class Metadata extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = Entry::class;
  protected $itemsDataType = 'array';

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
}


class_alias(Metadata::class, 'Google_Service_Backupdr_Metadata');
