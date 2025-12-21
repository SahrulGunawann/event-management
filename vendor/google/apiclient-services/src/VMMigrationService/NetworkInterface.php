<?php


namespace Google\Service\VMMigrationService;

class NetworkInterface extends \Google\Model
{
  
  public const NETWORK_TIER_COMPUTE_ENGINE_NETWORK_TIER_UNSPECIFIED = 'COMPUTE_ENGINE_NETWORK_TIER_UNSPECIFIED';
  
  public const NETWORK_TIER_NETWORK_TIER_STANDARD = 'NETWORK_TIER_STANDARD';
  
  public const NETWORK_TIER_NETWORK_TIER_PREMIUM = 'NETWORK_TIER_PREMIUM';
  
  public $externalIp;
  
  public $internalIp;
  
  public $network;
  
  public $networkTier;
  
  public $subnetwork;

  
  public function setExternalIp($externalIp)
  {
    $this->externalIp = $externalIp;
  }
  
  public function getExternalIp()
  {
    return $this->externalIp;
  }
  
  public function setInternalIp($internalIp)
  {
    $this->internalIp = $internalIp;
  }
  
  public function getInternalIp()
  {
    return $this->internalIp;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setNetworkTier($networkTier)
  {
    $this->networkTier = $networkTier;
  }
  
  public function getNetworkTier()
  {
    return $this->networkTier;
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


class_alias(NetworkInterface::class, 'Google_Service_VMMigrationService_NetworkInterface');
