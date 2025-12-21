<?php


namespace Google\Service\NetworkManagement;

class NetworkInterface extends \Google\Model
{
  
  public $adapterDescription;
  
  public $cidr;
  
  public $interfaceName;
  
  public $ipAddress;
  
  public $macAddress;
  
  public $speed;
  
  public $vlanId;

  
  public function setAdapterDescription($adapterDescription)
  {
    $this->adapterDescription = $adapterDescription;
  }
  
  public function getAdapterDescription()
  {
    return $this->adapterDescription;
  }
  
  public function setCidr($cidr)
  {
    $this->cidr = $cidr;
  }
  
  public function getCidr()
  {
    return $this->cidr;
  }
  
  public function setInterfaceName($interfaceName)
  {
    $this->interfaceName = $interfaceName;
  }
  
  public function getInterfaceName()
  {
    return $this->interfaceName;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setMacAddress($macAddress)
  {
    $this->macAddress = $macAddress;
  }
  
  public function getMacAddress()
  {
    return $this->macAddress;
  }
  
  public function setSpeed($speed)
  {
    $this->speed = $speed;
  }
  
  public function getSpeed()
  {
    return $this->speed;
  }
  
  public function setVlanId($vlanId)
  {
    $this->vlanId = $vlanId;
  }
  
  public function getVlanId()
  {
    return $this->vlanId;
  }
}


class_alias(NetworkInterface::class, 'Google_Service_NetworkManagement_NetworkInterface');
