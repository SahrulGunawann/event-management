<?php


namespace Google\Service\CloudBuild;

class NetworkConfig extends \Google\Model
{
  
  public $egressOption;
  
  public $peeredNetwork;
  
  public $peeredNetworkIpRange;

  
  public function setEgressOption($egressOption)
  {
    $this->egressOption = $egressOption;
  }
  
  public function getEgressOption()
  {
    return $this->egressOption;
  }
  
  public function setPeeredNetwork($peeredNetwork)
  {
    $this->peeredNetwork = $peeredNetwork;
  }
  
  public function getPeeredNetwork()
  {
    return $this->peeredNetwork;
  }
  
  public function setPeeredNetworkIpRange($peeredNetworkIpRange)
  {
    $this->peeredNetworkIpRange = $peeredNetworkIpRange;
  }
  
  public function getPeeredNetworkIpRange()
  {
    return $this->peeredNetworkIpRange;
  }
}


class_alias(NetworkConfig::class, 'Google_Service_CloudBuild_NetworkConfig');
