<?php


namespace Google\Service\ManagedKafka\Resource;

use Google\Service\ManagedKafka\HttpBody;


class ProjectsLocationsSchemaRegistriesSubjectsVersionsReferencedby extends \Google\Service\Resource
{
  
  public function listProjectsLocationsSchemaRegistriesSubjectsVersionsReferencedby($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], HttpBody::class);
  }
}


class_alias(ProjectsLocationsSchemaRegistriesSubjectsVersionsReferencedby::class, 'Google_Service_ManagedKafka_Resource_ProjectsLocationsSchemaRegistriesSubjectsVersionsReferencedby');
