<?php


namespace Google\Service\NetworkSecurity;

class InterceptEndpointGroupAssociationLocationDetails extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_OUT_OF_SYNC = 'OUT_OF_SYNC';
  
  public $location;
  
  public $state;

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(InterceptEndpointGroupAssociationLocationDetails::class, 'Google_Service_NetworkSecurity_InterceptEndpointGroupAssociationLocationDetails');
