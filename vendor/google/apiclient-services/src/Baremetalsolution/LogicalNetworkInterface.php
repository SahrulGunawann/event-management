<?php


namespace Google\Service\Baremetalsolution;

class LogicalNetworkInterface extends \Google\Model
{
  
  public const NETWORK_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const NETWORK_TYPE_CLIENT = 'CLIENT';
  
  public const NETWORK_TYPE_PRIVATE = 'PRIVATE';
  
  public $defaultGateway;
  
  public $id;
  
  public $ipAddress;
  
  public $network;
  
  public $networkType;

  
  public function setDefaultGateway($defaultGateway)
  {
    $this->defaultGateway = $defaultGateway;
  }
  
  public function getDefaultGateway()
  {
    return $this->defaultGateway;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setNetworkType($networkType)
  {
    $this->networkType = $networkType;
  }
  
  public function getNetworkType()
  {
    return $this->networkType;
  }
}


class_alias(LogicalNetworkInterface::class, 'Google_Service_Baremetalsolution_LogicalNetworkInterface');
