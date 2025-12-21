<?php


namespace Google\Service\ManagedKafka\Resource;

use Google\Service\ManagedKafka\HttpBody;


class ProjectsLocationsSchemaRegistriesSchemasSubjects extends \Google\Service\Resource
{
  
  public function listProjectsLocationsSchemaRegistriesSchemasSubjects($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], HttpBody::class);
  }
}


class_alias(ProjectsLocationsSchemaRegistriesSchemasSubjects::class, 'Google_Service_ManagedKafka_Resource_ProjectsLocationsSchemaRegistriesSchemasSubjects');
