<?php


namespace Google\Service\Spanner;

class InstanceReplicaSelection extends \Google\Model
{
  
  public $location;

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
}


class_alias(InstanceReplicaSelection::class, 'Google_Service_Spanner_InstanceReplicaSelection');
