<?php


namespace Google\Service\Compute;

class GuestAttributesValue extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = GuestAttributesEntry::class;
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


class_alias(GuestAttributesValue::class, 'Google_Service_Compute_GuestAttributesValue');
