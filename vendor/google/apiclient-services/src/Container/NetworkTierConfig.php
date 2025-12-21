<?php


namespace Google\Service\Container;

class NetworkTierConfig extends \Google\Model
{
  
  public const NETWORK_TIER_NETWORK_TIER_UNSPECIFIED = 'NETWORK_TIER_UNSPECIFIED';
  
  public const NETWORK_TIER_NETWORK_TIER_DEFAULT = 'NETWORK_TIER_DEFAULT';
  
  public const NETWORK_TIER_NETWORK_TIER_PREMIUM = 'NETWORK_TIER_PREMIUM';
  
  public const NETWORK_TIER_NETWORK_TIER_STANDARD = 'NETWORK_TIER_STANDARD';
  
  public $networkTier;

  
  public function setNetworkTier($networkTier)
  {
    $this->networkTier = $networkTier;
  }
  
  public function getNetworkTier()
  {
    return $this->networkTier;
  }
}


class_alias(NetworkTierConfig::class, 'Google_Service_Container_NetworkTierConfig');
