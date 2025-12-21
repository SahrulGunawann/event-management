<?php


namespace Google\Service\MyBusinessBusinessInformation;

class GoogleUpdatedLocation extends \Google\Model
{
  
  public $diffMask;
  protected $locationType = Location::class;
  protected $locationDataType = '';
  
  public $pendingMask;

  
  public function setDiffMask($diffMask)
  {
    $this->diffMask = $diffMask;
  }
  
  public function getDiffMask()
  {
    return $this->diffMask;
  }
  
  public function setLocation(Location $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setPendingMask($pendingMask)
  {
    $this->pendingMask = $pendingMask;
  }
  
  public function getPendingMask()
  {
    return $this->pendingMask;
  }
}


class_alias(GoogleUpdatedLocation::class, 'Google_Service_MyBusinessBusinessInformation_GoogleUpdatedLocation');
