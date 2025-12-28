<?php


namespace Google\Service\ManagedKafka\Resource;

use Google\Service\ManagedKafka\SchemaMode;
use Google\Service\ManagedKafka\UpdateSchemaModeRequest;


class ProjectsLocationsSchemaRegistriesContextsMode extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], SchemaMode::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SchemaMode::class);
  }
  
  public function update($name, UpdateSchemaModeRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], SchemaMode::class);
  }
}


class_alias(ProjectsLocationsSchemaRegistriesContextsMode::class, 'Google_Service_ManagedKafka_Resource_ProjectsLocationsSchemaRegistriesContextsMode');
