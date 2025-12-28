<?php


namespace Google\Service\DataFusion;

class LocationAssignment extends \Google\Model
{
  
  public $location;
  
  public $locationType;

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setLocationType($locationType)
  {
    $this->locationType = $locationType;
  }
  
  public function getLocationType()
  {
    return $this->locationType;
  }
}


class_alias(LocationAssignment::class, 'Google_Service_DataFusion_LocationAssignment');
