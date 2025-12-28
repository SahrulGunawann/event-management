<?php


namespace Google\Service\DataprocMetastore;

class HiveMetastoreConfig extends \Google\Model
{
  protected $auxiliaryVersionsType = AuxiliaryVersionConfig::class;
  protected $auxiliaryVersionsDataType = 'map';
  
  public $configOverrides;
  
  public $endpointProtocol;
  protected $kerberosConfigType = KerberosConfig::class;
  protected $kerberosConfigDataType = '';
  
  public $version;

  
  public function setAuxiliaryVersions($auxiliaryVersions)
  {
    $this->auxiliaryVersions = $auxiliaryVersions;
  }
  
  public function getAuxiliaryVersions()
  {
    return $this->auxiliaryVersions;
  }
  
  public function setConfigOverrides($configOverrides)
  {
    $this->configOverrides = $configOverrides;
  }
  
  public function getConfigOverrides()
  {
    return $this->configOverrides;
  }
  
  public function setEndpointProtocol($endpointProtocol)
  {
    $this->endpointProtocol = $endpointProtocol;
  }
  
  public function getEndpointProtocol()
  {
    return $this->endpointProtocol;
  }
  
  public function setKerberosConfig(KerberosConfig $kerberosConfig)
  {
    $this->kerberosConfig = $kerberosConfig;
  }
  
  public function getKerberosConfig()
  {
    return $this->kerberosConfig;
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


class_alias(HiveMetastoreConfig::class, 'Google_Service_DataprocMetastore_HiveMetastoreConfig');
