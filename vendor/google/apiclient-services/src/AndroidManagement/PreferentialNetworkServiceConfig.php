<?php


namespace Google\Service\AndroidManagement;

class PreferentialNetworkServiceConfig extends \Google\Model
{
  
  public const FALLBACK_TO_DEFAULT_CONNECTION_FALLBACK_TO_DEFAULT_CONNECTION_UNSPECIFIED = 'FALLBACK_TO_DEFAULT_CONNECTION_UNSPECIFIED';
  
  public const FALLBACK_TO_DEFAULT_CONNECTION_FALLBACK_TO_DEFAULT_CONNECTION_ALLOWED = 'FALLBACK_TO_DEFAULT_CONNECTION_ALLOWED';
  
  public const FALLBACK_TO_DEFAULT_CONNECTION_FALLBACK_TO_DEFAULT_CONNECTION_DISALLOWED = 'FALLBACK_TO_DEFAULT_CONNECTION_DISALLOWED';
  
  public const NON_MATCHING_NETWORKS_NON_MATCHING_NETWORKS_UNSPECIFIED = 'NON_MATCHING_NETWORKS_UNSPECIFIED';
  
  public const NON_MATCHING_NETWORKS_NON_MATCHING_NETWORKS_ALLOWED = 'NON_MATCHING_NETWORKS_ALLOWED';
  
  public const NON_MATCHING_NETWORKS_NON_MATCHING_NETWORKS_DISALLOWED = 'NON_MATCHING_NETWORKS_DISALLOWED';
  
  public const PREFERENTIAL_NETWORK_ID_PREFERENTIAL_NETWORK_ID_UNSPECIFIED = 'PREFERENTIAL_NETWORK_ID_UNSPECIFIED';
  
  public const PREFERENTIAL_NETWORK_ID_NO_PREFERENTIAL_NETWORK = 'NO_PREFERENTIAL_NETWORK';
  
  public const PREFERENTIAL_NETWORK_ID_PREFERENTIAL_NETWORK_ID_ONE = 'PREFERENTIAL_NETWORK_ID_ONE';
  
  public const PREFERENTIAL_NETWORK_ID_PREFERENTIAL_NETWORK_ID_TWO = 'PREFERENTIAL_NETWORK_ID_TWO';
  
  public const PREFERENTIAL_NETWORK_ID_PREFERENTIAL_NETWORK_ID_THREE = 'PREFERENTIAL_NETWORK_ID_THREE';
  
  public const PREFERENTIAL_NETWORK_ID_PREFERENTIAL_NETWORK_ID_FOUR = 'PREFERENTIAL_NETWORK_ID_FOUR';
  
  public const PREFERENTIAL_NETWORK_ID_PREFERENTIAL_NETWORK_ID_FIVE = 'PREFERENTIAL_NETWORK_ID_FIVE';
  
  public $fallbackToDefaultConnection;
  
  public $nonMatchingNetworks;
  
  public $preferentialNetworkId;

  
  public function setFallbackToDefaultConnection($fallbackToDefaultConnection)
  {
    $this->fallbackToDefaultConnection = $fallbackToDefaultConnection;
  }
  
  public function getFallbackToDefaultConnection()
  {
    return $this->fallbackToDefaultConnection;
  }
  
  public function setNonMatchingNetworks($nonMatchingNetworks)
  {
    $this->nonMatchingNetworks = $nonMatchingNetworks;
  }
  
  public function getNonMatchingNetworks()
  {
    return $this->nonMatchingNetworks;
  }
  
  public function setPreferentialNetworkId($preferentialNetworkId)
  {
    $this->preferentialNetworkId = $preferentialNetworkId;
  }
  
  public function getPreferentialNetworkId()
  {
    return $this->preferentialNetworkId;
  }
}


class_alias(PreferentialNetworkServiceConfig::class, 'Google_Service_AndroidManagement_PreferentialNetworkServiceConfig');
