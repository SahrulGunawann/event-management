<?php


namespace Google\Service\NetworkSecurity;

class MirroringEndpointGroupAssociationDetails extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_CLOSED = 'CLOSED';
  
  public const STATE_OUT_OF_SYNC = 'OUT_OF_SYNC';
  
  public const STATE_DELETE_FAILED = 'DELETE_FAILED';
  
  public $name;
  
  public $network;
  
  public $state;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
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


class_alias(MirroringEndpointGroupAssociationDetails::class, 'Google_Service_NetworkSecurity_MirroringEndpointGroupAssociationDetails');
