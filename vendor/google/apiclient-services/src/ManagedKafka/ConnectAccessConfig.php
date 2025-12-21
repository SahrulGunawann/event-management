<?php


namespace Google\Service\ManagedKafka;

class ConnectAccessConfig extends \Google\Collection
{
  protected $collection_key = 'networkConfigs';
  protected $networkConfigsType = ConnectNetworkConfig::class;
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


class_alias(ConnectAccessConfig::class, 'Google_Service_ManagedKafka_ConnectAccessConfig');
