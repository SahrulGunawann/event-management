<?php


namespace Google\Service\Genomics;

class Network extends \Google\Model
{
  
  public $name;
  
  public $subnetwork;
  
  public $usePrivateAddress;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(Network::class, 'Google_Service_Genomics_Network');
