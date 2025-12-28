<?php


namespace Google\Service\ManagedKafka\Resource;

use Google\Service\ManagedKafka\HttpBody;


class ProjectsLocationsSchemaRegistriesContextsSchemasVersions extends \Google\Service\Resource
{
  
  public function listProjectsLocationsSchemaRegistriesContextsSchemasVersions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], HttpBody::class);
  }
}


class_alias(ProjectsLocationsSchemaRegistriesContextsSchemasVersions::class, 'Google_Service_ManagedKafka_Resource_ProjectsLocationsSchemaRegistriesContextsSchemasVersions');
