<?php


namespace Google\Service\ManagedKafka\Resource;

use Google\Service\ManagedKafka\Context;
use Google\Service\ManagedKafka\HttpBody;


class ProjectsLocationsSchemaRegistriesContexts extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Context::class);
  }
  
  public function listProjectsLocationsSchemaRegistriesContexts($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], HttpBody::class);
  }
}


class_alias(ProjectsLocationsSchemaRegistriesContexts::class, 'Google_Service_ManagedKafka_Resource_ProjectsLocationsSchemaRegistriesContexts');
