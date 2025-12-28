<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV2HiveMetastoreConfig extends \Google\Model
{
  protected $auxiliaryVersionsType = GoogleCloudMetastoreV2AuxiliaryVersionConfig::class;
  protected $auxiliaryVersionsDataType = 'map';
  
  public $configOverrides;
  
  public $endpointProtocol;
  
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
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudMetastoreV2HiveMetastoreConfig::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV2HiveMetastoreConfig');
