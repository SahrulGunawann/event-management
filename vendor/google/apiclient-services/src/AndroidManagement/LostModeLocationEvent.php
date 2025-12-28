<?php


namespace Google\Service\AndroidManagement;

class LostModeLocationEvent extends \Google\Model
{
  
  public $batteryLevel;
  protected $locationType = Location::class;
  protected $locationDataType = '';

  
  public function setBatteryLevel($batteryLevel)
  {
    $this->batteryLevel = $batteryLevel;
  }
  
  public function getBatteryLevel()
  {
    return $this->batteryLevel;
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


class_alias(LostModeLocationEvent::class, 'Google_Service_AndroidManagement_LostModeLocationEvent');
