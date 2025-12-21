<?php


namespace Google\Service\Forms;

class UpdateItemRequest extends \Google\Model
{
  protected $itemType = Item::class;
  protected $itemDataType = '';
  protected $locationType = Location::class;
  protected $locationDataType = '';
  
  public $updateMask;

  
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
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(UpdateItemRequest::class, 'Google_Service_Forms_UpdateItemRequest');
