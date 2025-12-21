<?php


namespace Google\Service\CloudLifeSciences;

class Network extends \Google\Model
{
  
  public $network;
  
  public $subnetwork;
  
  public $usePrivateAddress;

  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
  }
  
  public function setUsePrivateAddress($usePrivateAddress)
  {
    $this->usePrivateAddress = $usePrivateAddress;
  }
  
  public function getUsePrivateAddress()
  {
    return $this->usePrivateAddress;
  }
}


class_alias(Network::class, 'Google_Service_CloudLifeSciences_Network');
