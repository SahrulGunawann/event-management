<?php


namespace Google\Service\AndroidManagement;

class PreferentialNetworkServiceSettings extends \Google\Collection
{
  
  public const DEFAULT_PREFERENTIAL_NETWORK_ID_PREFERENTIAL_NETWORK_ID_UNSPECIFIED = 'PREFERENTIAL_NETWORK_ID_UNSPECIFIED';
  
  public const DEFAULT_PREFERENTIAL_NETWORK_ID_NO_PREFERENTIAL_NETWORK = 'NO_PREFERENTIAL_NETWORK';
  
  public const DEFAULT_PREFERENTIAL_NETWORK_ID_PREFERENTIAL_NETWORK_ID_ONE = 'PREFERENTIAL_NETWORK_ID_ONE';
  
  public const DEFAULT_PREFERENTIAL_NETWORK_ID_PREFERENTIAL_NETWORK_ID_TWO = 'PREFERENTIAL_NETWORK_ID_TWO';
  
  public const DEFAULT_PREFERENTIAL_NETWORK_ID_PREFERENTIAL_NETWORK_ID_THREE = 'PREFERENTIAL_NETWORK_ID_THREE';
  
  public const DEFAULT_PREFERENTIAL_NETWORK_ID_PREFERENTIAL_NETWORK_ID_FOUR = 'PREFERENTIAL_NETWORK_ID_FOUR';
  
  public const DEFAULT_PREFERENTIAL_NETWORK_ID_PREFERENTIAL_NETWORK_ID_FIVE = 'PREFERENTIAL_NETWORK_ID_FIVE';
  protected $collection_key = 'preferentialNetworkServiceConfigs';
  
  public $defaultPreferentialNetworkId;
  protected $preferentialNetworkServiceConfigsType = PreferentialNetworkServiceConfig::class;
  protected $preferentialNetworkServiceConfigsDataType = 'array';

  
  public function setDefaultPreferentialNetworkId($defaultPreferentialNetworkId)
  {
    $this->defaultPreferentialNetworkId = $defaultPreferentialNetworkId;
  }
  
  public function getDefaultPreferentialNetworkId()
  {
    return $this->defaultPreferentialNetworkId;
  }
  
  public function setPreferentialNetworkServiceConfigs($preferentialNetworkServiceConfigs)
  {
    $this->preferentialNetworkServiceConfigs = $preferentialNetworkServiceConfigs;
  }
  
  public function getPreferentialNetworkServiceConfigs()
  {
    return $this->preferentialNetworkServiceConfigs;
  }
}


class_alias(PreferentialNetworkServiceSettings::class, 'Google_Service_AndroidManagement_PreferentialNetworkServiceSettings');
