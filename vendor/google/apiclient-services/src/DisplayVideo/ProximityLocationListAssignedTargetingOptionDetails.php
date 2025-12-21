<?php


namespace Google\Service\DisplayVideo;

class ProximityLocationListAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const PROXIMITY_RADIUS_UNIT_PROXIMITY_RADIUS_UNIT_UNSPECIFIED = 'PROXIMITY_RADIUS_UNIT_UNSPECIFIED';
  
  public const PROXIMITY_RADIUS_UNIT_PROXIMITY_RADIUS_UNIT_MILES = 'PROXIMITY_RADIUS_UNIT_MILES';
  
  public const PROXIMITY_RADIUS_UNIT_PROXIMITY_RADIUS_UNIT_KILOMETERS = 'PROXIMITY_RADIUS_UNIT_KILOMETERS';
  
  public $proximityLocationListId;
  
  public $proximityRadius;
  
  public $proximityRadiusUnit;

  
  public function setProximityLocationListId($proximityLocationListId)
  {
    $this->proximityLocationListId = $proximityLocationListId;
  }
  
  public function getProximityLocationListId()
  {
    return $this->proximityLocationListId;
  }
  public function setProximityRadius($proximityRadius)
  {
    $this->proximityRadius = $proximityRadius;
  }
  public function getProximityRadius()
  {
    return $this->proximityRadius;
  }
  
  public function setProximityRadiusUnit($proximityRadiusUnit)
  {
    $this->proximityRadiusUnit = $proximityRadiusUnit;
  }
  
  public function getProximityRadiusUnit()
  {
    return $this->proximityRadiusUnit;
  }
}


class_alias(ProximityLocationListAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_ProximityLocationListAssignedTargetingOptionDetails');
