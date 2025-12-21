<?php


namespace Google\Service\ManagedKafka;

class AccessConfig extends \Google\Collection
{
  protected $collection_key = 'networkConfigs';
  protected $networkConfigsType = NetworkConfig::class;
  protected $networkConfigsDataType = 'array';

  
  public function setNetworkConfigs($networkConfigs)
  {
    $this->networkConfigs = $networkConfigs;
  }
  
  public function getNetworkConfigs()
  {
    return $this->networkConfigs;
  }
}


class_alias(AccessConfig::class, 'Google_Service_ManagedKafka_AccessConfig');
