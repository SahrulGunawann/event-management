<?php


namespace Google\Service\Calendar;

class EventWorkingLocationProperties extends \Google\Model
{
  protected $customLocationType = EventWorkingLocationPropertiesCustomLocation::class;
  protected $customLocationDataType = '';
  
  public $homeOffice;
  protected $officeLocationType = EventWorkingLocationPropertiesOfficeLocation::class;
  protected $officeLocationDataType = '';
  
  public $type;

  
  public function setCustomLocation(EventWorkingLocationPropertiesCustomLocation $customLocation)
  {
    $this->customLocation = $customLocation;
  }
  
  public function getCustomLocation()
  {
    return $this->customLocation;
  }
  
  public function setHomeOffice($homeOffice)
  {
    $this->homeOffice = $homeOffice;
  }
  
  public function getHomeOffice()
  {
    return $this->homeOffice;
  }
  
  public function setOfficeLocation(EventWorkingLocationPropertiesOfficeLocation $officeLocation)
  {
    $this->officeLocation = $officeLocation;
  }
  
  public function getOfficeLocation()
  {
    return $this->officeLocation;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(EventWorkingLocationProperties::class, 'Google_Service_Calendar_EventWorkingLocationProperties');
