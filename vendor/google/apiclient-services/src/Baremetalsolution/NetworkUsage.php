<?php


namespace Google\Service\Baremetalsolution;

class NetworkUsage extends \Google\Collection
{
  protected $collection_key = 'usedIps';
  protected $networkType = Network::class;
  protected $networkDataType = '';
  
  public $usedIps;

  
  public function setNetwork(Network $network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setUsedIps($usedIps)
  {
    $this->usedIps = $usedIps;
  }
  
  public function getUsedIps()
  {
    return $this->usedIps;
  }
}


class_alias(NetworkUsage::class, 'Google_Service_Baremetalsolution_NetworkUsage');
