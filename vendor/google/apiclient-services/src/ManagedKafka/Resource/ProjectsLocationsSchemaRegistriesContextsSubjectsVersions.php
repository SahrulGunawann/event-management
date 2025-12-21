<?php


namespace Google\Service\ManagedKafka\Resource;

use Google\Service\ManagedKafka\CreateVersionRequest;
use Google\Service\ManagedKafka\CreateVersionResponse;
use Google\Service\ManagedKafka\HttpBody;
use Google\Service\ManagedKafka\SchemaVersion;


class ProjectsLocationsSchemaRegistriesContextsSubjectsVersions extends \Google\Service\Resource
{
  
  public function create($parent, CreateVersionRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], CreateVersionResponse::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], HttpBody::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SchemaVersion::class);
  }
  
  public function getSchema($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getSchema', [$params], HttpBody::class);
  }
  
  public function listProjectsLocationsSchemaRegistriesContextsSubjectsVersions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], HttpBody::class);
  }
}


class_alias(ProjectsLocationsSchemaRegistriesContextsSubjectsVersions::class, 'Google_Service_ManagedKafka_Resource_ProjectsLocationsSchemaRegistriesContextsSubjectsVersions');
