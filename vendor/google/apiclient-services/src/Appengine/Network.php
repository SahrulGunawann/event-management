<?php


namespace Google\Service\Appengine;

class Network extends \Google\Collection
{
  
  public const INSTANCE_IP_MODE_INSTANCE_IP_MODE_UNSPECIFIED = 'INSTANCE_IP_MODE_UNSPECIFIED';
  
  public const INSTANCE_IP_MODE_EXTERNAL = 'EXTERNAL';
  
  public const INSTANCE_IP_MODE_INTERNAL = 'INTERNAL';
  protected $collection_key = 'forwardedPorts';
  
  public $forwardedPorts;
  
  public $instanceIpMode;
  
  public $instanceTag;
  
  public $name;
  
  public $sessionAffinity;
  
  public $subnetworkName;

  
  public function setForwardedPorts($forwardedPorts)
  {
    $this->forwardedPorts = $forwardedPorts;
  }
  
  public function getForwardedPorts()
  {
    return $this->forwardedPorts;
  }
  
  public function setInstanceIpMode($instanceIpMode)
  {
    $this->instanceIpMode = $instanceIpMode;
  }
  
  public function getInstanceIpMode()
  {
    return $this->instanceIpMode;
  }
  
  public function setInstanceTag($instanceTag)
  {
    $this->instanceTag = $instanceTag;
  }
  
  public function getInstanceTag()
  {
    return $this->instanceTag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSessionAffinity($sessionAffinity)
  {
    $this->sessionAffinity = $sessionAffinity;
  }
  
  public function getSessionAffinity()
  {
    return $this->sessionAffinity;
  }
  
  public function setSubnetworkName($subnetworkName)
  {
    $this->subnetworkName = $subnetworkName;
  }
  
  public function getSubnetworkName()
  {
    return $this->subnetworkName;
  }
}


class_alias(Network::class, 'Google_Service_Appengine_Network');
