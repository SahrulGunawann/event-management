<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1OrganizationConfig extends \Google\Model
{
  protected $configType = GoogleCloudDatacatalogV1MigrationConfig::class;
  protected $configDataType = 'map';

  
  public function setConfig($config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
}


class_alias(GoogleCloudDatacatalogV1OrganizationConfig::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1OrganizationConfig');
