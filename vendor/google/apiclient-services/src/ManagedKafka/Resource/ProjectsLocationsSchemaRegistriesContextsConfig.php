<?php


namespace Google\Service\ManagedKafka\Resource;

use Google\Service\ManagedKafka\SchemaConfig;
use Google\Service\ManagedKafka\UpdateSchemaConfigRequest;


class ProjectsLocationsSchemaRegistriesContextsConfig extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], SchemaConfig::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SchemaConfig::class);
  }
  
  public function update($name, UpdateSchemaConfigRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], SchemaConfig::class);
  }
}


class_alias(ProjectsLocationsSchemaRegistriesContextsConfig::class, 'Google_Service_ManagedKafka_Resource_ProjectsLocationsSchemaRegistriesContextsConfig');
