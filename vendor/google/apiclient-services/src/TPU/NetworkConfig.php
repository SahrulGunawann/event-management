<?php


namespace Google\Service\TPU;

class NetworkConfig extends \Google\Model
{
  
  public $canIpForward;
  
  public $enableExternalIps;
  
  public $network;
  
  public $queueCount;
  
  public $subnetwork;

  
  public function setCanIpForward($canIpForward)
  {
    $this->canIpForward = $canIpForward;
  }
  
  public function getCanIpForward()
  {
    return $this->canIpForward;
  }
  
  public function setEnableExternalIps($enableExternalIps)
  {
    $this->enableExternalIps = $enableExternalIps;
  }
  
  public function getEnableExternalIps()
  {
    return $this->enableExternalIps;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setQueueCount($queueCount)
  {
    $this->queueCount = $queueCount;
  }
  
  public function getQueueCount()
  {
    return $this->queueCount;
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


class_alias(NetworkConfig::class, 'Google_Service_TPU_NetworkConfig');
