<?php


namespace Google\Service\DataCatalog\Resource;

use Google\Service\DataCatalog\GoogleCloudDatacatalogV1MigrationConfig;
use Google\Service\DataCatalog\GoogleCloudDatacatalogV1OrganizationConfig;
use Google\Service\DataCatalog\GoogleCloudDatacatalogV1SetConfigRequest;


class OrganizationsLocations extends \Google\Service\Resource
{
  
  public function retrieveConfig($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('retrieveConfig', [$params], GoogleCloudDatacatalogV1OrganizationConfig::class);
  }
  
  public function retrieveEffectiveConfig($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('retrieveEffectiveConfig', [$params], GoogleCloudDatacatalogV1MigrationConfig::class);
  }
  
  public function setConfig($name, GoogleCloudDatacatalogV1SetConfigRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setConfig', [$params], GoogleCloudDatacatalogV1MigrationConfig::class);
  }
}


class_alias(OrganizationsLocations::class, 'Google_Service_DataCatalog_Resource_OrganizationsLocations');
