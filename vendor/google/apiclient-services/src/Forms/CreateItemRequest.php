<?php


namespace Google\Service\Forms;

class CreateItemRequest extends \Google\Model
{
  protected $itemType = Item::class;
  protected $itemDataType = '';
  protected $locationType = Location::class;
  protected $locationDataType = '';

  
  public function setItem(Item $item)
  {
    $this->item = $item;
  }
  
  public function getItem()
  {
    return $this->item;
  }
  
  public function setLocation(Location $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
}


class_alias(CreateItemRequest::class, 'Google_Service_Forms_CreateItemRequest');
