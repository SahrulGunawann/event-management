<?php


namespace Google\Service\Compute;

class InterconnectRemoteLocationConstraints extends \Google\Model
{
  
  public const PORT_PAIR_REMOTE_LOCATION_PORT_PAIR_MATCHING_REMOTE_LOCATION = 'PORT_PAIR_MATCHING_REMOTE_LOCATION';
  
  public const PORT_PAIR_REMOTE_LOCATION_PORT_PAIR_UNCONSTRAINED_REMOTE_LOCATION = 'PORT_PAIR_UNCONSTRAINED_REMOTE_LOCATION';
  
  public const PORT_PAIR_VLAN_PORT_PAIR_MATCHING_VLAN = 'PORT_PAIR_MATCHING_VLAN';
  
  public const PORT_PAIR_VLAN_PORT_PAIR_UNCONSTRAINED_VLAN = 'PORT_PAIR_UNCONSTRAINED_VLAN';
  
  public $portPairRemoteLocation;
  
  public $portPairVlan;
  protected $subnetLengthRangeType = InterconnectRemoteLocationConstraintsSubnetLengthRange::class;
  protected $subnetLengthRangeDataType = '';

  
  public function setPortPairRemoteLocation($portPairRemoteLocation)
  {
    $this->portPairRemoteLocation = $portPairRemoteLocation;
  }
  
  public function getPortPairRemoteLocation()
  {
    return $this->portPairRemoteLocation;
  }
  
  public function setPortPairVlan($portPairVlan)
  {
    $this->portPairVlan = $portPairVlan;
  }
  
  public function getPortPairVlan()
  {
    return $this->portPairVlan;
  }
  
  public function setSubnetLengthRange(InterconnectRemoteLocationConstraintsSubnetLengthRange $subnetLengthRange)
  {
    $this->subnetLengthRange = $subnetLengthRange;
  }
  
  public function getSubnetLengthRange()
  {
    return $this->subnetLengthRange;
  }
}


class_alias(InterconnectRemoteLocationConstraints::class, 'Google_Service_Compute_InterconnectRemoteLocationConstraints');
