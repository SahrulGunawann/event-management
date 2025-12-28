<?php


namespace Google\Service\ManagedKafka\Resource;

use Google\Service\ManagedKafka\HttpBody;


class ProjectsLocationsSchemaRegistriesContextsSubjectsVersionsReferencedby extends \Google\Service\Resource
{
  
  public function listProjectsLocationsSchemaRegistriesContextsSubjectsVersionsReferencedby($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], HttpBody::class);
  }
}


class_alias(ProjectsLocationsSchemaRegistriesContextsSubjectsVersionsReferencedby::class, 'Google_Service_ManagedKafka_Resource_ProjectsLocationsSchemaRegistriesContextsSubjectsVersionsReferencedby');
