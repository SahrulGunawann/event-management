<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV2AuxiliaryVersionConfig extends \Google\Collection
{
  protected $collection_key = 'endpoints';
  
  public $configOverrides;
  protected $endpointsType = GoogleCloudMetastoreV2Endpoint::class;
  protected $endpointsDataType = 'array';
  
  public $version;

  
  public function setConfigOverrides($configOverrides)
  {
    $this->configOverrides = $configOverrides;
  }
  
  public function getConfigOverrides()
  {
    return $this->configOverrides;
  }
  
  public function setEndpoints($endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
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


class_alias(GoogleCloudMetastoreV2AuxiliaryVersionConfig::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV2AuxiliaryVersionConfig');
