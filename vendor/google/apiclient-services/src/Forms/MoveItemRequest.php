<?php


namespace Google\Service\Forms;

class MoveItemRequest extends \Google\Model
{
  protected $newLocationType = Location::class;
  protected $newLocationDataType = '';
  protected $originalLocationType = Location::class;
  protected $originalLocationDataType = '';

  
  public function setNewLocation(Location $newLocation)
  {
    $this->newLocation = $newLocation;
  }
  
  public function getNewLocation()
  {
    return $this->newLocation;
  }
  
  public function setOriginalLocation(Location $originalLocation)
  {
    $this->originalLocation = $originalLocation;
  }
  
  public function getOriginalLocation()
  {
    return $this->originalLocation;
  }
}


class_alias(MoveItemRequest::class, 'Google_Service_Forms_MoveItemRequest');
