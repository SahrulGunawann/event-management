<?php


namespace Google\Service\ServerlessVPCAccess;

class Connector extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_READY = 'READY';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_UPDATING = 'UPDATING';
  protected $collection_key = 'connectedProjects';
  
  public $connectedProjects;
  
  public $ipCidrRange;
  
  public $machineType;
  
  public $maxInstances;
  
  public $maxThroughput;
  
  public $minInstances;
  
  public $minThroughput;
  
  public $name;
  
  public $network;
  
  public $state;
  protected $subnetType = Subnet::class;
  protected $subnetDataType = '';

  
  public function setConnectedProjects($connectedProjects)
  {
    $this->connectedProjects = $connectedProjects;
  }
  
  public function getConnectedProjects()
  {
    return $this->connectedProjects;
  }
  
  public function setIpCidrRange($ipCidrRange)
  {
    $this->ipCidrRange = $ipCidrRange;
  }
  
  public function getIpCidrRange()
  {
    return $this->ipCidrRange;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setMaxInstances($maxInstances)
  {
    $this->maxInstances = $maxInstances;
  }
  
  public function getMaxInstances()
  {
    return $this->maxInstances;
  }
  
  public function setMaxThroughput($maxThroughput)
  {
    $this->maxThroughput = $maxThroughput;
  }
  
  public function getMaxThroughput()
  {
    return $this->maxThroughput;
  }
  
  public function setMinInstances($minInstances)
  {
    $this->minInstances = $minInstances;
  }
  
  public function getMinInstances()
  {
    return $this->minInstances;
  }
  
  public function setMinThroughput($minThroughput)
  {
    $this->minThroughput = $minThroughput;
  }
  
  public function getMinThroughput()
  {
    return $this->minThroughput;
  }
  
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
  
  public function setSubnet(Subnet $subnet)
  {
    $this->subnet = $subnet;
  }
  
  public function getSubnet()
  {
    return $this->subnet;
  }
}


class_alias(Connector::class, 'Google_Service_ServerlessVPCAccess_Connector');
