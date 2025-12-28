<?php


namespace Google\Service\ManagedKafka\Resource;

use Google\Service\ManagedKafka\HttpBody;
use Google\Service\ManagedKafka\Schema;


class ProjectsLocationsSchemaRegistriesSchemas extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Schema::class);
  }
  
  public function getSchema($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getSchema', [$params], HttpBody::class);
  }
}


class_alias(ProjectsLocationsSchemaRegistriesSchemas::class, 'Google_Service_ManagedKafka_Resource_ProjectsLocationsSchemaRegistriesSchemas');
