<?php


namespace Google\Service\Spanner;

class ReplicaInfo extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_READ_WRITE = 'READ_WRITE';
  
  public const TYPE_READ_ONLY = 'READ_ONLY';
  
  public const TYPE_WITNESS = 'WITNESS';
  
  public $defaultLeaderLocation;
  
  public $location;
  
  public $type;

  
  public function setDefaultLeaderLocation($defaultLeaderLocation)
  {
    $this->defaultLeaderLocation = $defaultLeaderLocation;
  }
  
  public function getDefaultLeaderLocation()
  {
    return $this->defaultLeaderLocation;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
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


class_alias(ReplicaInfo::class, 'Google_Service_Spanner_ReplicaInfo');
