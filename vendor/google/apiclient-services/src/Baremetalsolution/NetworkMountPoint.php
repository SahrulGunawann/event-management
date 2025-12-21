<?php


namespace Google\Service\Baremetalsolution;

class NetworkMountPoint extends \Google\Model
{
  
  public $defaultGateway;
  
  public $instance;
  
  public $ipAddress;
  
  public $logicalInterface;

  
  public function setDefaultGateway($defaultGateway)
  {
    $this->defaultGateway = $defaultGateway;
  }
  
  public function getDefaultGateway()
  {
    return $this->defaultGateway;
  }
  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setLogicalInterface($logicalInterface)
  {
    $this->logicalInterface = $logicalInterface;
  }
  
  public function getLogicalInterface()
  {
    return $this->logicalInterface;
  }
}


class_alias(NetworkMountPoint::class, 'Google_Service_Baremetalsolution_NetworkMountPoint');
