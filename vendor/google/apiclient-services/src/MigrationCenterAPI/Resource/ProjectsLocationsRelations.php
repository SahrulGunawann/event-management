<?php


namespace Google\Service\MigrationCenterAPI\Resource;

use Google\Service\MigrationCenterAPI\ListRelationsResponse;
use Google\Service\MigrationCenterAPI\Relation;


class ProjectsLocationsRelations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Relation::class);
  }
  
  public function listProjectsLocationsRelations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRelationsResponse::class);
  }
}


class_alias(ProjectsLocationsRelations::class, 'Google_Service_MigrationCenterAPI_Resource_ProjectsLocationsRelations');
