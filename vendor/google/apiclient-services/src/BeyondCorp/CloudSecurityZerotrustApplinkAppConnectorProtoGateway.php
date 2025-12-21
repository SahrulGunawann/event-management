<?php


namespace Google\Service\BeyondCorp;

class CloudSecurityZerotrustApplinkAppConnectorProtoGateway extends \Google\Model
{
  
  public $interface;
  
  public $name;
  
  public $port;
  
  public $project;
  
  public $selfLink;
  
  public $zone;

  
  public function setInterface($interface)
  {
    $this->interface = $interface;
  }
  
  public function getInterface()
  {
    return $this->interface;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(CloudSecurityZerotrustApplinkAppConnectorProtoGateway::class, 'Google_Service_BeyondCorp_CloudSecurityZerotrustApplinkAppConnectorProtoGateway');
