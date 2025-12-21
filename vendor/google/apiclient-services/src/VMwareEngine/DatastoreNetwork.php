<?php


namespace Google\Service\VMwareEngine;

class DatastoreNetwork extends \Google\Model
{
  
  public $connectionCount;
  
  public $mtu;
  
  public $networkPeering;
  
  public $subnet;

  
  public function setConnectionCount($connectionCount)
  {
    $this->connectionCount = $connectionCount;
  }
  
  public function getConnectionCount()
  {
    return $this->connectionCount;
  }
  
  public function setMtu($mtu)
  {
    $this->mtu = $mtu;
  }
  
  public function getMtu()
  {
    return $this->mtu;
  }
  
  public function setNetworkPeering($networkPeering)
  {
    $this->networkPeering = $networkPeering;
  }
  
  public function getNetworkPeering()
  {
    return $this->networkPeering;
  }
  
  public function setSubnet($subnet)
  {
    $this->subnet = $subnet;
  }
  
  public function getSubnet()
  {
    return $this->subnet;
  }
}


class_alias(DatastoreNetwork::class, 'Google_Service_VMwareEngine_DatastoreNetwork');
