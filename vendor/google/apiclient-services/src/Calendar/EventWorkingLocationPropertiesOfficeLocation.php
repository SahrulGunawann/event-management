<?php


namespace Google\Service\Calendar;

class EventWorkingLocationPropertiesOfficeLocation extends \Google\Model
{
  
  public $buildingId;
  
  public $deskId;
  
  public $floorId;
  
  public $floorSectionId;
  
  public $label;

  
  public function setBuildingId($buildingId)
  {
    $this->buildingId = $buildingId;
  }
  
  public function getBuildingId()
  {
    return $this->buildingId;
  }
  
  public function setDeskId($deskId)
  {
    $this->deskId = $deskId;
  }
  
  public function getDeskId()
  {
    return $this->deskId;
  }
  
  public function setFloorId($floorId)
  {
    $this->floorId = $floorId;
  }
  
  public function getFloorId()
  {
    return $this->floorId;
  }
  
  public function setFloorSectionId($floorSectionId)
  {
    $this->floorSectionId = $floorSectionId;
  }
  
  public function getFloorSectionId()
  {
    return $this->floorSectionId;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
}


class_alias(EventWorkingLocationPropertiesOfficeLocation::class, 'Google_Service_Calendar_EventWorkingLocationPropertiesOfficeLocation');
