<?php


namespace Google\Service\NetworkSecurity;

class FirewallEndpointAssociationReference extends \Google\Model
{
  
  public $name;
  
  public $network;

  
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
}


class_alias(FirewallEndpointAssociationReference::class, 'Google_Service_NetworkSecurity_FirewallEndpointAssociationReference');
