<?php


namespace Google\Service\DisplayVideo;

class BusinessChainAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const PROXIMITY_RADIUS_UNIT_DISTANCE_UNIT_UNSPECIFIED = 'DISTANCE_UNIT_UNSPECIFIED';
  
  public const PROXIMITY_RADIUS_UNIT_DISTANCE_UNIT_MILES = 'DISTANCE_UNIT_MILES';
  
  public const PROXIMITY_RADIUS_UNIT_DISTANCE_UNIT_KILOMETERS = 'DISTANCE_UNIT_KILOMETERS';
  
  public $displayName;
  
  public $proximityRadiusAmount;
  
  public $proximityRadiusUnit;
  
  public $targetingOptionId;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  public function setProximityRadiusAmount($proximityRadiusAmount)
  {
    $this->proximityRadiusAmount = $proximityRadiusAmount;
  }
  public function getProximityRadiusAmount()
  {
    return $this->proximityRadiusAmount;
  }
  
  public function setProximityRadiusUnit($proximityRadiusUnit)
  {
    $this->proximityRadiusUnit = $proximityRadiusUnit;
  }
  
  public function getProximityRadiusUnit()
  {
    return $this->proximityRadiusUnit;
  }
  
  public function setTargetingOptionId($targetingOptionId)
  {
    $this->targetingOptionId = $targetingOptionId;
  }
  
  public function getTargetingOptionId()
  {
    return $this->targetingOptionId;
  }
}


class_alias(BusinessChainAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_BusinessChainAssignedTargetingOptionDetails');
