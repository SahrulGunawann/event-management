<?php


namespace Google\Service\Batch;

class NetworkInterface extends \Google\Model
{
  
  public $network;
  
  public $noExternalIpAddress;
  
  public $subnetwork;

  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setNoExternalIpAddress($noExternalIpAddress)
  {
    $this->noExternalIpAddress = $noExternalIpAddress;
  }
  
  public function getNoExternalIpAddress()
  {
    return $this->noExternalIpAddress;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
  }
}


class_alias(NetworkInterface::class, 'Google_Service_Batch_NetworkInterface');
