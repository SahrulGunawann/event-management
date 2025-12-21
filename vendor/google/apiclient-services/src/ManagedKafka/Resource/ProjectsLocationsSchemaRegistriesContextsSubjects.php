<?php


namespace Google\Service\ManagedKafka\Resource;

use Google\Service\ManagedKafka\HttpBody;
use Google\Service\ManagedKafka\LookupVersionRequest;
use Google\Service\ManagedKafka\SchemaVersion;


class ProjectsLocationsSchemaRegistriesContextsSubjects extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], HttpBody::class);
  }
  
  public function listProjectsLocationsSchemaRegistriesContextsSubjects($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], HttpBody::class);
  }
  
  public function lookupVersion($parent, LookupVersionRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('lookupVersion', [$params], SchemaVersion::class);
  }
}


class_alias(ProjectsLocationsSchemaRegistriesContextsSubjects::class, 'Google_Service_ManagedKafka_Resource_ProjectsLocationsSchemaRegistriesContextsSubjects');
