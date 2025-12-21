<?php


namespace Google\Service\Compute;

class LocationPolicy extends \Google\Model
{
  
  public const TARGET_SHAPE_ANY = 'ANY';
  
  public const TARGET_SHAPE_ANY_SINGLE_ZONE = 'ANY_SINGLE_ZONE';
  
  public const TARGET_SHAPE_BALANCED = 'BALANCED';
  protected $locationsType = LocationPolicyLocation::class;
  protected $locationsDataType = 'map';
  
  public $targetShape;

  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
  
  public function setTargetShape($targetShape)
  {
    $this->targetShape = $targetShape;
  }
  
  public function getTargetShape()
  {
    return $this->targetShape;
  }
}


class_alias(LocationPolicy::class, 'Google_Service_Compute_LocationPolicy');
