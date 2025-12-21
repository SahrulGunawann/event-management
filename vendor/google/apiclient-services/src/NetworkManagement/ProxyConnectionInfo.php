<?php


namespace Google\Service\NetworkManagement;

class ProxyConnectionInfo extends \Google\Model
{
  
  public $networkUri;
  
  public $newDestinationIp;
  
  public $newDestinationPort;
  
  public $newSourceIp;
  
  public $newSourcePort;
  
  public $oldDestinationIp;
  
  public $oldDestinationPort;
  
  public $oldSourceIp;
  
  public $oldSourcePort;
  
  public $protocol;
  
  public $subnetUri;

  
  public function setNetworkUri($networkUri)
  {
    $this->networkUri = $networkUri;
  }
  
  public function getNetworkUri()
  {
    return $this->networkUri;
  }
  
  public function setNewDestinationIp($newDestinationIp)
  {
    $this->newDestinationIp = $newDestinationIp;
  }
  
  public function getNewDestinationIp()
  {
    return $this->newDestinationIp;
  }
  
  public function setNewDestinationPort($newDestinationPort)
  {
    $this->newDestinationPort = $newDestinationPort;
  }
  
  public function getNewDestinationPort()
  {
    return $this->newDestinationPort;
  }
  
  public function setNewSourceIp($newSourceIp)
  {
    $this->newSourceIp = $newSourceIp;
  }
  
  public function getNewSourceIp()
  {
    return $this->newSourceIp;
  }
  
  public function setNewSourcePort($newSourcePort)
  {
    $this->newSourcePort = $newSourcePort;
  }
  
  public function getNewSourcePort()
  {
    return $this->newSourcePort;
  }
  
  public function setOldDestinationIp($oldDestinationIp)
  {
    $this->oldDestinationIp = $oldDestinationIp;
  }
  
  public function getOldDestinationIp()
  {
    return $this->oldDestinationIp;
  }
  
  public function setOldDestinationPort($oldDestinationPort)
  {
    $this->oldDestinationPort = $oldDestinationPort;
  }
  
  public function getOldDestinationPort()
  {
    return $this->oldDestinationPort;
  }
  
  public function setOldSourceIp($oldSourceIp)
  {
    $this->oldSourceIp = $oldSourceIp;
  }
  
  public function getOldSourceIp()
  {
    return $this->oldSourceIp;
  }
  
  public function setOldSourcePort($oldSourcePort)
  {
    $this->oldSourcePort = $oldSourcePort;
  }
  
  public function getOldSourcePort()
  {
    return $this->oldSourcePort;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
  
  public function setSubnetUri($subnetUri)
  {
    $this->subnetUri = $subnetUri;
  }
  
  public function getSubnetUri()
  {
    return $this->subnetUri;
  }
}


class_alias(ProxyConnectionInfo::class, 'Google_Service_NetworkManagement_ProxyConnectionInfo');
