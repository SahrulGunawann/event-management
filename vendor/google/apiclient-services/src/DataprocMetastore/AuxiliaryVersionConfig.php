<?php


namespace Google\Service\DataprocMetastore;

class AuxiliaryVersionConfig extends \Google\Model
{
  
  public $configOverrides;
  protected $networkConfigType = NetworkConfig::class;
  protected $networkConfigDataType = '';
  
  public $version;

  
  public function setConfigOverrides($configOverrides)
  {
    $this->configOverrides = $configOverrides;
  }
  
  public function getConfigOverrides()
  {
    return $this->configOverrides;
  }
  
  public function setNetworkConfig(NetworkConfig $networkConfig)
  {
    $this->networkConfig = $networkConfig;
  }
  
  public function getNetworkConfig()
  {
    return $this->networkConfig;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(AuxiliaryVersionConfig::class, 'Google_Service_DataprocMetastore_AuxiliaryVersionConfig');
