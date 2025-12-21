<?php


namespace Google\Service\Backupdr;

class Tags extends \Google\Collection
{
  protected $collection_key = 'items';
  
  public $items;

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
}


class_alias(Tags::class, 'Google_Service_Backupdr_Tags');
