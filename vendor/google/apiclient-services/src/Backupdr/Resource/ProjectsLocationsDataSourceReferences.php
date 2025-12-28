<?php


namespace Google\Service\Backupdr\Resource;

use Google\Service\Backupdr\DataSourceReference;
use Google\Service\Backupdr\FetchDataSourceReferencesForResourceTypeResponse;
use Google\Service\Backupdr\ListDataSourceReferencesResponse;


class ProjectsLocationsDataSourceReferences extends \Google\Service\Resource
{
  
  public function fetchForResourceType($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('fetchForResourceType', [$params], FetchDataSourceReferencesForResourceTypeResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DataSourceReference::class);
  }
  
  public function listProjectsLocationsDataSourceReferences($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDataSourceReferencesResponse::class);
  }
}


class_alias(ProjectsLocationsDataSourceReferences::class, 'Google_Service_Backupdr_Resource_ProjectsLocationsDataSourceReferences');
