<?php


namespace Google\Service\CloudAlloyDBAdmin;

class NetworkConfig extends \Google\Model
{
  
  public $allocatedIpRange;
  
  public $network;

  
  public function setAllocatedIpRange($allocatedIpRange)
  {
    $this->allocatedIpRange = $allocatedIpRange;
  }
  
  public function getAllocatedIpRange()
  {
    return $this->allocatedIpRange;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
}


class_alias(NetworkConfig::class, 'Google_Service_CloudAlloyDBAdmin_NetworkConfig');
