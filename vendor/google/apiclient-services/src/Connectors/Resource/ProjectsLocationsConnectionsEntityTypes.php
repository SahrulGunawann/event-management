<?php


namespace Google\Service\Connectors\Resource;

use Google\Service\Connectors\EntityType;
use Google\Service\Connectors\ListEntityTypesResponse;


class ProjectsLocationsConnectionsEntityTypes extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], EntityType::class);
  }
  
  public function listProjectsLocationsConnectionsEntityTypes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListEntityTypesResponse::class);
  }
}


class_alias(ProjectsLocationsConnectionsEntityTypes::class, 'Google_Service_Connectors_Resource_ProjectsLocationsConnectionsEntityTypes');
