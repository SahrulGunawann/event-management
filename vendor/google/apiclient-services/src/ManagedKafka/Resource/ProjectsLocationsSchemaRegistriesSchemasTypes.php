<?php


namespace Google\Service\ManagedKafka\Resource;

use Google\Service\ManagedKafka\HttpBody;


class ProjectsLocationsSchemaRegistriesSchemasTypes extends \Google\Service\Resource
{
  
  public function listProjectsLocationsSchemaRegistriesSchemasTypes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], HttpBody::class);
  }
}


class_alias(ProjectsLocationsSchemaRegistriesSchemasTypes::class, 'Google_Service_ManagedKafka_Resource_ProjectsLocationsSchemaRegistriesSchemasTypes');
