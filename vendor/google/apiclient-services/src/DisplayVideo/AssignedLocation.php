<?php


namespace Google\Service\DisplayVideo;

class AssignedLocation extends \Google\Model
{
  
  public $assignedLocationId;
  
  public $name;
  
  public $targetingOptionId;

  
  public function setAssignedLocationId($assignedLocationId)
  {
    $this->assignedLocationId = $assignedLocationId;
  }
  
  public function getAssignedLocationId()
  {
    return $this->assignedLocationId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(AssignedLocation::class, 'Google_Service_DisplayVideo_AssignedLocation');
