<?php


namespace Google\Service\ManagedKafka\Resource;

use Google\Service\ManagedKafka\CreateSchemaRegistryRequest;
use Google\Service\ManagedKafka\ListSchemaRegistriesResponse;
use Google\Service\ManagedKafka\ManagedkafkaEmpty;
use Google\Service\ManagedKafka\SchemaRegistry;


class ProjectsLocationsSchemaRegistries extends \Google\Service\Resource
{
  
  public function create($parent, CreateSchemaRegistryRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], SchemaRegistry::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ManagedkafkaEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SchemaRegistry::class);
  }
  
  public function listProjectsLocationsSchemaRegistries($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListSchemaRegistriesResponse::class);
  }
}


class_alias(ProjectsLocationsSchemaRegistries::class, 'Google_Service_ManagedKafka_Resource_ProjectsLocationsSchemaRegistries');
